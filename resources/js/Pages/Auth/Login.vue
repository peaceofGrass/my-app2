<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="로그인" />

        <div class="mb-6 text-center">
            <h1 class="text-xl font-bold text-stone-900 dark:text-stone-100">
                로그인
            </h1>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                다시 만나서 반가워요.
            </p>
        </div>

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="이메일" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="비밀번호" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span
                        class="ms-2 text-sm text-stone-600 dark:text-stone-400"
                        >로그인 상태 유지</span
                    >
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="rounded text-sm text-stone-500 underline-offset-4 hover:text-orange-600 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 focus-visible:ring-offset-2 dark:text-stone-400 dark:hover:text-orange-400 dark:focus-visible:ring-offset-stone-800"
                >
                    비밀번호를 잊으셨나요?
                </Link>
            </div>

            <button
                type="submit"
                class="btn-meadow group mt-6 inline-flex w-full items-center justify-center gap-2 px-5 py-2.5 text-sm focus:outline-none disabled:cursor-not-allowed disabled:opacity-60"
                :disabled="form.processing"
            >
                <svg
                    v-if="form.processing"
                    class="h-4 w-4 animate-spin"
                    viewBox="0 0 24 24"
                    fill="none"
                    aria-hidden="true"
                >
                    <circle
                        cx="12"
                        cy="12"
                        r="9"
                        stroke="currentColor"
                        stroke-opacity="0.3"
                        stroke-width="3"
                    />
                    <path
                        d="M21 12a9 9 0 0 0-9-9"
                        stroke="currentColor"
                        stroke-width="3"
                        stroke-linecap="round"
                    />
                </svg>
                <span>{{ form.processing ? '로그인하는 중…' : '로그인' }}</span>
                <svg
                    v-if="!form.processing"
                    class="h-4 w-4 transition-transform duration-200 motion-safe:group-hover:translate-x-0.5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </button>

            <p
                class="mt-5 text-center text-sm text-stone-500 dark:text-stone-400"
            >
                아직 계정이 없으신가요?
                <Link
                    :href="route('register')"
                    class="ms-1 rounded font-semibold text-orange-600 underline-offset-4 hover:text-orange-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 focus-visible:ring-offset-2 dark:text-orange-400 dark:hover:text-orange-300 dark:focus-visible:ring-offset-stone-800"
                >
                    회원가입
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>
