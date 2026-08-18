<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Selamat Datang" />

    <div class="relative min-h-screen overflow-hidden bg-white">
        <!-- Decorative blobs -->
        <div class="pointer-events-none absolute -top-32 -left-32 h-96 w-96 rounded-full bg-emerald-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute top-40 -right-32 h-96 w-96 rounded-full bg-teal-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-amber-100/40 blur-3xl"></div>
        <!-- Dot pattern texture -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.35] [background-image:radial-gradient(circle,#10b98122_1px,transparent_1px)] [background-size:22px_22px]"></div>

        <div class="relative">
            <header class="mx-auto flex max-w-6xl items-center justify-between px-6 py-8">
                <span class="text-xl font-extrabold tracking-tight text-emerald-700">
                    Rencana<span class="text-gray-800">Tabungan</span>
                </span>

                <nav class="flex items-center gap-3">
                    <template v-if="$page.props.auth.user">
                        <Link :href="route('home')" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-200 transition hover:-translate-y-0.5 hover:bg-emerald-700">
                            Ke Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="rounded-xl border-2 border-emerald-600 px-5 py-2 text-sm font-semibold text-emerald-700 transition hover:-translate-y-0.5 hover:bg-emerald-50">
                            Masuk
                        </Link>
                        <Link :href="route('register')" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-200 transition hover:-translate-y-0.5 hover:bg-emerald-700">
                            Daftar Gratis
                        </Link>
                    </template>
                </nav>
            </header>

            <main class="mx-auto max-w-6xl px-6 pb-24 pt-6 sm:pt-12">
                <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-2">
                    <!-- Kiri: teks -->
                    <div class="text-center lg:text-left">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-4 py-1.5 text-xs font-semibold text-emerald-700">
                            ✨ Rencanakan, catat, wujudkan
                        </span>

                        <h1 class="mt-5 text-4xl font-extrabold leading-tight text-gray-900 sm:text-5xl">
                            Wujudkan Tujuan Tabunganmu,
                            <span class="bg-gradient-to-r from-emerald-600 to-teal-500 bg-clip-text text-transparent">Satu Rencana Sekaligus</span>
                        </h1>
                        <p class="mx-auto mt-5 max-w-lg text-base text-gray-500 sm:text-lg lg:mx-0">
                            Buat tujuan tabungan, catat progres nabungmu, dan pantau semuanya dalam satu tempat yang rapi dan mudah dipakai.
                        </p>

                        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row lg:justify-start">
                            <template v-if="!$page.props.auth.user">
                                <Link :href="route('register')" class="w-full rounded-xl bg-emerald-600 px-8 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5 hover:bg-emerald-700 sm:w-auto">
                                    Mulai Sekarang — Gratis
                                </Link>
                                <Link :href="route('login')" class="w-full rounded-xl bg-white px-8 py-3.5 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:bg-gray-50 sm:w-auto">
                                    Sudah Punya Akun
                                </Link>
                            </template>
                            <Link v-else :href="route('home')" class="w-full rounded-xl bg-emerald-600 px-8 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5 hover:bg-emerald-700 sm:w-auto">
                                Ke Dashboard Saya
                            </Link>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-medium text-gray-400 lg:justify-start">
                            <span class="flex items-center gap-1.5">✅ Gratis dipakai</span>
                            <span class="flex items-center gap-1.5">🔒 Data aman per akun</span>
                            <span class="flex items-center gap-1.5">📱 Bisa dari HP</span>
                        </div>
                    </div>

                    <!-- Kanan: mockup preview -->
                    <div class="relative mx-auto w-full max-w-md">
                        <div class="absolute -inset-4 rounded-3xl bg-gradient-to-br from-emerald-200 to-teal-200 opacity-60 blur-2xl"></div>
                        <div class="relative rounded-2xl bg-white p-5 shadow-2xl shadow-emerald-200/60 ring-1 ring-gray-100">
                            <div class="mb-4 flex items-center justify-between">
                                <p class="text-sm font-bold text-gray-800">Tabungan Saya</p>
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">+ Tujuan Baru</span>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center gap-3 rounded-xl bg-emerald-50 p-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-200 text-lg">🏖️</div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-gray-800">Liburan ke Bali</p>
                                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white">
                                            <div class="h-full w-3/4 rounded-full bg-emerald-500"></div>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-[10px] font-bold text-emerald-600">75%</span>
                                </div>

                                <div class="flex items-center gap-3 rounded-xl bg-amber-50 p-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-200 text-lg">📱</div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-gray-800">Beli HP Baru</p>
                                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white">
                                            <div class="h-full w-2/5 rounded-full bg-amber-500"></div>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-[10px] font-bold text-amber-600">40%</span>
                                </div>

                                <div class="flex items-center gap-3 rounded-xl bg-sky-50 p-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sky-200 text-lg">🎓</div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-gray-800">Dana Kuliah</p>
                                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white">
                                            <div class="h-full w-1/5 rounded-full bg-sky-500"></div>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-[10px] font-bold text-sky-600">20%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-28 text-center">
                    <span class="text-xs font-semibold uppercase tracking-widest text-emerald-600">Kenapa RencanaTabungan</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-gray-900 sm:text-3xl">Fitur yang bikin nabung lebih terarah</h2>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-6 text-left sm:grid-cols-3">
                    <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-md shadow-gray-100 ring-1 ring-gray-100 transition hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-rose-100">
                        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-rose-400 to-rose-300"></div>
                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-100 text-2xl ring-4 ring-rose-50 transition group-hover:scale-110">🎯</div>
                        <h3 class="font-bold text-gray-800">Bikin Tujuan</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-gray-500">Tentukan target nominal dan tanggal untuk tiap rencana tabunganmu, lengkap dengan foto.</p>
                    </div>
                    <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-md shadow-gray-100 ring-1 ring-gray-100 transition hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-amber-100">
                        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-amber-400 to-amber-300"></div>
                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-2xl ring-4 ring-amber-50 transition group-hover:scale-110">💰</div>
                        <h3 class="font-bold text-gray-800">Catat Nabung</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-gray-500">Setiap kali menabung, catat nominal dan tanggalnya, langsung terhubung ke tujuan tabunganmu.</p>
                    </div>
                    <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-md shadow-gray-100 ring-1 ring-gray-100 transition hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-sky-100">
                        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-sky-400 to-sky-300"></div>
                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-100 text-2xl ring-4 ring-sky-50 transition group-hover:scale-110">📈</div>
                        <h3 class="font-bold text-gray-800">Pantau Progres</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-gray-500">Lihat progres tiap tujuan dalam tampilan kartu yang rapi, dengan progress bar dan status jelas.</p>
                    </div>
                </div>

                <!-- Cara Kerja -->
                <div class="mt-28 text-center">
                    <span class="text-xs font-semibold uppercase tracking-widest text-emerald-600">Gampang banget</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-gray-900 sm:text-3xl">Cara Kerjanya</h2>
                </div>

                <div class="relative mt-12 grid grid-cols-1 gap-10 sm:grid-cols-3">
                    <div class="pointer-events-none absolute top-6 left-0 right-0 hidden h-0.5 bg-gradient-to-r from-emerald-200 via-emerald-300 to-emerald-200 sm:block"></div>

                    <div class="relative text-center">
                        <div class="relative z-10 mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-lg font-bold text-white shadow-lg shadow-emerald-200">1</div>
                        <h3 class="mt-4 font-bold text-gray-800">Daftar Akun</h3>
                        <p class="mt-1.5 text-sm text-gray-500">Buat akun pakai nama, email, dan password. Cuma butuh 1 menit.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="relative z-10 mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-lg font-bold text-white shadow-lg shadow-emerald-200">2</div>
                        <h3 class="mt-4 font-bold text-gray-800">Buat Tujuan</h3>
                        <p class="mt-1.5 text-sm text-gray-500">Tentukan mau nabung buat apa, targetnya berapa, dan sampai kapan.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="relative z-10 mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-lg font-bold text-white shadow-lg shadow-emerald-200">3</div>
                        <h3 class="mt-4 font-bold text-gray-800">Mulai Menabung</h3>
                        <p class="mt-1.5 text-sm text-gray-500">Catat tiap kali kamu nabung, dan pantau progresnya kapan aja.</p>
                    </div>
                </div>

                <div v-if="!$page.props.auth.user" class="relative mt-16 overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 to-teal-500 px-8 py-10 text-center shadow-xl shadow-emerald-200">
                    <div class="pointer-events-none absolute -top-10 -right-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-10 -left-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
                    <h2 class="relative text-xl font-bold text-white sm:text-2xl">Siap mulai nabung dengan lebih terarah?</h2>
                    <p class="relative mt-2 text-sm text-emerald-50">Gratis, cuma butuh 1 menit buat daftar.</p>
                    <Link :href="route('register')" class="relative mt-5 inline-block rounded-xl bg-white px-8 py-3 text-sm font-semibold text-emerald-700 shadow-md transition hover:-translate-y-0.5 hover:bg-emerald-50">
                        Daftar Sekarang
                    </Link>
                </div>
            </main>

            <footer class="border-t border-gray-100 py-8 text-center text-xs text-gray-400">
                © 2026 RencanaTabungan. Dibuat untuk keperluan tes PKL.
            </footer>
        </div>
    </div>
</template>