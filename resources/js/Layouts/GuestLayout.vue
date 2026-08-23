<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="auth-shell">
        <div class="ambient ambient-one"></div>
        <div class="ambient ambient-two"></div>
        <div class="dot-grid"></div>

        <div class="auth-frame">
            <section class="brand-panel">
                <Link href="/" class="brand">
                    <img src="/images/logo.png" alt="RencanaTabungan" class="h-10 w-10 object-contain" />
                    <span class="brand-text">Rencana<span>Tabungan</span></span>
                </Link>

                <div class="brand-copy">
                    <div class="eyebrow">PLAN IT · SAVE IT · ACHIEVE IT</div>
                    <h2>Rencana kecil,<br><span>tujuan besar.</span></h2>
                    <p>
                        Atur target, pantau progres, dan bangun kebiasaan
                        menabung dengan cara yang lebih terarah.
                    </p>
                </div>

                <div class="mini-dashboard">
                    <div class="mini-top">
                        <div>
                            <small>PROGRESS TARGET</small>
                            <strong>Liburan Impian</strong>
                        </div>
                        <b>75%</b>
                    </div>
                    <div class="mini-track"><div class="mini-value"></div></div>
                    <div class="mini-bottom">
                        <span>Rp 7.500.000</span>
                        <small>Rp 10.000.000</small>
                    </div>
                </div>

                <div class="quote">
                    <span>✦</span>
                    Sedikit demi sedikit, target jadi lebih dekat.
                </div>
            </section>

            <section class="form-panel">
                <div class="mobile-brand">
                    <Link href="/" class="brand">
                        <span class="brand-mark">R</span>
                        <span class="brand-text">Rencana<span>Tabungan</span></span>
                    </Link>
                </div>

                <div class="form-wrap">
                    <slot />
                </div>
            </section>
        </div>

        <p class="copyright">© 2026 RencanaTabungan · Kelola rencana, wujudkan tujuan.</p>
    </div>
</template>

<style scoped>
* { box-sizing: border-box; }

.auth-shell {
    min-height: 100vh;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 34px 20px;
    background:
        radial-gradient(circle at 10% 15%, rgba(110,231,183,.30), transparent 28%),
        radial-gradient(circle at 92% 82%, rgba(16,185,129,.16), transparent 30%),
        linear-gradient(135deg, #ecfdf5 0%, #f8fcfa 48%, #dcf7eb 100%);
    color: #0f172a;
}

.ambient {
    position: absolute;
    border-radius: 999px;
    filter: blur(70px);
    pointer-events: none;
}
.ambient-one { width: 340px; height: 340px; left: -180px; top: 35%; background: rgba(16,185,129,.18); }
.ambient-two { width: 420px; height: 420px; right: -220px; top: -180px; background: rgba(52,211,153,.17); }

.dot-grid {
    position: absolute;
    right: 5%;
    bottom: 7%;
    width: 100px;
    height: 100px;
    opacity: .25;
    background-image: radial-gradient(#059669 1.4px, transparent 1.4px);
    background-size: 11px 11px;
}

.auth-frame {
    position: relative;
    z-index: 2;
    width: min(1080px, 100%);
    min-height: 650px;
    display: grid;
    grid-template-columns: 46% 54%;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 32px;
    background: rgba(255,255,255,.72);
    backdrop-filter: blur(22px);
    box-shadow: 0 35px 90px rgba(15,23,42,.14);
}

.brand-panel {
    position: relative;
    overflow: hidden;
    padding: 38px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    color: white;
    background:
        radial-gradient(circle at 85% 15%, rgba(110,231,183,.22), transparent 30%),
        linear-gradient(155deg, #064b3d 0%, #032f26 58%, #021f18 100%);
}

.brand-panel::after {
    content: "";
    position: absolute;
    width: 290px;
    height: 290px;
    right: -150px;
    bottom: -145px;
    border: 1px solid rgba(110,231,183,.2);
    border-radius: 50%;
    box-shadow: 0 0 0 35px rgba(110,231,183,.035), 0 0 0 70px rgba(110,231,183,.025);
}

.brand {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    width: fit-content;
    text-decoration: none;
    color: white;
    font-weight: 900;
}

.brand-mark {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(135deg, #10b981, #34d399);
    box-shadow: 0 10px 25px rgba(16,185,129,.22);
    font-size: 18px;
}

.brand-text {
    font-size: 16px;
    letter-spacing: -.02em;
}
.brand-text span { color: #6ee7b7; }

.brand-copy {
    position: relative;
    z-index: 2;
    margin-top: 25px;
}
.eyebrow {
    color: #6ee7b7;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .22em;
}
.brand-copy h2 {
    margin: 15px 0 0;
    font-size: clamp(38px, 4vw, 54px);
    line-height: 1.02;
    letter-spacing: -.055em;
    font-weight: 900;
}
.brand-copy h2 span { color: #6ee7b7; }
.brand-copy p {
    max-width: 400px;
    margin: 20px 0 0;
    color: #9bc1b6;
    font-size: 13px;
    line-height: 1.8;
}

.mini-dashboard {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 390px;
    margin-top: 25px;
    padding: 19px;
    border: 1px solid rgba(255,255,255,.11);
    border-radius: 20px;
    background: rgba(255,255,255,.055);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.06);
}
.mini-top, .mini-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}
.mini-top small {
    display: block;
    color: #789b91;
    font-size: 8px;
    font-weight: 900;
    letter-spacing: .12em;
}
.mini-top strong {
    display: block;
    margin-top: 4px;
    font-size: 12px;
}
.mini-top b { color: #6ee7b7; font-size: 15px; }
.mini-track {
    height: 8px;
    margin-top: 15px;
    overflow: hidden;
    border-radius: 99px;
    background: rgba(255,255,255,.1);
}
.mini-value {
    width: 75%;
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, #10b981, #6ee7b7);
}
.mini-bottom {
    margin-top: 8px;
    font-size: 9px;
}
.mini-bottom span { color: #d1fae5; font-weight: 800; }
.mini-bottom small { color: #76958d; }

.quote {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 9px;
    color: #89aca2;
    font-size: 10px;
    font-weight: 700;
}
.quote span { color: #facc15; }

.form-panel {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 45px 55px;
    background: rgba(255,255,255,.82);
}

.form-wrap { width: min(390px, 100%); }
.mobile-brand { display: none; }

:deep(.auth-title) {
    margin: 0;
    color: #0f172a;
    font-size: 30px;
    line-height: 1.1;
    letter-spacing: -.04em;
    font-weight: 900;
}
:deep(.auth-subtitle) {
    margin: 10px 0 27px;
    color: #718096;
    font-size: 13px;
    line-height: 1.7;
}
:deep(.field) { margin-bottom: 17px; }
:deep(.field label) {
    display: block;
    margin-bottom: 7px;
    color: #334155;
    font-size: 11px;
    font-weight: 800;
}
:deep(.input-wrap) { position: relative; }
:deep(.auth-input) {
    width: 100%;
    height: 48px;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    outline: none;
    background: #f8fafc;
    padding: 0 14px;
    color: #0f172a;
    font-size: 13px;
    transition: .25s ease;
}
:deep(.auth-input:focus) {
    border-color: #34d399;
    background: white;
    box-shadow: 0 0 0 4px rgba(16,185,129,.09);
}
:deep(.auth-input::placeholder) { color: #a0aec0; }
:deep(.auth-error) {
    margin-top: 6px;
    color: #dc2626;
    font-size: 10px;
    font-weight: 600;
}
:deep(.auth-button) {
    width: 100%;
    height: 49px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 13px;
    background: linear-gradient(135deg, #059669, #10b981);
    color: white;
    font-size: 12px;
    font-weight: 900;
    cursor: pointer;
    box-shadow: 0 12px 26px rgba(5,150,105,.2);
    transition: .3s ease;
}
:deep(.auth-button:hover) { transform: translateY(-2px); box-shadow: 0 16px 32px rgba(5,150,105,.26); }
:deep(.auth-button:disabled) { opacity: .55; cursor: not-allowed; transform: none; }
:deep(.auth-footer) {
    margin-top: 22px;
    text-align: center;
    color: #7b8794;
    font-size: 11px;
}
:deep(.auth-footer a) {
    color: #059669;
    font-weight: 900;
    text-decoration: none;
}
:deep(.auth-footer a:hover) { text-decoration: underline; }
:deep(.status-message) {
    margin-bottom: 15px;
    padding: 10px 12px;
    border: 1px solid #bbf7d0;
    border-radius: 11px;
    background: #f0fdf4;
    color: #15803d;
    font-size: 11px;
    font-weight: 700;
}
:deep(.remember-row) {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 4px 0 20px;
}
:deep(.remember-label) {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
}
:deep(.remember-label input) { accent-color: #059669; }
:deep(.forgot-link) {
    color: #059669;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
}
:deep(.forgot-link:hover) { text-decoration: underline; }

.copyright {
    position: absolute;
    z-index: 3;
    bottom: 10px;
    color: #779188;
    font-size: 9px;
}

@media (max-width: 800px) {
    .auth-shell { padding: 18px 14px 42px; }
    .auth-frame {
        grid-template-columns: 1fr;
        min-height: auto;
        max-width: 520px;
    }
    .brand-panel { display: none; }
    .form-panel { padding: 34px 28px; }
    .mobile-brand {
        display: block;
        margin-bottom: 30px;
    }
    .mobile-brand .brand { color: #0f172a; }
    .mobile-brand .brand-text span { color: #059669; }
    .mobile-brand .brand-mark { color: white; }
}
</style>
