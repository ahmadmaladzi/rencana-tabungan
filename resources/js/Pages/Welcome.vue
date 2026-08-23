<script setup>
import { Head, Link } from '@inertiajs/vue3';

const scrollToSection = (id) => {
    const element = document.getElementById(id);

    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start',
        });
    }
};
</script>

<template>
    <Head title="RencanaTabungan — Wujudkan Targetmu" />

    <div class="page">

        <!-- =====================================================
             BACKGROUND DECORATION
        ====================================================== -->

        <div class="bg-decoration">

            <div class="bg-orb orb-1"></div>
            <div class="bg-orb orb-2"></div>
            <div class="bg-orb orb-3"></div>

            <div class="dot-pattern dots-left"></div>
            <div class="dot-pattern dots-right"></div>

            <div class="curve curve-one"></div>
            <div class="curve curve-two"></div>

        </div>


        <!-- =====================================================
             NAVBAR
        ====================================================== -->

        <header class="navbar-wrapper">

            <nav class="navbar">

                <Link href="/" class="brand">

                  <img src="/images/logo.png" alt="RencanaTabungan" class="h-10 w-10 object-contain" />

                    <span class="brand-name">
                        Rencana<span>Tabungan</span>
                    </span>

                </Link>


                <div class="nav-menu">

                    <button @click="scrollToSection('fitur')">
                        Fitur
                    </button>

                    <button @click="scrollToSection('cara-kerja')">
                        Cara Kerja
                    </button>

                    <button @click="scrollToSection('preview')">
                        Preview
                    </button>

                </div>


                <div class="nav-actions">

                    <template v-if="$page.props.auth.user">

                        <Link
                            :href="route('home')"
                            class="login-button"
                        >
                            Dashboard
                        </Link>

                    </template>


                    <template v-else>

                        <Link
                            :href="route('login')"
                            class="login-button"
                        >
                            Masuk
                        </Link>

                        <Link
                            :href="route('register')"
                            class="nav-cta"
                        >
                            Mulai Gratis
                            <span>→</span>
                        </Link>

                    </template>

                </div>

            </nav>

        </header>


        <!-- =====================================================
             HERO
        ====================================================== -->

        <main>

            <section class="hero">

                <div class="hero-container">


                    <!-- HERO TEXT -->

                    <div class="hero-content">

                        <div class="hero-badge">

                            <span class="badge-dot"></span>

                            Atur uang. Kejar tujuan. Nikmati hasilnya.

                        </div>


                        <h1>

                            Menabung jadi

                            <span>
                                lebih terarah.
                            </span>

                        </h1>


                        <div class="title-line"></div>


                        <p class="hero-description">

                            Rencanakan target, catat setiap tabungan,
                            dan lihat progresmu dalam satu tempat.
                            Biar tujuan besar terasa lebih dekat,
                            sedikit demi sedikit.

                        </p>


                        <div class="hero-buttons">

                            <template v-if="!$page.props.auth.user">

                                <Link
                                    :href="route('register')"
                                    class="primary-button"
                                >

                                    Mulai Menabung

                                    <span>→</span>

                                </Link>


                                <Link
                                    :href="route('login')"
                                    class="secondary-button"
                                >
                                    Saya Sudah Punya Akun
                                </Link>

                            </template>


                            <Link
                                v-else
                                :href="route('home')"
                                class="primary-button"
                            >

                                Buka Dashboard

                                <span>→</span>

                            </Link>

                        </div>


                        <div class="hero-points">

                            <span>
                                <b>✓</b>
                                Gratis digunakan
                            </span>

                            <span>
                                <b>✓</b>
                                Simpel & rapi
                            </span>

                            <span>
                                <b>✓</b>
                                Bisa diakses dari HP
                            </span>

                        </div>

                    </div>


                    <!-- HERO IMAGE -->

                    <div class="hero-visual">

                        <div class="hero-glow"></div>


                        <div class="hero-image-wrapper">

                            <!--
                                GANTI FOTO INI:
                                public/images/hero.jpg
                            -->

                            <img
                                src="/images/menabung.jfif"
                                alt="Foto utama RencanaTabungan"
                                class="hero-image"
                            />

                            <div class="image-overlay"></div>


                            <!-- PROGRESS FLOAT -->

                            <div class="floating-progress">

                                <div class="floating-icon">
                                    ✓
                                </div>

                                <div>

                                    <small>
                                        PROGRESS
                                    </small>

                                    <strong>
                                        Makin dekat!
                                    </strong>

                                </div>

                            </div>


                            <!-- TOTAL FLOAT -->

                            <div class="floating-total">

                                <div>

                                    <small>
                                        TOTAL TERKUMPUL
                                    </small>

                                    <strong>
                                        Rp 7.500.000
                                    </strong>

                                </div>

                                <span class="chart-icon">
                                    ↗
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- HERO BOTTOM DECOR -->

                <div class="hero-sparkle sparkle-1">✦</div>
                <div class="hero-sparkle sparkle-2">✦</div>

            </section>


            <!-- =====================================================
                 FEATURE
            ====================================================== -->

            <section
                id="fitur"
                class="features-section"
            >

                <div class="section-container">


                    <div class="section-heading light-heading">

                        <div class="section-label">
                            FITUR UTAMA
                        </div>

                        <h2>
                            Semua yang kamu butuhkan
                            <span>untuk menabung.</span>
                        </h2>

                        <p>
                            RencanaTabungan membantu kamu mengatur
                            target dan melihat perkembangan tabungan
                            dengan cara yang sederhana.
                        </p>

                    </div>


                    <div class="feature-grid">


                        <!-- FEATURE 1 -->

                        <div class="feature-card feature-green">

                            <div class="feature-number">
                                01
                            </div>

                            <div class="feature-icon">
                                🎯
                            </div>

                            <h3>
                                Target yang jelas
                            </h3>

                            <p>
                                Tentukan nominal dan tanggal tujuan
                                supaya kamu tahu apa yang sedang
                                dikejar.
                            </p>

                            <div class="feature-link">
                                Atur tujuanmu
                                <span>→</span>
                            </div>

                        </div>


                        <!-- FEATURE 2 -->

                        <div class="feature-card feature-yellow">

                            <div class="feature-number">
                                02
                            </div>

                            <div class="feature-icon">
                                💰
                            </div>

                            <h3>
                                Catatan tabungan
                            </h3>

                            <p>
                                Setiap kali menabung, masukkan
                                nominalnya dan biarkan progres
                                tercatat dengan rapi.
                            </p>

                            <div class="feature-link">
                                Catat tabungan
                                <span>→</span>
                            </div>

                        </div>


                        <!-- FEATURE 3 -->

                        <div class="feature-card feature-blue">

                            <div class="feature-number">
                                03
                            </div>

                            <div class="feature-icon">
                                📈
                            </div>

                            <h3>
                                Progres visual
                            </h3>

                            <p>
                                Lihat seberapa dekat kamu dengan
                                setiap tujuan melalui tampilan
                                yang mudah dipahami.
                            </p>

                            <div class="feature-link">
                                Lihat progres
                                <span>→</span>
                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- =====================================================
                 PREVIEW
            ====================================================== -->

            <section
                id="preview"
                class="preview-section"
            >

                <div class="section-container preview-container">


                    <!-- TEXT -->

                    <div class="preview-text">

                        <div class="section-label green-label">
                            PREVIEW
                        </div>

                        <h2>
                            Progress yang kelihatan,
                            <span>bikin makin semangat.</span>
                        </h2>

                        <p>
                            Setiap tujuan punya kartu sendiri.
                            Kamu bisa melihat nominal terkumpul,
                            target, tanggal, dan statusnya tanpa
                            harus menghitung manual.
                        </p>


                        <div class="check-list">

                            <div>
                                <span>✓</span>
                                Informasi target lebih terorganisir
                            </div>

                            <div>
                                <span>✓</span>
                                Progress otomatis lebih mudah dipantau
                            </div>

                            <div>
                                <span>✓</span>
                                Semua tujuan tersimpan dalam satu dashboard
                            </div>

                        </div>

                    </div>


                    <!-- DASHBOARD -->

                    <div class="dashboard-mockup">

                        <div class="dashboard-sidebar">

                            <div class="side-logo">
                                R
                            </div>

                            <p class="side-title">
                                RencanaTabungan
                            </p>


                            <div class="side-menu active">
                                <span>⌂</span>
                                Dashboard
                            </div>

                            <div class="side-menu">
                                <span>♡</span>
                                Target Saya
                            </div>

                            <div class="side-menu">
                                <span>◉</span>
                                Tabungan
                            </div>

                            <div class="side-menu">
                                <span>◷</span>
                                Riwayat
                            </div>

                            <div class="side-menu">
                                <span>●</span>
                                Profil
                            </div>


                            <div class="side-plant">
                                🌱
                            </div>

                        </div>


                        <div class="dashboard-content">

                            <div class="dashboard-header">

                                <div>

                                    <small>
                                        RencanaTabungan
                                    </small>

                                    <h3>
                                        Dashboard Saya
                                    </h3>

                                </div>

                                <span class="target-count">
                                    3 Target
                                </span>

                            </div>


                            <!-- STATS -->

                            <div class="dashboard-stats">

                                <div class="stat-card stat-green">

                                    <small>
                                        TERKUMPUL
                                    </small>

                                    <strong>
                                        Rp 26,5 jt
                                    </strong>

                                </div>


                                <div class="stat-card stat-blue">

                                    <small>
                                        TOTAL TARGET
                                    </small>

                                    <strong>
                                        Rp 35 jt
                                    </strong>

                                </div>


                                <div class="stat-card stat-purple">

                                    <small>
                                        TERCAPAI
                                    </small>

                                    <strong>
                                        1 / 3
                                    </strong>

                                </div>

                            </div>


                            <!-- TARGET 1 -->

                            <div class="target-card">

                                <div class="target-top">

                                    <div>

                                        <strong>
                                            Liburan Impian
                                        </strong>

                                        <small>
                                            Target 20 Desember 2026
                                        </small>

                                    </div>

                                    <b class="green-text">
                                        75%
                                    </b>

                                </div>


                                <div class="progress-track">

                                    <div
                                        class="progress-value progress-75"
                                    ></div>

                                </div>


                                <div class="target-bottom">

                                    <span>
                                        Rp 7.500.000
                                    </span>

                                    <small>
                                        Rp 10.000.000
                                    </small>

                                </div>

                            </div>


                            <!-- TARGET 2 -->

                            <div class="target-card">

                                <div class="target-top">

                                    <div>

                                        <strong>
                                            Laptop Baru
                                        </strong>

                                        <small>
                                            Target 1 Maret 2027
                                        </small>

                                    </div>

                                    <b class="orange-text">
                                        40%
                                    </b>

                                </div>


                                <div class="progress-track">

                                    <div
                                        class="progress-value progress-40"
                                    ></div>

                                </div>


                                <div class="target-bottom">

                                    <span>
                                        Rp 4.000.000
                                    </span>

                                    <small>
                                        Rp 10.000.000
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- =====================================================
                 HOW IT WORKS
            ====================================================== -->

            <section
                id="cara-kerja"
                class="how-section"
            >

                <div class="section-container">


                    <div class="how-layout">


                        <!-- LEFT -->

                        <div class="how-intro">

                            <div class="section-label dark-label">
                                CARA KERJA
                            </div>

                            <h2>
                                Dari rencana kecil
                                sampai target
                                <span>tercapai.</span>
                            </h2>

                            <p>
                                Tiga langkah sederhana untuk membuat
                                kebiasaan menabung terasa lebih terarah.
                            </p>

                        </div>


                        <!-- STEPS -->

                        <div class="steps-grid">


                            <div class="step-card">

                                <div class="step-number">
                                    01
                                </div>

                                <div class="step-icon">
                                    👤
                                </div>

                                <h3>
                                    Daftar akun
                                </h3>

                                <p>
                                    Buat akun dan masuk ke ruang
                                    tabunganmu sendiri.
                                </p>

                                <div class="step-arrow">
                                    ↓
                                </div>

                            </div>


                            <div class="step-card">

                                <div class="step-number">
                                    02
                                </div>

                                <div class="step-icon">
                                    🎯
                                </div>

                                <h3>
                                    Buat tujuan
                                </h3>

                                <p>
                                    Tentukan nama, nominal target,
                                    dan tanggal yang ingin dicapai.
                                </p>

                                <div class="step-arrow">
                                    ↓
                                </div>

                            </div>


                            <div class="step-card">

                                <div class="step-number">
                                    03
                                </div>

                                <div class="step-icon">
                                    💰⏳
                                </div>

                                <h3>
                                    Mulai nabung
                                </h3>

                                <p>
                                    Catat tabunganmu dan lihat
                                    progresnya bergerak menuju target.
                                </p>

                                <div class="step-arrow">
                                    ✓
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- =====================================================
                 CTA
            ====================================================== -->

            <section
                v-if="!$page.props.auth.user"
                class="cta-section"
            >

                <div class="cta-box">

                    <div class="cta-glow"></div>

                    <div class="cta-content">

                        <div class="section-label cta-label">
                            MULAI HARI INI
                        </div>

                        <h2>
                            Satu target.
                            <span>Satu langkah kecil.</span>
                        </h2>

                        <p>
                            Buat rencana pertamamu dan mulai
                            lihat progresnya.
                        </p>

                        <Link
                            :href="route('register')"
                            class="cta-button"
                        >
                            Buat Akun Gratis
                            <span>→</span>
                        </Link>

                    </div>

                </div>

            </section>

        </main>


        <!-- =====================================================
             FOOTER
        ====================================================== -->

        <footer class="footer">

            <div class="footer-container">

                <div class="footer-brand">

                    <span class="brand-logo small">
                        R
                    </span>

                    <span>
                        Rencana<span>Tabungan</span>
                    </span>

                </div>


                <p>
                    Plan it. Save it. Achieve it.
                </p>


                <span class="copyright">
                    © 2026 RencanaTabungan
                </span>

            </div>

        </footer>

    </div>
</template>


<style scoped>

/* =========================================================
   GLOBAL
========================================================= */

:global(*) {
    box-sizing: border-box;
}

:global(html) {
    scroll-behavior: smooth;
}

:global(body) {
    margin: 0;
    font-family:
        Inter,
        ui-sans-serif,
        system-ui,
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        sans-serif;
}


/* =========================================================
   PAGE
========================================================= */

.page {
    position: relative;
    min-height: 100vh;
    overflow: hidden;

    color: #0f172a;

    background:
        linear-gradient(
            135deg,
            #effbf5 0%,
            #e7f8ef 35%,
            #f0faf5 65%,
            #dff7eb 100%
        );
}


/* =========================================================
   BACKGROUND
========================================================= */

.bg-decoration {
    position: absolute;
    inset: 0;

    overflow: hidden;

    pointer-events: none;

    z-index: 0;
}

.bg-orb {
    position: absolute;

    border-radius: 999px;

    filter: blur(80px);

    opacity: .5;
}

.orb-1 {
    width: 420px;
    height: 420px;

    top: -170px;
    left: -150px;

    background: #b7f5d5;
}

.orb-2 {
    width: 400px;
    height: 400px;

    right: -180px;
    top: 300px;

    background: #8ee8c0;
}

.orb-3 {
    width: 320px;
    height: 320px;

    left: 35%;
    bottom: 400px;

    background: #d9f99d;

    opacity: .25;
}

.dot-pattern {
    position: absolute;

    width: 90px;
    height: 90px;

    opacity: .35;

    background-image:
        radial-gradient(
            #34d399 1.5px,
            transparent 1.5px
        );

    background-size: 12px 12px;
}

.dots-left {
    left: 4%;
    top: 320px;
}

.dots-right {
    right: 5%;
    top: 560px;
}

.curve {
    position: absolute;

    width: 600px;
    height: 200px;

    border: 1px solid rgba(16,185,129,.18);

    border-radius: 50%;

    transform: rotate(-15deg);
}

.curve-one {
    right: -300px;
    top: 520px;
}

.curve-two {
    right: -280px;
    top: 570px;
}


/* =========================================================
   NAVBAR
========================================================= */

.navbar-wrapper {
    position: relative;

    z-index: 20;

    padding:
        18px 5%;
}

.navbar {
    max-width: 1200px;

    margin: auto;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 25px;

    padding:
        12px 16px;

    border:
        1px solid rgba(255,255,255,.9);

    border-radius: 20px;

    background:
        rgba(255,255,255,.78);

    backdrop-filter:
        blur(20px);

    box-shadow:
        0 15px 45px rgba(15,23,42,.08);
}

.brand {
    display: flex;

    align-items: center;

    gap: 10px;

    text-decoration: none;

    color: #0f172a;

    font-weight: 800;
}

.brand-logo {
    display: flex;

    align-items: center;
    justify-content: center;

    width: 40px;
    height: 40px;

    border-radius: 13px;

    background:
        linear-gradient(
            135deg,
            #059669,
            #10b981
        );

    color: white;

    font-size: 18px;
    font-weight: 900;

    box-shadow:
        0 8px 20px rgba(5,150,105,.25);

    transition:
        transform .3s ease;
}

.brand:hover .brand-logo {
    transform:
        rotate(-5deg)
        scale(1.05);
}

.brand-name {
    font-size: 16px;
}

.brand-name span {
    color: #059669;
}

.nav-menu {
    display: flex;

    align-items: center;

    gap: 34px;
}

.nav-menu button {
    position: relative;

    border: 0;

    background: transparent;

    color: #64748b;

    font-size: 13px;
    font-weight: 700;

    cursor: pointer;

    transition:
        color .25s ease;
}

.nav-menu button::after {
    content: "";

    position: absolute;

    left: 0;
    right: 0;
    bottom: -8px;

    height: 2px;

    border-radius: 99px;

    background: #059669;

    transform:
        scaleX(0);

    transition:
        transform .3s ease;
}

.nav-menu button:hover {
    color: #059669;
}

.nav-menu button:hover::after {
    transform:
        scaleX(1);
}

.nav-actions {
    display: flex;

    align-items: center;

    gap: 10px;
}

.login-button {
    padding:
        11px 14px;

    border-radius: 12px;

    color: #475569;

    font-size: 13px;
    font-weight: 700;

    text-decoration: none;

    transition:
        background .25s ease,
        color .25s ease;
}

.login-button:hover {
    background: #f1f5f9;
    color: #059669;
}

.nav-cta {
    display: flex;

    align-items: center;

    gap: 8px;

    padding:
        11px 18px;

    border-radius: 12px;

    background:
        #059669;

    color: white;

    font-size: 13px;
    font-weight: 800;

    text-decoration: none;

    box-shadow:
        0 10px 25px rgba(5,150,105,.2);

    transition:
        transform .3s ease,
        background .3s ease;
}

.nav-cta:hover {
    transform:
        translateY(-2px);

    background:
        #047857;
}


/* =========================================================
   HERO
========================================================= */

.hero {
    position: relative;

    z-index: 1;

    min-height: 680px;

    display: flex;

    align-items: center;

    padding:
        55px 5% 90px;
}

.hero-container {
    width: 100%;
    max-width: 1200px;

    margin: auto;

    display: grid;

    grid-template-columns:
        1fr 1fr;

    align-items: center;

    gap: 70px;
}

.hero-content {
    position: relative;

    z-index: 3;
}

.hero-badge {
    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding:
        8px 13px;

    border:
        1px solid rgba(16,185,129,.2);

    border-radius: 99px;

    background:
        rgba(255,255,255,.65);

    color:
        #047857;

    font-size: 11px;
    font-weight: 800;

    box-shadow:
        0 5px 20px rgba(5,150,105,.06);

    animation:
        fadeUp .7s ease both;
}

.badge-dot {
    width: 7px;
    height: 7px;

    border-radius: 99px;

    background:
        #10b981;

    box-shadow:
        0 0 0 5px rgba(16,185,129,.1);
}

.hero h1 {
    margin:
        26px 0 0;

    max-width: 650px;

    font-size:
        clamp(48px, 5.2vw, 76px);

    line-height:
        .98;

    letter-spacing:
        -.055em;

    font-weight:
        900;

    color:
        #07111f;

    animation:
        fadeUp .8s .1s ease both;
}

.hero h1 span {
    display: block;

    color:
        #059669;
}

.title-line {
    width: 290px;
    height: 6px;

    margin-top: 9px;

    border-radius: 99px;

    background:
        #059669;

    transform:
        rotate(-1deg);

    animation:
        lineGrow .8s .35s ease both;
}

.hero-description {
    max-width: 610px;

    margin:
        22px 0 0;

    color:
        #557080;

    font-size:
        16px;

    line-height:
        1.8;

    animation:
        fadeUp .8s .2s ease both;
}

.hero-buttons {
    display: flex;

    flex-wrap: wrap;

    gap: 12px;

    margin-top: 28px;

    animation:
        fadeUp .8s .3s ease both;
}

.primary-button,
.secondary-button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 10px;

    padding:
        14px 21px;

    border-radius: 15px;

    font-size: 13px;
    font-weight: 800;

    text-decoration: none;

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        background .3s ease;
}

.primary-button {
    background:
        linear-gradient(
            135deg,
            #059669,
            #10b981
        );

    color: white;

    box-shadow:
        0 12px 28px rgba(5,150,105,.25);
}

.primary-button:hover {
    transform:
        translateY(-3px);

    box-shadow:
        0 17px 35px rgba(5,150,105,.3);
}

.primary-button span {
    transition:
        transform .3s ease;
}

.primary-button:hover span {
    transform:
        translateX(4px);
}

.secondary-button {
    border:
        1px solid rgba(148,163,184,.25);

    background:
        rgba(255,255,255,.75);

    color:
        #475569;

    box-shadow:
        0 5px 15px rgba(15,23,42,.04);
}

.secondary-button:hover {
    transform:
        translateY(-3px);

    border-color:
        rgba(16,185,129,.25);

    color:
        #059669;
}

.hero-points {
    display: flex;

    flex-wrap: wrap;

    gap:
        10px 22px;

    margin-top: 26px;

    color:
        #64748b;

    font-size:
        11px;

    font-weight:
        700;
}

.hero-points span {
    display: flex;

    align-items: center;

    gap: 7px;
}

.hero-points b {
    color:
        #059669;

    font-size:
        14px;
}


/* =========================================================
   HERO VISUAL
========================================================= */

.hero-visual {
    position: relative;

    min-height: 500px;

    display: flex;

    align-items: center;
    justify-content: center;
}

.hero-glow {
    position: absolute;

    width: 440px;
    height: 440px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(16,185,129,.22),
            transparent 65%
        );

    filter:
        blur(10px);
}

.hero-image-wrapper {
    position: relative;

    width: min(100%, 500px);

    height: 510px;

    overflow: visible;

    border:
        9px solid rgba(255,255,255,.9);

    border-radius: 38px;

    background:
        #dbe4e9;

    box-shadow:
        0 35px 80px rgba(15,23,42,.16);

    animation:
        imageFloat 5s ease-in-out infinite;
}

.hero-image {
    width: 100%;
    height: 100%;

    display: block;

    object-fit: cover;

    border-radius: 29px;

    background:
        linear-gradient(
            145deg,
            #dce8ec,
            #aab9c1
        );
}

.image-overlay {
    position: absolute;

    inset: 0;

    border-radius: 29px;

    background:
        linear-gradient(
            to top,
            rgba(2,44,34,.45),
            transparent 45%
        );
}

.floating-progress {
    position: absolute;

    left: -28px;
    top: 65px;

    display: flex;

    align-items: center;

    gap: 12px;

    padding:
        14px 17px;

    border-radius: 18px;

    background:
        rgba(255,255,255,.95);

    box-shadow:
        0 18px 40px rgba(15,23,42,.16);

    animation:
        floatingCard 4s ease-in-out infinite;
}

.floating-icon {
    width: 42px;
    height: 42px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 13px;

    background:
        #d1fae5;

    color:
        #047857;

    font-size:
        18px;

    font-weight:
        900;
}

.floating-progress small,
.floating-total small {
    display: block;

    color:
        #94a3b8;

    font-size:
        9px;

    font-weight:
        900;

    letter-spacing:
        .08em;
}

.floating-progress strong {
    display: block;

    margin-top: 2px;

    color:
        #0f172a;

    font-size:
        13px;
}

.floating-total {
    position: absolute;

    right: -28px;
    bottom: 35px;

    display: flex;

    align-items: center;

    gap: 18px;

    padding:
        16px 19px;

    border-radius: 18px;

    background:
        rgba(255,255,255,.96);

    box-shadow:
        0 18px 40px rgba(15,23,42,.16);

    animation:
        floatingCard 4s 1s ease-in-out infinite;
}

.floating-total strong {
    display: block;

    margin-top: 3px;

    color:
        #059669;

    font-size:
        18px;

    font-weight:
        900;
}

.chart-icon {
    display: flex;

    align-items: center;
    justify-content: center;

    width: 38px;
    height: 38px;

    border-radius: 12px;

    background:
        #ecfdf5;

    color:
        #059669;

    font-size:
        20px;

    font-weight:
        900;
}

.hero-sparkle {
    position: absolute;

    color:
        #facc15;

    font-size:
        25px;

    animation:
        sparkle 2s ease-in-out infinite;
}

.sparkle-1 {
    right: 12%;
    top: 25%;
}

.sparkle-2 {
    left: 12%;
    bottom: 15%;

    animation-delay:
        .8s;
}


/* =========================================================
   FEATURE SECTION
========================================================= */

.features-section {
    position: relative;

    z-index: 2;

    padding:
        95px 5% 105px;

    background:
        radial-gradient(
            circle at 10% 20%,
            rgba(16,185,129,.15),
            transparent 30%
        ),
        radial-gradient(
            circle at 90% 80%,
            rgba(52,211,153,.12),
            transparent 30%
        ),
        linear-gradient(
            145deg,
            #032c23,
            #064538 55%,
            #02382d
        );

    overflow: hidden;
}

.features-section::before {
    content: "";

    position: absolute;

    inset: 0;

    background-image:
        radial-gradient(
            rgba(255,255,255,.08) 1px,
            transparent 1px
        );

    background-size:
        30px 30px;

    opacity:
        .25;

    mask-image:
        linear-gradient(
            to bottom,
            black,
            transparent
        );
}

.section-container {
    position: relative;

    z-index: 2;

    width: 100%;
    max-width: 1200px;

    margin: auto;
}

.section-heading {
    max-width: 700px;

    margin:
        0 auto 50px;

    text-align:
        center;
}

.section-label {
    font-size:
        10px;

    font-weight:
        900;

    letter-spacing:
        .25em;
}

.light-heading .section-label {
    color:
        #6ee7b7;
}

.section-heading h2 {
    margin:
        12px 0 0;

    color:
        white;

    font-size:
        clamp(30px, 4vw, 45px);

    line-height:
        1.1;

    letter-spacing:
        -.04em;

    font-weight:
        900;
}

.section-heading h2 span {
    color:
        #6ee7b7;
}

.section-heading p {
    max-width:
        580px;

    margin:
        17px auto 0;

    color:
        #9fbab3;

    font-size:
        14px;

    line-height:
        1.8;
}

.feature-grid {
    display:
        grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap:
        24px;
}

.feature-card {
    position:
        relative;

    min-height:
        350px;

    padding:
        28px;

    border-radius:
        27px;

    overflow:
        hidden;

    transition:
        transform .4s cubic-bezier(.2,.8,.2,1),
        box-shadow .4s ease;
}

.feature-card::after {
    content: "";

    position: absolute;

    width: 110px;
    height: 110px;

    right: -35px;
    top: -35px;

    border-radius:
        50%;

    background:
        rgba(255,255,255,.2);
}

.feature-card:hover {
    transform:
        translateY(-12px);

    box-shadow:
        0 25px 55px rgba(0,0,0,.25);
}

.feature-green {
    background:
        linear-gradient(
            145deg,
            #ecfdf5,
            #d8f9e9
        );
}

.feature-yellow {
    background:
        linear-gradient(
            145deg,
            #fffdf3,
            #fff6d7
        );
}

.feature-blue {
    background:
        linear-gradient(
            145deg,
            #f0f8ff,
            #dff0ff
        );
}

.feature-number {
    position:
        absolute;

    right:
        25px;
    top:
        25px;

    padding:
        6px 9px;

    border-radius:
        99px;

    background:
        rgba(255,255,255,.65);

    color:
        #64748b;

    font-size:
        10px;

    font-weight:
        900;
}

.feature-icon {
    width:
        65px;
    height:
        65px;

    display:
        flex;

    align-items:
        center;
    justify-content:
        center;

    border-radius:
        19px;

    margin-top:
        25px;

    font-size:
        29px;

    background:
        rgba(255,255,255,.7);

    box-shadow:
        inset 0 1px 0 white;

    transition:
        transform .4s ease;
}

.feature-card:hover .feature-icon {
    transform:
        rotate(-7deg)
        scale(1.1);
}

.feature-card h3 {
    margin:
        24px 0 0;

    font-size:
        21px;

    font-weight:
        900;

    color:
        #0f172a;
}

.feature-card p {
    margin:
        10px 0 0;

    color:
        #64748b;

    font-size:
        13px;

    line-height:
        1.75;
}

.feature-link {
    position:
        absolute;

    bottom:
        27px;

    color:
        #047857;

    font-size:
        12px;

    font-weight:
        900;
}

.feature-yellow .feature-link {
    color:
        #d97706;
}

.feature-blue .feature-link {
    color:
        #2563eb;
}

.feature-link span {
    display:
        inline-block;

    margin-left:
        5px;

    transition:
        transform .3s ease;
}

.feature-card:hover .feature-link span {
    transform:
        translateX(5px);
}


/* =========================================================
   PREVIEW SECTION
========================================================= */

.preview-section {
    position:
        relative;

    z-index:
        2;

    padding:
        100px 5%;

    background:
        linear-gradient(
            135deg,
            #eaf9f1,
            #f5fbf8 45%,
            #e2f7ed
        );
}

.preview-container {
    display:
        grid;

    grid-template-columns:
        .75fr 1.25fr;

    align-items:
        center;

    gap:
        70px;
}

.green-label {
    color:
        #059669;
}

.preview-text h2 {
    margin:
        12px 0 0;

    max-width:
        500px;

    font-size:
        clamp(32px, 4vw, 46px);

    line-height:
        1.08;

    letter-spacing:
        -.04em;

    font-weight:
        900;
}

.preview-text h2 span {
    color:
        #059669;
}

.preview-text > p {
    max-width:
        510px;

    margin:
        20px 0 0;

    color:
        #607487;

    font-size:
        14px;

    line-height:
        1.8;
}

.check-list {
    display:
        flex;

    flex-direction:
        column;

    gap:
        14px;

    margin-top:
        28px;
}

.check-list div {
    display:
        flex;

    align-items:
        center;

    gap:
        11px;

    color:
        #334155;

    font-size:
        13px;

    font-weight:
        700;
}

.check-list span {
    width:
        28px;
    height:
        28px;

    display:
        flex;

    align-items:
        center;
    justify-content:
        center;

    border-radius:
        50%;

    background:
        #d1fae5;

    color:
        #047857;
}


/* =========================================================
   DASHBOARD MOCKUP
========================================================= */

.dashboard-mockup {
    display:
        grid;

    grid-template-columns:
        155px 1fr;

    min-height:
        455px;

    border:
        7px solid white;

    border-radius:
        28px;

    background:
        white;

    overflow:
        hidden;

    box-shadow:
        0 30px 70px rgba(15,23,42,.13);

    transition:
        transform .5s ease,
        box-shadow .5s ease;
}

.dashboard-mockup:hover {
    transform:
        translateY(-7px);

    box-shadow:
        0 40px 85px rgba(15,23,42,.17);
}

.dashboard-sidebar {
    position:
        relative;

    padding:
        22px 13px;

    background:
        linear-gradient(
            160deg,
            #064b3d,
            #032d25
        );

    color:
        white;
}

.side-logo {
    width:
        32px;
    height:
        32px;

    display:
        flex;

    align-items:
        center;
    justify-content:
        center;

    border-radius:
        10px;

    background:
        #10b981;

    font-weight:
        900;
}

.side-title {
    margin:
        10px 0 20px;

    font-size:
        9px;

    color:
        #9bd5c4;

    font-weight:
        700;
}

.side-menu {
    display:
        flex;

    align-items:
        center;

    gap:
        8px;

    padding:
        9px;

    margin-bottom:
        5px;

    border-radius:
        9px;

    color:
        #9ebbb5;

    font-size:
        9px;

    font-weight:
        700;
}

.side-menu span {
    font-size:
        12px;
}

.side-menu.active {
    background:
        rgba(16,185,129,.28);

    color:
        white;
}

.side-plant {
    position:
        absolute;

    bottom:
        20px;

    left:
        0;
    right:
        0;

    text-align:
        center;

    font-size:
        48px;

    opacity:
        .85;
}

.dashboard-content {
    padding:
        25px;

    background:
        #ffffff;
}

.dashboard-header {
    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    padding-bottom:
        18px;

    border-bottom:
        1px solid #f1f5f9;
}

.dashboard-header small {
    display:
        block;

    color:
        #94a3b8;

    font-size:
        9px;

    font-weight:
        800;
}

.dashboard-header h3 {
    margin:
        4px 0 0;

    font-size:
        20px;

    font-weight:
        900;
}

.target-count {
    padding:
        8px 11px;

    border-radius:
        99px;

    background:
        #ecfdf5;

    color:
        #047857;

    font-size:
        9px;

    font-weight:
        900;
}

.dashboard-stats {
    display:
        grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap:
        10px;

    margin-top:
        18px;
}

.stat-card {
    padding:
        15px;

    border-radius:
        16px;
}

.stat-card small {
    display:
        block;

    font-size:
        8px;

    font-weight:
        900;

    color:
        #94a3b8;
}

.stat-card strong {
    display:
        block;

    margin-top:
        7px;

    font-size:
        15px;

    font-weight:
        900;
}

.stat-green {
    background:
        #ecfdf5;

    color:
        #047857;
}

.stat-blue {
    background:
        #eff6ff;

    color:
        #1d4ed8;
}

.stat-purple {
    background:
        #f5f3ff;

    color:
        #6d28d9;
}

.target-card {
    margin-top:
        14px;

    padding:
        17px;

    border:
        1px solid #edf2f7;

    border-radius:
        17px;

    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.target-card:hover {
    transform:
        translateY(-3px);

    box-shadow:
        0 12px 30px rgba(15,23,42,.06);
}

.target-top {
    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;
}

.target-top strong {
    display:
        block;

    font-size:
        12px;
}

.target-top small {
    display:
        block;

    margin-top:
        4px;

    color:
        #94a3b8;

    font-size:
        8px;
}

.green-text {
    color:
        #059669;

    font-size:
        14px;
}

.orange-text {
    color:
        #f59e0b;

    font-size:
        14px;
}

.progress-track {
    height:
        8px;

    margin-top:
        14px;

    overflow:
        hidden;

    border-radius:
        99px;

    background:
        #eef2f5;
}

.progress-value {
    height:
        100%;

    border-radius:
        99px;

    transition:
        width 1.2s ease;
}

.progress-75 {
    width:
        75%;

    background:
        linear-gradient(
            90deg,
            #059669,
            #34d399
        );
}

.progress-40 {
    width:
        40%;

    background:
        linear-gradient(
            90deg,
            #f59e0b,
            #fbbf24
        );
}

.target-bottom {
    display:
        flex;

    justify-content:
        space-between;

    margin-top:
        7px;

    font-size:
        9px;
}

.target-bottom span {
    font-weight:
        800;

    color:
        #475569;
}

.target-bottom small {
    color:
        #94a3b8;
}


/* =========================================================
   HOW IT WORKS
========================================================= */

.how-section {
    position:
        relative;

    padding:
        100px 5%;

    overflow:
        hidden;

    background:
        radial-gradient(
            circle at 90% 20%,
            rgba(16,185,129,.13),
            transparent 30%
        ),
        linear-gradient(
            145deg,
            #021f18,
            #04382d
        );

    color:
        white;
}

.how-layout {
    display:
        grid;

    grid-template-columns:
        .7fr 1.3fr;

    align-items:
        center;

    gap:
        65px;
}

.dark-label {
    color:
        #34d399;
}

.how-intro h2 {
    max-width:
        430px;

    margin:
        13px 0 0;

    font-size:
        clamp(32px, 4vw, 47px);

    line-height:
        1.05;

    letter-spacing:
        -.045em;

    font-weight:
        900;
}

.how-intro h2 span {
    color:
        #34d399;
}

.how-intro p {
    max-width:
        400px;

    margin-top:
        18px;

    color:
        #91aaa4;

    font-size:
        14px;

    line-height:
        1.8;
}

.steps-grid {
    display:
        grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap:
        14px;
}

.step-card {
    position:
        relative;

    min-height:
        300px;

    padding:
        22px;

    border:
        1px solid rgba(110,231,183,.16);

    border-radius:
        22px;

    background:
        rgba(255,255,255,.035);

    transition:
        transform .4s ease,
        background .4s ease,
        border-color .4s ease;
}

.step-card:hover {
    transform:
        translateY(-10px);

    background:
        rgba(16,185,129,.08);

    border-color:
        rgba(52,211,153,.35);
}

.step-number {
    display:
        inline-flex;

    padding:
        6px 9px;

    border-radius:
        99px;

    background:
        rgba(16,185,129,.16);

    color:
        #6ee7b7;

    font-size:
        10px;

    font-weight:
        900;
}

.step-icon {
    width:
        53px;
    height:
        53px;

    display:
        flex;

    align-items:
        center;
    justify-content:
        center;

    margin-top:
        22px;

    border:
        1px solid rgba(52,211,153,.25);

    border-radius:
        16px;

    background:
        rgba(16,185,129,.08);

    font-size:
        23px;

    transition:
        transform .4s ease;
}

.step-card:hover .step-icon {
    transform:
        rotate(-6deg)
        scale(1.1);
}

.step-card h3 {
    margin:
        18px 0 0;

    font-size:
        17px;

    font-weight:
        900;
}

.step-card p {
    margin:
        8px 0 0;

    color:
        #8ca59f;

    font-size:
        11px;

    line-height:
        1.7;
}

.step-arrow {
    position:
        absolute;

    right:
        20px;

    bottom:
        18px;

    color:
        #34d399;

    font-size:
        18px;

    font-weight:
        900;
}


/* =========================================================
   CTA
========================================================= */

.cta-section {
    padding:
        85px 5%;

    background:
        linear-gradient(
            135deg,
            #e5f8ee,
            #f3faf6
        );
}

.cta-box {
    position:
        relative;

    max-width:
        1050px;

    margin:
        auto;

    overflow:
        hidden;

    padding:
        70px 25px;

    border-radius:
        35px;

    text-align:
        center;

    background:
        linear-gradient(
            135deg,
            #047857,
            #059669 50%,
            #0d9488
        );

    box-shadow:
        0 30px 70px rgba(5,150,105,.25);
}

.cta-box::before {
    content: "";

    position:
        absolute;

    width:
        300px;
    height:
        300px;

    left:
        -100px;
    top:
        -140px;

    border-radius:
        50%;

    background:
        rgba(255,255,255,.07);
}

.cta-box::after {
    content: "";

    position:
        absolute;

    width:
        350px;
    height:
        350px;

    right:
        -140px;
    bottom:
        -180px;

    border-radius:
        50%;

    background:
        rgba(255,255,255,.07);
}

.cta-content {
    position:
        relative;

    z-index:
        2;
}

.cta-label {
    color:
        #a7f3d0;
}

.cta-content h2 {
    margin:
        12px 0 0;

    color:
        white;

    font-size:
        clamp(32px, 5vw, 50px);

    line-height:
        1.05;

    letter-spacing:
        -.04em;

    font-weight:
        900;
}

.cta-content h2 span {
    color:
        #d1fae5;
}

.cta-content p {
    margin:
        15px 0 0;

    color:
        #d1fae5;

    font-size:
        14px;
}

.cta-button {
    display:
        inline-flex;

    align-items:
        center;

    gap:
        10px;

    margin-top:
        27px;

    padding:
        14px 23px;

    border-radius:
        14px;

    background:
        white;

    color:
        #047857;

    font-size:
        13px;

    font-weight:
        900;

    text-decoration:
        none;

    box-shadow:
        0 12px 30px rgba(0,0,0,.12);

    transition:
        transform .3s ease,
        background .3s ease;
}

.cta-button:hover {
    transform:
        translateY(-3px);

    background:
        #ecfdf5;
}


/* =========================================================
   FOOTER
========================================================= */

.footer {
    padding:
        24px 5%;

    background:
        #021f18;

    color:
        #8fa9a2;
}

.footer-container {
    max-width:
        1200px;

    margin:
        auto;

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    gap:
        20px;

    font-size:
        11px;
}

.footer-brand {
    display:
        flex;

    align-items:
        center;

    gap:
        9px;

    color:
        white;

    font-weight:
        800;
}

.footer-brand > span:last-child > span {
    color:
        #34d399;
}

.brand-logo.small {
    width:
        30px;
    height:
        30px;

    border-radius:
        9px;

    font-size:
        13px;
}

.copyright {
    color:
        #647d76;
}


/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes fadeUp {

    from {
        opacity:
            0;

        transform:
            translateY(18px);
    }

    to {
        opacity:
            1;

        transform:
            translateY(0);
    }

}

@keyframes lineGrow {

    from {
        width:
            0;
    }

    to {
        width:
            290px;
    }

}

@keyframes imageFloat {

    0%,
    100% {
        transform:
            translateY(0);
    }

    50% {
        transform:
            translateY(-7px);
    }

}

@keyframes floatingCard {

    0%,
    100% {
        transform:
            translateY(0);
    }

    50% {
        transform:
            translateY(-9px);
    }

}

@keyframes sparkle {

    0%,
    100% {
        transform:
            scale(1)
            rotate(0deg);

        opacity:
            .5;
    }

    50% {
        transform:
            scale(1.3)
            rotate(15deg);

        opacity:
            1;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 900px) {

    .nav-menu {
        display:
            none;
    }

    .hero-container {
        grid-template-columns:
            1fr;

        gap:
            45px;
    }

    .hero-content {
        text-align:
            center;
    }

    .hero-badge,
    .hero-buttons,
    .hero-points {
        justify-content:
            center;
    }

    .hero h1 {
        margin-left:
            auto;
        margin-right:
            auto;
    }

    .title-line {
        margin-left:
            auto;
        margin-right:
            auto;
    }

    .hero-description {
        margin-left:
            auto;
        margin-right:
            auto;
    }

    .feature-grid {
        grid-template-columns:
            1fr;
    }

    .preview-container {
        grid-template-columns:
            1fr;
    }

    .preview-text {
        text-align:
            center;
    }

    .preview-text h2,
    .preview-text > p {
        margin-left:
            auto;
        margin-right:
            auto;
    }

    .check-list {
        align-items:
            center;
    }

    .how-layout {
        grid-template-columns:
            1fr;
    }

}

@media (max-width: 650px) {

    .navbar-wrapper {
        padding:
            12px;
    }

    .navbar {
        padding:
            10px 11px;
    }

    .brand-name {
        font-size:
            14px;
    }

    .login-button {
        display:
            none;
    }

    .nav-cta {
        padding:
            10px 13px;

        font-size:
            11px;
    }

    .hero {
        padding:
            35px 18px 70px;
    }

    .hero h1 {
        font-size:
            48px;
    }

    .hero-description {
        font-size:
            14px;
    }

    .hero-buttons {
        flex-direction:
            column;
    }

    .primary-button,
    .secondary-button {
        width:
            100%;
    }

    .hero-visual {
        min-height:
            400px;
    }

    .hero-image-wrapper {
        height:
            400px;

        border-radius:
            28px;
    }

    .floating-progress {
        left:
            -5px;

        top:
            35px;
    }

    .floating-total {
        right:
            -5px;

        bottom:
            25px;
    }

    .features-section,
    .preview-section,
    .how-section {
        padding:
            75px 18px;
    }

    .feature-card {
        min-height:
            320px;
    }

    .dashboard-mockup {
        grid-template-columns:
            1fr;
    }

    .dashboard-sidebar {
        display:
            none;
    }

    .dashboard-content {
        padding:
            18px;
    }

    .dashboard-stats {
        grid-template-columns:
            1fr;
    }

    .steps-grid {
        grid-template-columns:
            1fr;
    }

    .step-card {
        min-height:
            240px;
    }

    .cta-section {
        padding:
            65px 18px;
    }

    .cta-box {
        padding:
            55px 20px;
    }

    .footer-container {
        flex-direction:
            column;

        text-align:
            center;
    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    :global(html) {
        scroll-behavior:
            auto;
    }

    *,
    *::before,
    *::after {
        animation:
            none !important;

        transition:
            none !important;
    }

}

</style>