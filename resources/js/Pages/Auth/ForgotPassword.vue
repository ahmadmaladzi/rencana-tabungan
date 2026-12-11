<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Lupa Kata Sandi" />

        <div class="auth-heading">
            <div class="welcome-icon">🔑</div>
            <div class="auth-title">Lupa kata sandi?</div>
            <p class="auth-subtitle">
                Tidak masalah. Masukkan alamat emailmu dan kami akan
                mengirimkan tautan untuk membuat kata sandi baru.
            </p>
        </div>

        <div v-if="status" class="status-message">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div class="field">
                <InputLabel for="email" value="Email" />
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
                <InputError class="auth-error" :message="form.errors.email" />
            </div>

            <button
                type="submit"
                class="auth-button"
                :class="{ 'opacity-50': form.processing }"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Mengirim...' : 'Kirim Tautan Reset →' }}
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
