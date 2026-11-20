<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    // A Laravel length-aware paginator, as serialized to the page props.
    paginator: {
        type: Object,
        required: true,
    },
});

// The first and last links are the previous/next arrows, rendered separately.
const pages = computed(() => props.paginator.links.slice(1, -1));

// In the compact layout, a new page should start from the top of the list.
const keepScrollOnWideScreens = () =>
    window.matchMedia('(min-width: 768px)').matches;

const arrowClass = (url) => [
    'group inline-flex shrink-0 items-center gap-1 px-2 py-2 text-[15px] font-semibold focus:outline-none',
    url
        ? 'meadow-page meadow-page-arrow'
        : 'cursor-not-allowed text-stone-300 dark:text-stone-600',
];
</script>

<template>
    <nav
        v-if="paginator.last_page > 1"
        class="flex justify-center"
        aria-label="페이지 이동"
    >
        <div
            class="meadow-pager flex w-full max-w-xs items-end justify-between gap-6 p-1.5 md:w-auto md:max-w-none"
        >
            <component
                :is="paginator.prev_page_url ? Link : 'span'"
                :href="paginator.prev_page_url ?? undefined"
                :preserve-scroll="
                    paginator.prev_page_url
                        ? keepScrollOnWideScreens
                        : undefined
                "
                :class="arrowClass(paginator.prev_page_url)"
                aria-label="이전 페이지"
                :aria-disabled="paginator.prev_page_url ? undefined : 'true'"
            >
                <svg
                    class="h-4 w-4 transition-transform motion-safe:group-hover:-translate-x-0.5"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                >
                    <path
                        fill-rule="evenodd"
                        d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z"
                        clip-rule="evenodd"
                    />
                </svg>
                이전
            </component>

            <!-- Small screens: a compact "3 / 12". -->
            <div class="flex flex-1 justify-center py-2 md:hidden">
                <p
                    class="text-[15px] tabular-nums text-stone-500 dark:text-stone-400"
                >
                    <span class="sr-only">
                        전체 {{ paginator.last_page }}페이지 중
                        {{ paginator.current_page }}페이지
                    </span>
                    <span aria-hidden="true">
                        <span
                            class="font-bold text-green-800 dark:text-green-300"
                            >{{ paginator.current_page }}</span
                        >
                        / {{ paginator.last_page }}
                    </span>
                </p>
            </div>

            <!-- Wider screens: every page number. -->
            <ul class="hidden items-end gap-1 md:flex">
                <li v-for="(link, index) in pages" :key="index">
                    <span
                        v-if="link.url === null"
                        class="px-1 py-2 text-[15px] text-stone-400 dark:text-stone-500"
                        aria-hidden="true"
                    >
                        …
                    </span>
                    <span
                        v-else-if="link.active"
                        class="meadow-page-current inline-block min-w-9 px-2 py-2 text-center text-[15px] tabular-nums"
                        aria-current="page"
                        :aria-label="`${link.label} 페이지`"
                    >
                        {{ link.label }}
                    </span>
                    <Link
                        v-else
                        :href="link.url"
                        preserve-scroll
                        class="meadow-page inline-block min-w-9 px-2 py-2 text-center text-[15px] tabular-nums focus:outline-none"
                        :aria-label="`${link.label} 페이지`"
                    >
                        {{ link.label }}
                    </Link>
                </li>
            </ul>

            <component
                :is="paginator.next_page_url ? Link : 'span'"
                :href="paginator.next_page_url ?? undefined"
                :preserve-scroll="
                    paginator.next_page_url
                        ? keepScrollOnWideScreens
                        : undefined
                "
                :class="arrowClass(paginator.next_page_url)"
                aria-label="다음 페이지"
                :aria-disabled="paginator.next_page_url ? undefined : 'true'"
            >
                다음
                <svg
                    class="h-4 w-4 transition-transform motion-safe:group-hover:translate-x-0.5"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                >
                    <path
                        fill-rule="evenodd"
                        d="M7.2 15.8a.75.75 0 0 1 0-1.06L11.94 10 7.2 5.26A.75.75 0 1 1 8.26 4.2l5.27 5.27a.75.75 0 0 1 0 1.06l-5.27 5.27a.75.75 0 0 1-1.06 0Z"
                        clip-rule="evenodd"
                    />
                </svg>
            </component>
        </div>
    </nav>
</template>
