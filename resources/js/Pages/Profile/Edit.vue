<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    mustVerifyEmail: { type: Boolean },
    status: { type: String },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const initial = computed(() => (user.value?.name || 'U').charAt(0).toUpperCase());
</script>

<template>
    <Head title="Profil Saya" />

    <AuthenticatedLayout>
        <template #header>
            <div class="profile-header">
                <div>
                    <p class="eyebrow">AKUN SAYA</p>
                    <h2>Profil Saya</h2>
                    <p class="header-subtitle">Kelola informasi akun dan keamananmu dengan mudah.</p>
                </div>
                <div class="header-badge">
                    <span class="status-dot"></span>
                    Akun aktif
                </div>
            </div>
        </template>

        <div class="profile-page">
            <div class="profile-shell">
                <section class="profile-hero">
                    <div class="hero-pattern"></div>
                    <div class="hero-content">
                        <div class="avatar">{{ initial }}</div>
                        <div class="hero-copy">
                            <span class="hero-label">PROFIL PENGGUNA</span>
                            <h1>{{ user.name }}</h1>
                            <p>{{ user.email }}</p>
                        </div>
                    </div>
                    <div class="hero-side">
                        <div class="mini-stat">
                            <span class="mini-icon">✓</span>
                            <div>
                                <strong>Terhubung</strong>
                                <small>Informasi akun tersimpan</small>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="profile-grid">
                    <section class="profile-card main-card">
                        <div class="card-accent green"></div>
                        <div class="card-heading">
                            <div class="section-icon green-icon">✦</div>
                            <div>
                                <h3>Informasi Profil</h3>
                                <p>Perbarui nama dan alamat email yang digunakan pada akunmu.</p>
                            </div>
                        </div>
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                        />
                    </section>

                    <section class="profile-card security-card">
                        <div class="card-accent blue"></div>
                        <div class="card-heading">
                            <div class="section-icon blue-icon">⌁</div>
                            <div>
                                <h3>Keamanan Akun</h3>
                                <p>Gunakan kata sandi yang kuat untuk menjaga akun tetap aman.</p>
                            </div>
                        </div>
                        <UpdatePasswordForm />
                    </section>
                </div>

                <section class="profile-card danger-card">
                    <div class="danger-content">
                        <div class="card-heading">
                            <div class="section-icon red-icon">!</div>
                            <div>
                                <h3>Zona Berbahaya</h3>
                                <p>Penghapusan akun bersifat permanen dan tidak dapat dibatalkan.</p>
                            </div>
                        </div>
                        <DeleteUserForm />
                    </div>
                </section>

                <div class="profile-tip">
                    <span>💡</span>
                    <div>
                        <strong>Tips keamanan</strong>
                        <p>Jangan bagikan password akunmu kepada siapa pun dan gunakan password yang berbeda dari akun lain.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.profile-page {
    min-height: calc(100vh - 90px);
    padding: 28px 0 56px;
}

.profile-shell {
    width: min(1120px, calc(100% - 40px));
    margin: 0 auto;
}

.profile-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    width: min(1120px, calc(100% - 40px));
    margin: 0 auto;
}

.profile-header h2 {
    margin: 2px 0 4px;
    color: #102a2b;
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.03em;
}

.eyebrow,
.hero-label {
    margin: 0;
    color: #0b9b72;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .16em;
}

.header-subtitle {
    margin: 0;
    color: #6b7d83;
    font-size: 13px;
}

.header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border: 1px solid #ccefe2;
    border-radius: 999px;
    background: rgba(255,255,255,.72);
    color: #087d5e;
    font-size: 12px;
    font-weight: 800;
    box-shadow: 0 10px 25px rgba(10, 75, 62, .06);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #16b77f;
    box-shadow: 0 0 0 4px #dcf9ed;
}

.profile-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    min-height: 170px;
    padding: 30px 34px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 28px;
    background: linear-gradient(135deg, #064f43 0%, #08745d 55%, #0aa879 100%);
    box-shadow: 0 24px 60px rgba(4, 74, 61, .16);
}

.hero-pattern {
    position: absolute;
    inset: auto -90px -130px auto;
    width: 360px;
    height: 360px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    box-shadow: 0 0 0 35px rgba(255,255,255,.025), 0 0 0 70px rgba(255,255,255,.018);
}

.hero-content,
.hero-side {
    position: relative;
    z-index: 1;
}

.hero-content {
    display: flex;
    align-items: center;
    gap: 20px;
}

.avatar {
    display: grid;
    width: 78px;
    height: 78px;
    place-items: center;
    flex: 0 0 auto;
    border: 5px solid rgba(255,255,255,.18);
    border-radius: 24px;
    background: linear-gradient(145deg, #27d5a4, #08a87b);
    color: white;
    font-size: 30px;
    font-weight: 900;
    box-shadow: 0 15px 30px rgba(0,0,0,.14);
}

.hero-copy h1 {
    margin: 4px 0 3px;
    color: white;
    font-size: 29px;
    font-weight: 850;
    letter-spacing: -.035em;
}

.hero-copy p {
    margin: 0;
    color: rgba(255,255,255,.72);
    font-size: 14px;
}

.hero-label {
    color: #8af1d0;
}

.mini-stat {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 15px;
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 17px;
    background: rgba(255,255,255,.10);
    backdrop-filter: blur(8px);
}

.mini-icon {
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 12px;
    background: #d7faec;
    color: #087d5e;
    font-weight: 900;
}

.mini-stat strong,
.mini-stat small {
    display: block;
}

.mini-stat strong {
    color: white;
    font-size: 12px;
}

.mini-stat small {
    margin-top: 2px;
    color: rgba(255,255,255,.65);
    font-size: 10px;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1.08fr .92fr;
    gap: 18px;
    margin-top: 18px;
}

.profile-card {
    position: relative;
    overflow: hidden;
    border: 1px solid #e3ecea;
    border-radius: 24px;
    background: rgba(255,255,255,.88);
    box-shadow: 0 15px 45px rgba(18, 73, 64, .07);
    backdrop-filter: blur(10px);
}

.main-card,
.security-card {
    padding: 27px;
}

.card-accent {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
}

.card-accent.green { background: linear-gradient(90deg, #08a879, #58dfb3); }
.card-accent.blue { background: linear-gradient(90deg, #4f8df7, #83b8ff); }

.card-heading {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.section-icon {
    display: grid;
    width: 42px;
    height: 42px;
    place-items: center;
    flex: 0 0 auto;
    border-radius: 14px;
    font-weight: 900;
    font-size: 17px;
}

.green-icon { background: #dcf9ed; color: #07966e; }
.blue-icon { background: #e8f0ff; color: #4c80e8; }
.red-icon { background: #ffe9e9; color: #dc5353; }

.card-heading h3 {
    margin: 0;
    color: #172b32;
    font-size: 17px;
    font-weight: 800;
}

.card-heading p {
    max-width: 510px;
    margin: 4px 0 0;
    color: #75858a;
    font-size: 12px;
    line-height: 1.65;
}

:deep(.profile-card section header h2) {
    display: none;
}

:deep(.profile-card section header p) {
    display: none;
}

:deep(.profile-card form) {
    margin-top: 22px !important;
    display: grid;
    gap: 16px;
}

:deep(.profile-card form > div) {
    margin: 0 !important;
}

:deep(.profile-card label) {
    color: #40545a !important;
    font-size: 12px !important;
    font-weight: 700 !important;
}

:deep(.profile-card input) {
    width: 100% !important;
    margin-top: 7px !important;
    border: 1px solid #dce7e5 !important;
    border-radius: 13px !important;
    background: #f9fcfb !important;
    color: #182c31 !important;
    padding: 11px 13px !important;
    box-shadow: none !important;
    transition: .2s ease;
}

:deep(.profile-card input:focus) {
    border-color: #24b98b !important;
    background: white !important;
    box-shadow: 0 0 0 4px rgba(36,185,139,.10) !important;
}

:deep(.profile-card button) {
    border-radius: 12px !important;
    font-size: 12px !important;
    font-weight: 800 !important;
}

:deep(.profile-card .flex.items-center.gap-4) {
    margin-top: 2px;
}

:deep(.security-card form) {
    margin-top: 22px !important;
}

.danger-card {
    margin-top: 18px;
    padding: 24px 27px;
    border-color: #f1dddd;
    background: linear-gradient(135deg, #fff, #fffafa);
}

.danger-content :deep(section header h2),
.danger-content :deep(section header p) {
    display: none;
}

.danger-content :deep(section form) {
    display: none;
}

.danger-content :deep(section > button) {
    margin-top: 18px;
}

.profile-tip {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-top: 18px;
    padding: 15px 18px;
    border: 1px solid #d8eee6;
    border-radius: 18px;
    background: #effaf6;
}

.profile-tip > span {
    font-size: 18px;
}

.profile-tip strong {
    color: #126e59;
    font-size: 12px;
}

.profile-tip p {
    margin: 2px 0 0;
    color: #648079;
    font-size: 11px;
    line-height: 1.55;
}

@media (max-width: 900px) {
    .profile-grid { grid-template-columns: 1fr; }
    .profile-header { align-items: flex-start; }
    .header-badge { display: none; }
    .profile-hero { align-items: flex-start; flex-direction: column; }
    .hero-side { width: 100%; }
    .mini-stat { width: fit-content; }
}

@media (max-width: 560px) {
    .profile-shell,
    .profile-header { width: min(100% - 24px, 1120px); }
    .profile-page { padding-top: 18px; }
    .profile-hero { padding: 23px; border-radius: 22px; }
    .avatar { width: 64px; height: 64px; border-radius: 19px; font-size: 24px; }
    .hero-copy h1 { font-size: 23px; }
    .main-card,
    .security-card,
    .danger-card { padding: 21px; }
}
</style>
