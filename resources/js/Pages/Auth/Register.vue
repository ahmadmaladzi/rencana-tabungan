<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Daftar" />

        <div class="auth-heading">
            <div class="welcome-icon">🌱</div>
            <div class="auth-title">Mulai perjalananmu</div>
            <p class="auth-subtitle">
                Buat akun dan mulai susun target tabunganmu hari ini.
            </p>
        </div>

        <form @submit.prevent="submit">
            <div class="field">
                <InputLabel for="name" value="Nama Lengkap" />
                <TextInput
                    id="name"
                    type="text"
                    class="auth-input"
                    v-model="form.name"
                    placeholder="Masukkan nama kamu"
                    required
                    autofocus
                    autocomplete="name"
                />
                <InputError class="auth-error" :message="form.errors.name" />
            </div>

            <div class="field">
                <InputLabel for="email" value="Email" />
                <TextInput
                    id="email"
                    type="email"
                    class="auth-input"
                    v-model="form.email"
                    placeholder="contoh@email.com"
                    required
                    autocomplete="username"
                />
                <InputError class="auth-error" :message="form.errors.email" />
            </div>

            <div class="field">
                <InputLabel for="password" value="Kata Sandi" />
                <TextInput
                    id="password"
                    type="password"
                    class="auth-input"
                    v-model="form.password"
                    placeholder="Buat kata sandi"
                    required
                    autocomplete="new-password"
                />
                <InputError class="auth-error" :message="form.errors.password" />
            </div>

            <div class="field">
                <InputLabel for="password_confirmation" value="Konfirmasi Kata Sandi" />
                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="auth-input"
                    v-model="form.password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                    autocomplete="new-password"
                />
                <InputError class="auth-error" :message="form.errors.password_confirmation" />
            </div>

            <button
                type="submit"
                class="auth-button"
                :class="{ 'opacity-50': form.processing }"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Membuat akun...' : 'Buat Akun →' }}
            </button>

            <p class="auth-footer">
                Sudah punya akun?
                <Link :href="route('login')">Masuk di sini</Link>
            </p>
        </form>
    </GuestLayout>
</template>

<style scoped>
.auth-heading { margin-bottom: 2px; }
.welcome-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 17px;
    border-radius: 14px;
    background: #ecfdf5;
    font-size: 19px;
}
</style>
