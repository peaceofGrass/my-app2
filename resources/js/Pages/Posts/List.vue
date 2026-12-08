<script setup>
import Pagination from '@/Components/Pagination.vue';
import BlogLayout from '@/Layouts/BlogLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';

const props = defineProps({
    posts: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({ q: '' }),
    },
});

const search = computed(() => props.filters.q ?? '');

// Attachment ids whose image failed to load, so the row hides its thumbnail.
const brokenImages = reactive(new Set());

const thumbnail = (post) =>
    post.attachments.find(
        (attachment) =>
            attachment.mime_type.startsWith('image/') &&
            !brokenImages.has(attachment.id),
    );

const formatDate = (value) =>
    new Date(value).toLocaleDateString('ko-KR', { dateStyle: 'medium' });

const formatCount = (value) => (value ?? 0).toLocaleString('ko-KR');
</script>

<template>
    <Head :title="search ? `'${search}' 검색` : 'Posts'" />

    <BlogLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2
                    class="text-xl font-semibold leading-tight text-stone-800 dark:text-stone-200"
                >
                    Posts
                </h2>
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('posts.create')"
                    class="btn-meadow group inline-flex items-center gap-2 px-4 py-1.5 text-sm focus:outline-none"
                >
                    <svg
                        class="h-4 w-4 transition-transform duration-150 group-hover:-rotate-12"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        aria-hidden="true"
                    >
                        <path
                            d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793ZM11.379 5.793 3 14.172V17h2.828l8.38-8.379-2.83-2.828Z"
                        />
                    </svg>
                    글쓰기
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto w-full px-4 sm:px-6 md:w-3/5 md:px-0">
                <div
                    v-if="search"
                    class="mb-6 flex flex-wrap items-center justify-between gap-3"
                >
                    <p
                        class="text-sm text-stone-600 dark:text-stone-400"
                        role="status"
                    >
                        <span
                            class="font-semibold text-stone-900 dark:text-stone-100"
                            >'{{ search }}'</span
                        >
                        검색 결과
                        <span
                            class="font-semibold text-orange-600 dark:text-orange-400"
                            >{{ posts.total.toLocaleString('ko-KR') }}</span
                        >건
                    </p>
                    <Link
                        :href="route('posts.list')"
                        class="rounded text-sm text-stone-500 transition hover:text-orange-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 dark:text-stone-400 dark:hover:text-orange-400"
                    >
                        전체 글 보기
                    </Link>
                </div>

                <p
                    v-if="posts.data.length === 0"
                    class="rounded-lg bg-white p-12 text-center text-stone-500 shadow-sm dark:bg-stone-800 dark:text-stone-400"
                >
                    {{
                        search
                            ? '검색 결과가 없습니다.'
                            : '아직 게시글이 없습니다.'
                    }}
                </p>

                <ul
                    v-else
                    class="divide-y divide-stone-200 overflow-hidden rounded-lg bg-white shadow-sm dark:divide-stone-700 dark:bg-stone-800"
                >
                    <li v-for="post in posts.data" :key="post.id">
                        <Link
                            :href="route('posts.show', post.id)"
                            class="group flex min-h-20 items-center gap-4 px-4 py-4 transition hover:bg-stone-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-orange-500 sm:px-5 dark:hover:bg-stone-700/50"
                        >
                            <div
                                v-if="thumbnail(post)"
                                class="aspect-square w-14 shrink-0 overflow-hidden rounded-md bg-stone-100 ring-1 ring-stone-200 dark:bg-stone-700 dark:ring-stone-700"
                            >
                                <img
                                    :src="thumbnail(post).url"
                                    :alt="thumbnail(post).original_name"
                                    class="block h-full w-full max-w-none object-cover object-center"
                                    loading="lazy"
                                    @error="
                                        brokenImages.add(thumbnail(post).id)
                                    "
                                />
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3
                                    class="truncate font-semibold text-stone-900 group-hover:text-orange-600 dark:text-stone-100 dark:group-hover:text-orange-400"
                                >
                                    {{ post.title }}
                                </h3>
                                <div
                                    class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-500 dark:text-stone-400"
                                >
                                    <span>{{ post.user.name }}</span>
                                    <time :datetime="post.created_at">
                                        {{ formatDate(post.created_at) }}
                                    </time>
                                    <span
                                        >조회
                                        {{ formatCount(post.views) }}</span
                                    >
                                    <span
                                        class="inline-flex items-center gap-1"
                                    >
                                        <svg
                                            class="h-3.5 w-3.5 text-orange-500"
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="m9.653 16.915-.005-.003-.019-.01a20.759 20.759 0 0 1-1.162-.682 22.045 22.045 0 0 1-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 0 1 8-2.828A4.5 4.5 0 0 1 18 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 0 1-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 0 1-.69.001l-.002-.001Z"
                                            />
                                        </svg>
                                        <span class="sr-only">좋아요</span>
                                        {{ formatCount(post.likes_count) }}
                                    </span>
                                </div>
                            </div>
                        </Link>
                    </li>
                </ul>

                <Pagination :paginator="posts" class="mt-10" />
            </div>
        </div>
    </BlogLayout>
</template>
