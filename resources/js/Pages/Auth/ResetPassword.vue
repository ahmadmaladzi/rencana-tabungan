<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Reset Kata Sandi" />

        <div class="auth-heading">
            <div class="welcome-icon">🔒</div>
            <div class="auth-title">Buat kata sandi baru</div>
            <p class="auth-subtitle">
                Masukkan kata sandi baru untuk akunmu. Pastikan mudah kamu
                ingat tetapi tetap aman.
            </p>
        </div>

        <form @submit.prevent="submit">
            <div class="field">
                <InputLabel for="email" value="Email" />
                <TextInput
                    id="email"
                    type="email"
                    class="auth-input"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />
                <InputError class="auth-error" :message="form.errors.email" />
            </div>

            <div class="field">
                <InputLabel for="password" value="Kata Sandi Baru" />
                <TextInput
                    id="password"
                    type="password"
                    class="auth-input"
                    v-model="form.password"
                    placeholder="Masukkan kata sandi baru"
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
                    placeholder="Ulangi kata sandi baru"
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
                {{ form.processing ? 'Menyimpan...' : 'Simpan Kata Sandi Baru →' }}
            </button>

            <p class="auth-footer">
                Ingat kata sandimu?
                <Link :href="route('login')">Masuk di sini</Link>
            </p>
        </form>
    </GuestLayout>
</template>

<style scoped>
.auth-heading { margin-bottom: 22px; }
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
