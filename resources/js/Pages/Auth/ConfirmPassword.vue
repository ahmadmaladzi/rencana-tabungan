<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Konfirmasi Kata Sandi" />

        <div class="auth-heading">
            <div class="welcome-icon">🛡️</div>
            <div class="auth-title">Konfirmasi kata sandi</div>
            <p class="auth-subtitle">
                Ini area aman aplikasi. Silakan konfirmasi kata sandimu
                sebelum melanjutkan.
            </p>
        </div>

        <form @submit.prevent="submit">
            <div class="field">
                <InputLabel for="password" value="Kata Sandi" />
                <TextInput
                    id="password"
                    type="password"
                    class="auth-input"
                    v-model="form.password"
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                    autofocus
                />
                <InputError class="auth-error" :message="form.errors.password" />
            </div>

            <button
                type="submit"
                class="auth-button"
                :class="{ 'opacity-50': form.processing }"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Memeriksa...' : 'Konfirmasi →' }}
            </button>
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
