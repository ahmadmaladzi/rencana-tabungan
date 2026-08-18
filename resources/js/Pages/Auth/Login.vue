<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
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
        <Head title="Masuk" />

        <h1 class="mb-1 text-center text-xl font-bold text-gray-800">Selamat Datang Kembali</h1>
        <p class="mb-6 text-center text-sm text-gray-500">Masuk untuk melanjutkan rencana tabunganmu</p>

        <div v-if="status" class="mb-4 text-sm font-medium text-emerald-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="email" value="Email" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full rounded-xl"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Password" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full rounded-xl"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <label class="flex items-center gap-2">
                <Checkbox name="remember" v-model:checked="form.remember" />
                <span class="text-sm text-gray-600">Ingat saya</span>
            </label>

            <PrimaryButton
                class="w-full items-center justify-center rounded-xl !bg-emerald-600 py-3 text-sm hover:!bg-emerald-700"
                :class="{ 'opacity-50': form.processing }"
                :disabled="form.processing"
            >
                Masuk
            </PrimaryButton>

            <p class="pt-1 text-center text-sm text-gray-500">
                Belum punya akun?
                <Link href="/register" class="font-medium text-emerald-600 hover:underline">Daftar di sini</Link>
            </p>
        </form>
    </GuestLayout>
</template>
