<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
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

        <div class="auth-heading">
            <div class="welcome-icon">👋</div>
            <div class="auth-title">Selamat datang kembali</div>
            <p class="auth-subtitle">
                Masuk untuk melanjutkan rencana tabunganmu.
            </p>
        </div>

        <div v-if="status" class="status-message">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div class="field">
                <InputLabel for="email" value="Email" />
                <div class="input-wrap">
                    <TextInput
                        id="email"
                        type="email"
                        class="auth-input"
                        v-model="form.email"
                        placeholder="contoh@email.com"
                        required
                        autofocus
                        autocomplete="username"
                    />
                </div>
                <InputError class="auth-error" :message="form.errors.email" />
            </div>

            <div class="field">
                <InputLabel for="password" value="Kata Sandi" />
                <div class="input-wrap">
                    <TextInput
                        id="password"
                        type="password"
                        class="auth-input"
                        v-model="form.password"
                        placeholder="Masukkan kata sandi"
                        required
                        autocomplete="current-password"
                    />
                </div>
                <InputError class="auth-error" :message="form.errors.password" />
            </div>

            <div class="remember-row">
                <label class="remember-label">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span>Ingat saya</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="forgot-link"
                >
                    Lupa kata sandi?
                </Link>
            </div>

            <button
                type="submit"
                class="auth-button"
                :class="{ 'opacity-50': form.processing }"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Memproses...' : 'Masuk ke Dashboard →' }}
            </button>

            <p class="auth-footer">
                Belum punya akun?
                <Link :href="route('register')">Buat akun gratis</Link>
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
