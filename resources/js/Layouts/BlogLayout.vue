<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import SearchBox from '@/Components/SearchBox.vue';
import UserMenu from '@/Components/UserMenu.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    // 'meadow' (patterned lawn) for browsing; 'paper' (plain magazine paper) for reading.
    background: {
        type: String,
        default: 'meadow',
        validator: (value) => ['meadow', 'paper'].includes(value),
    },
});
</script>

<template>
    <div
        class="min-h-screen"
        :class="background === 'paper' ? 'paper-bg' : 'meadow-bg'"
    >
        <nav class="bg-white dark:bg-stone-800">
            <div
                class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8"
            >
                <Link
                    :href="route('posts.index')"
                    class="flex shrink-0 items-center gap-3"
                >
                    <ApplicationLogo class="block h-12 w-auto" />
                    <span
                        class="hidden text-lg font-semibold text-stone-800 sm:inline dark:text-stone-200"
                    >
                        Blog
                    </span>
                </Link>

                <div
                    class="flex items-center gap-3 text-sm font-medium sm:gap-4"
                >
                    <SearchBox />
                    <template v-if="$page.props.auth.user">
                        <UserMenu />
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-stone-700 hover:text-stone-900 dark:text-stone-300 dark:hover:text-white"
                        >
                            Log in
                        </Link>
                        <Link
                            :href="route('register')"
                            class="text-stone-700 hover:text-stone-900 dark:text-stone-300 dark:hover:text-white"
                        >
                            Register
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <header
            class="soft-divider-t bg-white dark:bg-stone-800"
            v-if="$slots.header"
        >
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main class="page-fade">
            <slot />
        </main>
    </div>
</template>
