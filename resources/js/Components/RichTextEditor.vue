<script setup>
import EditorMenu from '@/Components/EditorMenu.vue';
import {
    COLORS,
    FONTS,
    FormattedText,
    HIGHLIGHTS,
    PREFIXES,
    PresetHighlight,
    SIZES,
} from '@/editorFormatting';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { computed, ref, watch } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

// True while images are still uploading or being imported, so the form can wait for them.
const busy = defineModel('busy', {
    type: Boolean,
    default: false,
});

const props = defineProps({
    placeholder: {
        type: String,
        default: '본문을 입력하세요.',
    },
    label: {
        type: String,
        default: '본문',
    },
});

const ACCEPTED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
const MAX_SIZE = 5 * 1024 * 1024;

// Keeps the uploaded image's row id in the HTML (data-image-id), so the server can tie
// the embedded image to its post_images row when the post is saved.
const EditorImage = Image.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            imageId: {
                default: null,
                parseHTML: (element) => element.getAttribute('data-image-id'),
                renderHTML: (attributes) =>
                    attributes.imageId
                        ? { 'data-image-id': attributes.imageId }
                        : {},
            },
        };
    },
});

const fileInput = ref(null);
const uploading = ref(0);
const uploadError = ref('');

watch(uploading, (count) => {
    busy.value = count > 0;
});

const postImage = async (routeName, data) => {
    const response = await window.axios.post(route(routeName), data, {
        headers: { Accept: 'application/json' },
    });

    if (!response.data?.url) {
        throw new Error('Unexpected upload response');
    }

    return response.data;
};

const upload = async (file) => {
    if (!ACCEPTED_TYPES.includes(file.type)) {
        uploadError.value = `${file.name}: JPG, PNG, GIF, WEBP 이미지만 올릴 수 있습니다.`;
        return;
    }

    if (file.size > MAX_SIZE) {
        uploadError.value = `${file.name}: 5MB 이하의 이미지만 올릴 수 있습니다.`;
        return;
    }

    const data = new FormData();
    data.append('image', file);
    uploading.value++;

    try {
        const image = await postImage('post-images.store', data);

        editor.value
            ?.chain()
            .focus()
            .setImage({
                src: image.url,
                alt: file.name,
                imageId: image.id,
            })
            .run();
    } catch (error) {
        const status = error.response?.status;

        uploadError.value =
            error.response?.data?.errors?.image?.[0] ??
            {
                401: '로그인이 만료되었습니다. 다시 로그인한 뒤 시도하세요.',
                419: '페이지가 만료되었습니다. 새로고침한 뒤 다시 시도하세요.',
                429: '업로드가 너무 잦습니다. 잠시 후 다시 시도하세요.',
            }[status] ??
            `${file.name}: 이미지를 업로드하지 못했습니다.`;
    } finally {
        uploading.value--;
    }
};

const uploadAll = (files) => {
    uploadError.value = '';
    Array.from(files).forEach(upload);
};

// Images in content pasted from other sites still point at those sites (or are inlined as
// base64), and the server only keeps images stored here. Copy each one into the editor
// images, then point the image at the copy; images that cannot be copied are removed.
const importing = new Set();

const updateImages = (src, attrs) => {
    const instance = editor.value;

    if (!instance || instance.isDestroyed) {
        return;
    }

    const { state } = instance;
    const tr = state.tr;
    const hits = [];

    state.doc.descendants((node, pos) => {
        if (
            node.type.name === 'image' &&
            node.attrs.src === src &&
            !node.attrs.imageId
        ) {
            hits.push({ node, pos });
        }
    });

    // Back to front, so deleting a node does not shift the positions still to visit.
    hits.reverse().forEach(({ node, pos }) => {
        if (attrs) {
            tr.setNodeMarkup(pos, undefined, { ...node.attrs, ...attrs });
        } else {
            tr.delete(pos, pos + node.nodeSize);
        }
    });

    if (hits.length) {
        instance.view.dispatch(tr);
    }
};

const importImage = async (src) => {
    if (src.startsWith('data:')) {
        const blob = await (await fetch(src)).blob();

        if (!ACCEPTED_TYPES.includes(blob.type) || blob.size > MAX_SIZE) {
            throw new Error('Unsupported inline image');
        }

        const data = new FormData();
        data.append(
            'image',
            new File([blob], `image.${blob.type.split('/')[1]}`, {
                type: blob.type,
            }),
        );

        return postImage('post-images.store', data);
    }

    return postImage('post-images.import', { url: src });
};

const importExternalImages = async () => {
    const sources = new Set();

    editor.value?.state.doc.descendants((node) => {
        const src = node.attrs.src;

        if (
            node.type.name === 'image' &&
            !node.attrs.imageId &&
            src &&
            !importing.has(src)
        ) {
            sources.add(src);
        }
    });

    if (!sources.size) {
        return;
    }

    uploadError.value = '';
    let failed = 0;
    const queue = [...sources];
    queue.forEach((src) => importing.add(src));
    uploading.value += queue.length;

    // A few at a time, to stay well under the import rate limit.
    const worker = async () => {
        while (queue.length) {
            const src = queue.shift();

            try {
                const image = await importImage(src);
                updateImages(src, { src: image.url, imageId: image.id });
            } catch {
                failed++;
                updateImages(src, null);
            } finally {
                importing.delete(src);
                uploading.value--;
            }
        }
    };

    await Promise.all([worker(), worker(), worker()]);

    if (failed) {
        uploadError.value = `붙여넣은 이미지 ${failed}개를 가져오지 못해 본문에서 제외했습니다.`;
    }
};

const afterPaste = () => setTimeout(importExternalImages);

// Pasted or dropped image files are uploaded instead of being inlined as base64.
const takeImages = (files) => {
    const images = Array.from(files ?? []).filter((file) =>
        file.type.startsWith('image/'),
    );

    if (!images.length) {
        return false;
    }

    uploadAll(images);

    return true;
};

const editor = useEditor({
    content: model.value,
    extensions: [
        StarterKit.configure({
            heading: { levels: [2, 3] },
            link: {
                openOnClick: false,
                autolink: true,
                defaultProtocol: 'https',
                protocols: ['http', 'https', 'mailto'],
            },
        }),
        // Base64 images are accepted only so a paste can turn them into uploads.
        EditorImage.configure({ allowBase64: true }),
        FormattedText,
        PresetHighlight,
        Placeholder.configure({ placeholder: props.placeholder }),
    ],
    editorProps: {
        attributes: {
            'aria-label': props.label,
            class: 'prose prose-stone min-h-full [&_img:not([data-image-id])]:opacity-50 max-w-none px-4 py-3 focus:outline-none dark:prose-invert prose-a:text-orange-600 prose-img:rounded-md dark:prose-a:text-orange-400',
        },
        handlePaste: (view, event) =>
            takeImages(event.clipboardData?.files) || void afterPaste(),
        handleDrop: (view, event, slice, moved) =>
            (!moved && takeImages(event.dataTransfer?.files)) ||
            void afterPaste(),
    },
    // An empty editor still produces "<p></p>"; send an empty string so `required` catches it.
    onUpdate: ({ editor }) => {
        model.value = editor.isEmpty ? '' : editor.getHTML();
    },
});

// Follow outside changes to the value (e.g. a form reset) without echoing our own updates.
watch(model, (value) => {
    const current = editor.value?.isEmpty ? '' : editor.value?.getHTML();

    if (editor.value && value !== current) {
        editor.value.commands.setContent(value, { emitUpdate: false });
    }
});

const setLink = () => {
    const previous = editor.value.getAttributes('link').href ?? '';
    const url = window.prompt('링크 주소를 입력하세요.', previous);

    if (url === null) {
        return;
    }

    const chain = editor.value.chain().focus().extendMarkRange('link');

    if (url.trim() === '') {
        chain.unsetLink().run();
    } else {
        chain.setLink({ href: url.trim() }).run();
    }
};

const fontOptions = [{ value: null, label: '기본 글꼴' }, ...FONTS];
const sizeOptions = [
    SIZES[0],
    { value: null, label: '보통' },
    ...SIZES.slice(1),
];

const labelOf = (options, value) =>
    options.find((option) => option.value === (value ?? null))?.label;

const presetClass = (prefix, value) => (value ? `${prefix}${value}` : '');

// Font, size, and color are attributes of the one textStyle mark.
const textStyle = (name) =>
    editor.value?.getAttributes('textStyle')[name] ?? null;

const setTextStyle = (name, value) => {
    const chain = editor.value
        .chain()
        .focus()
        .setMark('textStyle', { [name]: value });

    (value ? chain : chain.removeEmptyTextStyle()).run();
};

const highlight = () =>
    editor.value?.isActive('highlight')
        ? editor.value.getAttributes('highlight').color
        : null;

const setHighlight = (value) => {
    const chain = editor.value.chain().focus();

    (value
        ? chain.setHighlight({ color: value })
        : chain.unsetHighlight()
    ).run();
};

const optionClass = (active) => [
    'flex w-full items-center rounded px-3 py-1.5 text-left text-sm text-stone-700 transition hover:bg-stone-100 focus:outline-none focus-visible:bg-stone-100 dark:text-stone-200 dark:hover:bg-stone-700 dark:focus-visible:bg-stone-700',
    active &&
        'bg-orange-50 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300',
];

const swatchClass = (active) => [
    'flex h-8 w-8 items-center justify-center rounded border transition hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 dark:hover:bg-stone-700',
    active ? 'border-orange-500 dark:border-orange-400' : 'border-transparent',
];

const pickImages = (event) => {
    uploadAll(event.target.files);
    event.target.value = '';
};

const tools = computed(() => {
    const e = editor.value;

    return [
        [
            {
                label: '굵게',
                text: 'B',
                class: 'font-bold',
                run: () => e.chain().focus().toggleBold().run(),
                active: () => e.isActive('bold'),
            },
            {
                label: '기울임',
                text: 'I',
                class: 'italic',
                run: () => e.chain().focus().toggleItalic().run(),
                active: () => e.isActive('italic'),
            },
            {
                label: '밑줄',
                text: 'U',
                class: 'underline',
                run: () => e.chain().focus().toggleUnderline().run(),
                active: () => e.isActive('underline'),
            },
            {
                label: '취소선',
                text: 'S',
                class: 'line-through',
                run: () => e.chain().focus().toggleStrike().run(),
                active: () => e.isActive('strike'),
            },
        ],
        [
            {
                label: '제목',
                text: 'H2',
                run: () => e.chain().focus().toggleHeading({ level: 2 }).run(),
                active: () => e.isActive('heading', { level: 2 }),
            },
            {
                label: '소제목',
                text: 'H3',
                run: () => e.chain().focus().toggleHeading({ level: 3 }).run(),
                active: () => e.isActive('heading', { level: 3 }),
            },
        ],
        [
            {
                label: '글머리 목록',
                text: '•',
                run: () => e.chain().focus().toggleBulletList().run(),
                active: () => e.isActive('bulletList'),
            },
            {
                label: '번호 목록',
                text: '1.',
                run: () => e.chain().focus().toggleOrderedList().run(),
                active: () => e.isActive('orderedList'),
            },
            {
                label: '인용',
                text: '❝',
                run: () => e.chain().focus().toggleBlockquote().run(),
                active: () => e.isActive('blockquote'),
            },
            {
                label: '코드 블록',
                text: '</>',
                class: 'font-mono',
                run: () => e.chain().focus().toggleCodeBlock().run(),
                active: () => e.isActive('codeBlock'),
            },
            {
                label: '구분선',
                text: '―',
                run: () => e.chain().focus().setHorizontalRule().run(),
                active: () => false,
            },
        ],
        [
            {
                label: '링크',
                text: '링크',
                run: setLink,
                active: () => e.isActive('link'),
            },
            {
                label: '이미지',
                text: '이미지',
                run: () => fileInput.value.click(),
                active: () => false,
            },
        ],
        [
            {
                label: '실행 취소',
                text: '↶',
                run: () => e.chain().focus().undo().run(),
                active: () => false,
                disabled: () => !e.can().undo(),
            },
            {
                label: '다시 실행',
                text: '↷',
                run: () => e.chain().focus().redo().run(),
                active: () => false,
                disabled: () => !e.can().redo(),
            },
        ],
    ];
});
</script>

<template>
    <div>
        <div
            class="rounded-md border border-stone-300 bg-white shadow-sm focus-within:border-red-700 focus-within:ring-1 focus-within:ring-red-700 dark:border-stone-700 dark:bg-stone-900 dark:focus-within:border-red-500 dark:focus-within:ring-red-500"
        >
            <div
                v-if="editor"
                role="toolbar"
                :aria-label="`${label} 서식`"
                class="flex flex-wrap items-center gap-1 rounded-t-md border-b border-stone-200 bg-stone-50 px-2 py-1.5 dark:border-stone-700 dark:bg-stone-800"
            >
                <EditorMenu label="글꼴">
                    <template #trigger>
                        <span class="w-24 truncate text-left">
                            {{ labelOf(fontOptions, textStyle('font')) }}
                        </span>
                    </template>
                    <template #default="{ close }">
                        <button
                            v-for="option in fontOptions"
                            :key="option.label"
                            type="button"
                            :aria-pressed="textStyle('font') === option.value"
                            :class="[
                                optionClass(textStyle('font') === option.value),
                                presetClass(PREFIXES.font, option.value),
                            ]"
                            @click="
                                setTextStyle('font', option.value);
                                close();
                            "
                        >
                            {{ option.label }}
                        </button>
                    </template>
                </EditorMenu>

                <EditorMenu label="글자 크기">
                    <template #trigger>
                        <span class="w-14 text-left">
                            {{ labelOf(sizeOptions, textStyle('size')) }}
                        </span>
                    </template>
                    <template #default="{ close }">
                        <button
                            v-for="option in sizeOptions"
                            :key="option.label"
                            type="button"
                            :aria-pressed="textStyle('size') === option.value"
                            :class="
                                optionClass(textStyle('size') === option.value)
                            "
                            @click="
                                setTextStyle('size', option.value);
                                close();
                            "
                        >
                            <span
                                :class="
                                    presetClass(PREFIXES.size, option.value)
                                "
                            >
                                {{ option.label }}
                            </span>
                        </button>
                    </template>
                </EditorMenu>

                <EditorMenu label="글자색">
                    <template #trigger>
                        <span
                            class="border-b-[3px] border-current px-0.5 font-bold leading-tight"
                            :class="
                                presetClass(PREFIXES.color, textStyle('color'))
                            "
                        >
                            가
                        </span>
                    </template>
                    <template #default="{ close }">
                        <button
                            type="button"
                            :aria-pressed="!textStyle('color')"
                            :class="optionClass(!textStyle('color'))"
                            @click="
                                setTextStyle('color', null);
                                close();
                            "
                        >
                            기본 색
                        </button>
                        <div class="grid grid-cols-4 gap-1 p-1">
                            <button
                                v-for="color in COLORS"
                                :key="color.value"
                                type="button"
                                :title="color.label"
                                :aria-label="color.label"
                                :aria-pressed="
                                    textStyle('color') === color.value
                                "
                                :class="
                                    swatchClass(
                                        textStyle('color') === color.value,
                                    )
                                "
                                @click="
                                    setTextStyle('color', color.value);
                                    close();
                                "
                            >
                                <span
                                    class="font-bold"
                                    :class="
                                        presetClass(PREFIXES.color, color.value)
                                    "
                                >
                                    가
                                </span>
                            </button>
                        </div>
                    </template>
                </EditorMenu>

                <EditorMenu label="형광펜">
                    <template #trigger>
                        <mark
                            class="rounded-sm px-1 font-bold"
                            :class="
                                presetClass(
                                    PREFIXES.highlight,
                                    highlight() ?? 'yellow',
                                )
                            "
                        >
                            가
                        </mark>
                    </template>
                    <template #default="{ close }">
                        <button
                            type="button"
                            :aria-pressed="!highlight()"
                            :class="optionClass(!highlight())"
                            @click="
                                setHighlight(null);
                                close();
                            "
                        >
                            없음
                        </button>
                        <div class="grid grid-cols-5 gap-1 p-1">
                            <button
                                v-for="color in HIGHLIGHTS"
                                :key="color.value"
                                type="button"
                                :title="color.label"
                                :aria-label="`형광펜 ${color.label}`"
                                :aria-pressed="highlight() === color.value"
                                :class="
                                    swatchClass(highlight() === color.value)
                                "
                                @click="
                                    setHighlight(color.value);
                                    close();
                                "
                            >
                                <mark
                                    class="rounded-sm px-1 font-bold"
                                    :class="
                                        presetClass(
                                            PREFIXES.highlight,
                                            color.value,
                                        )
                                    "
                                >
                                    가
                                </mark>
                            </button>
                        </div>
                    </template>
                </EditorMenu>

                <span
                    class="mx-1 h-5 w-px bg-stone-300 dark:bg-stone-600"
                    aria-hidden="true"
                />

                <template v-for="(group, index) in tools" :key="index">
                    <span
                        v-if="index > 0"
                        class="mx-1 h-5 w-px bg-stone-300 dark:bg-stone-600"
                        aria-hidden="true"
                    />
                    <button
                        v-for="tool in group"
                        :key="tool.label"
                        type="button"
                        :title="tool.label"
                        :aria-label="tool.label"
                        :aria-pressed="tool.active()"
                        :disabled="tool.disabled?.()"
                        class="min-w-8 rounded px-2 py-1 text-sm text-stone-700 transition hover:bg-stone-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 disabled:cursor-not-allowed disabled:opacity-40 dark:text-stone-300 dark:hover:bg-stone-700"
                        :class="[
                            tool.class,
                            tool.active() &&
                                'bg-orange-100 text-orange-700 hover:bg-orange-100 dark:bg-orange-900/50 dark:text-orange-300 dark:hover:bg-orange-900/50',
                        ]"
                        @click="tool.run"
                    >
                        {{ tool.text }}
                    </button>
                </template>
                <span
                    v-if="uploading"
                    class="ms-auto text-xs text-stone-500 dark:text-stone-400"
                    role="status"
                >
                    이미지 업로드 중… ({{ uploading }})
                </span>
            </div>

            <!-- Fixed height: long bodies scroll inside the editor, the toolbar stays in view. -->
            <div class="h-80 overflow-y-auto rounded-b-md sm:h-[26.5rem]">
                <EditorContent :editor="editor" class="h-full" />
            </div>
        </div>

        <input
            ref="fileInput"
            type="file"
            accept="image/jpeg,image/png,image/gif,image/webp"
            class="hidden"
            multiple
            @change="pickImages"
        />

        <p
            v-if="uploadError"
            class="mt-2 text-sm text-red-600 dark:text-red-400"
            role="alert"
        >
            {{ uploadError }}
        </p>
    </div>
</template>
