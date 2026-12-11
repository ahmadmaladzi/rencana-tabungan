<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head title="Verifikasi Email" />

        <div class="auth-heading">
            <div class="welcome-icon">✉️</div>
            <div class="auth-title">Verifikasi emailmu</div>
            <p class="auth-subtitle">
                Terima kasih sudah mendaftar! Sebelum mulai, silakan verifikasi
                alamat emailmu dengan mengklik tautan yang baru kami kirimkan.
                Jika belum menerima email, kami akan mengirimkannya lagi.
            </p>
        </div>

        <div v-if="verificationLinkSent" class="status-message">
            Tautan verifikasi baru telah dikirim ke alamat email yang kamu
            daftarkan.
        </div>

        <form @submit.prevent="submit">
            <button
                type="submit"
                class="auth-button"
                :class="{ 'opacity-50': form.processing }"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Mengirim...' : 'Kirim Ulang Email Verifikasi →' }}
            </button>

            <p class="auth-footer">
                Sudah verifikasi?
                <Link :href="route('logout')" method="post" as="button">Keluar</Link>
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
