<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);

const navItems = [
    { label: 'Dashboard', route: 'home', match: 'home', icon: 'home' },
    { label: 'Target Saya', route: 'tabungan.index', match: 'tabungan.*', icon: 'target' },
    { label: 'Menabung', route: 'menabung.create', match: 'menabung.*', icon: 'money' },
    { label: 'Profil', route: 'profile.edit', match: 'profile.edit', icon: 'user' },
];

const closeMobileMenu = () => {
    showingNavigationDropdown.value = false;
};
</script>

<template>
    <div class="min-h-screen bg-[#eef8f4] text-slate-900">

        <!-- Background -->
        <div class="pointer-events-none fixed inset-0 -z-0 overflow-hidden">
            <div class="absolute -left-32 -top-32 h-80 w-80 rounded-full bg-emerald-200/30 blur-3xl"></div>
            <div class="absolute right-0 top-1/3 h-96 w-96 rounded-full bg-teal-200/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-lime-100/30 blur-3xl"></div>
        </div>

        <!-- ========================================================= -->
        <!-- MOBILE TOP BAR -->
        <!-- ========================================================= -->

        <header
            class="sticky top-0 z-50 border-b border-white/70 bg-[#eef8f4]/90 px-4 py-3 backdrop-blur-xl lg:hidden"
        >
            <div
                class="flex items-center justify-between rounded-2xl bg-white/90 px-3 py-2 shadow-[0_10px_35px_rgba(15,118,110,0.08)] ring-1 ring-slate-200/70"
            >

                <!-- Logo -->
                <Link
                    :href="route('home')"
                    @click="closeMobileMenu"
                    class="flex items-center gap-3"
                >
                    <img
                        src="/images/logo.png"
                        alt="RencanaTabungan"
                        class="h-10 w-10 rounded-xl object-cover"
                    />

                    <span class="text-sm font-extrabold tracking-tight text-slate-900">
                        Rencana<span class="text-emerald-600">Tabungan</span>
                    </span>
                </Link>

                <!-- Hamburger -->
                <button
                    type="button"
                    @click="showingNavigationDropdown = !showingNavigationDropdown"
                    class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700"
                    aria-label="Buka menu"
                >
                    <svg
                        v-if="!showingNavigationDropdown"
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            d="M4 7h16M4 12h16M4 17h16"
                        />
                    </svg>

                    <svg
                        v-else
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            d="M6 6l12 12M18 6L6 18"
                        />
                    </svg>
                </button>
            </div>
        </header>

        <!-- ========================================================= -->
        <!-- MOBILE NAVIGATION -->
        <!-- ========================================================= -->

        <transition name="fade">
            <div
                v-if="showingNavigationDropdown"
                class="fixed inset-0 z-40 lg:hidden"
            >

                <!-- Overlay -->
                <button
                    class="absolute inset-0 bg-slate-950/20 backdrop-blur-[2px]"
                    @click="closeMobileMenu"
                    aria-label="Tutup menu"
                ></button>

                <!-- Sidebar -->
                <aside
                    class="relative flex h-full w-[82%] max-w-sm flex-col bg-[#064e43] p-5 text-white shadow-2xl"
                >

                    <!-- Mobile Logo -->
                    <div class="mb-8 flex items-center gap-3 px-2 pt-2">

                        <img
                            src="/images/logo.png"
                            alt="RencanaTabungan"
                            class="h-11 w-11 rounded-2xl object-cover"
                        />

                        <div>
                            <p class="font-extrabold">
                                Rencana<span class="text-emerald-300">Tabungan</span>
                            </p>

                            <p class="text-xs text-emerald-100/70">
                                Kelola tujuanmu dengan rapi
                            </p>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <nav class="space-y-2">
                        <Link
                            v-for="item in navItems"
                            :key="item.label"
                            :href="route(item.route)"
                            @click="closeMobileMenu"
                            :class="[
                                'group flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold transition',
                                route().current(item.match)
                                    ? 'bg-emerald-400/20 text-white ring-1 ring-emerald-300/10'
                                    : 'text-emerald-50/65 hover:bg-white/10 hover:text-white'
                            ]"
                        >

                            <!-- Icon -->
                            <span
                                class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 text-emerald-100/70 group-hover:bg-white/10"
                            >

                                <!-- Home -->
                                <svg
                                    v-if="item.icon === 'home'"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 10.5L12 3l9 7.5M5.5 9.5V21h13V9.5M9.5 21v-6h5v6"
                                    />
                                </svg>

                                <!-- Target -->
                                <svg
                                    v-else-if="item.icon === 'target'"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle cx="12" cy="12" r="8.5" />
                                    <circle cx="12" cy="12" r="4" />
                                    <path
                                        stroke-linecap="round"
                                        d="M12 12l5-5"
                                    />
                                </svg>

                                <!-- Money -->
                                <svg
                                    v-else-if="item.icon === 'money'"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        d="M12 3v18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        d="M7 8.5C7 6.6 9.2 5 12 5s5 1.6 5 3.5S14.8 12 12 12s-5-1.6-5-3.5S9.2 19 12 19s5-1.6 5-3.5"
                                    />
                                </svg>

                                <!-- User -->
                                <svg
                                    v-else
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        d="M12 12a4 4 0 100-8 4 4 0 000 8zM4.5 21a7.5 7.5 0 0115 0"
                                    />
                                </svg>

                            </span>

                            {{ item.label }}
                        </Link>
                    </nav>

                    <!-- ================================================= -->
                    <!-- MOBILE USER + LOGOUT -->
                    <!-- ================================================= -->

                    <div
                        class="mt-auto rounded-2xl bg-white/10 p-4 ring-1 ring-white/10"
                    >

                        <!-- User -->
                        <div class="flex items-center gap-3">

                            <div
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-400/20 text-sm font-bold text-emerald-200"
                            >
                                {{
                                    ($page.props.auth.user.name || 'U')
                                        .charAt(0)
                                        .toUpperCase()
                                }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">
                                    {{ $page.props.auth.user.name }}
                                </p>

                                <p class="truncate text-[11px] text-emerald-100/60">
                                    {{ $page.props.auth.user.email }}
                                </p>
                            </div>
                        </div>

                        <!-- LOGOUT MOBILE -->
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            @click="closeMobileMenu"
                            class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-400/15 px-3 py-2.5 text-xs font-semibold text-emerald-200 transition hover:bg-emerald-400/25"
                        >

                            <svg
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M10 17l5-5-5-5M15 12H3"
                                />
                            </svg>

                            Keluar
                        </Link>
                    </div>

                </aside>
            </div>
        </transition>

        <!-- ========================================================= -->
        <!-- MAIN LAYOUT -->
        <!-- ========================================================= -->

        <div class="relative z-10 flex min-h-screen">

            <!-- ===================================================== -->
            <!-- DESKTOP SIDEBAR -->
            <!-- ===================================================== -->

            <aside class="sticky top-0 hidden h-screen w-[255px] shrink-0 p-4 lg:block">

                <div
                    class="flex h-full flex-col overflow-hidden rounded-[28px] bg-gradient-to-b from-[#075749] via-[#064e43] to-[#043b34] p-4 text-white shadow-[0_25px_70px_rgba(4,78,67,0.22)]"
                >

                    <!-- Desktop Logo -->
                    <Link
                        :href="route('home')"
                        class="flex items-center gap-3 px-2 py-2"
                    >
                        <img
                            src="/images/logo.png"
                            alt="RencanaTabungan"
                            class="h-11 w-11 rounded-2xl object-cover"
                        />

                        <div>
                            <p class="font-extrabold tracking-tight">
                                Rencana<span class="text-emerald-300">Tabungan</span>
                            </p>

                            <p class="text-[10px] text-emerald-100/60">
                                Rencanakan. Tabung. Tercapai.
                            </p>
                        </div>
                    </Link>

                    <div class="my-7 h-px bg-white/10"></div>

                    <!-- Desktop Navigation -->
                    <nav class="space-y-2">

                        <Link
                            v-for="item in navItems"
                            :key="item.label"
                            :href="route(item.route)"
                            :class="[
                                'group flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold transition duration-200',
                                route().current(item.match)
                                    ? 'bg-emerald-400/20 text-white shadow-inner ring-1 ring-emerald-300/10'
                                    : 'text-emerald-50/65 hover:bg-white/10 hover:text-white'
                            ]"
                        >

                            <span
                                :class="[
                                    'grid h-9 w-9 place-items-center rounded-xl transition',
                                    route().current(item.match)
                                        ? 'bg-emerald-400/20 text-emerald-200'
                                        : 'bg-white/5 text-emerald-100/60 group-hover:bg-white/10'
                                ]"
                            >

                                <!-- Home -->
                                <svg
                                    v-if="item.icon === 'home'"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 10.5L12 3l9 7.5M5.5 9.5V21h13V9.5M9.5 21v-6h5v6"
                                    />
                                </svg>

                                <!-- Target -->
                                <svg
                                    v-else-if="item.icon === 'target'"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle cx="12" cy="12" r="8.5" />
                                    <circle cx="12" cy="12" r="4" />
                                    <path
                                        stroke-linecap="round"
                                        d="M12 12l5-5"
                                    />
                                </svg>

                                <!-- Money -->
                                <svg
                                    v-else-if="item.icon === 'money'"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        d="M12 3v18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        d="M7 8.5C7 6.6 9.2 5 12 5s5 1.6 5 3.5S14.8 12 12 12s-5-1.6-5-3.5S9.2 19 12 19s5-1.6 5-3.5"
                                    />
                                </svg>

                                <!-- User -->
                                <svg
                                    v-else
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        d="M12 12a4 4 0 100-8 4 4 0 000 8zM4.5 21a7.5 7.5 0 0115 0"
                                    />
                                </svg>

                            </span>

                            {{ item.label }}
                        </Link>

                    </nav>

                    <!-- Desktop User -->
                    <div
                        class="mt-auto rounded-2xl bg-white/[0.07] p-3 ring-1 ring-white/10"
                    >

                        <div class="flex items-center gap-3">

                            <div
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-400/20 text-sm font-bold text-emerald-200"
                            >
                                {{
                                    ($page.props.auth.user.name || 'U')
                                        .charAt(0)
                                        .toUpperCase()
                                }}
                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="truncate text-sm font-semibold">
                                    {{ $page.props.auth.user.name }}
                                </p>

                                <p class="truncate text-[11px] text-emerald-100/60">
                                    {{ $page.props.auth.user.email }}
                                </p>

                            </div>
                        </div>

                        <!-- Desktop Logout -->
                        <div class="mt-3">

                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="w-full rounded-xl bg-emerald-400/15 px-3 py-2 text-xs font-semibold text-emerald-200 transition hover:bg-emerald-400/25"
                            >
                                Keluar
                            </Link>

                        </div>
                    </div>

                </div>
            </aside>

            <!-- ===================================================== -->
            <!-- PAGE CONTENT -->
            <!-- ===================================================== -->

            <div class="min-w-0 flex-1">

                <main
                    class="px-4 pb-10 pt-5 sm:px-6 lg:px-10 lg:pb-12 lg:pt-7"
                >

                    <!-- Page Header -->
                    <div
                        v-if="$slots.header"
                        class="relative mb-6 overflow-hidden rounded-[24px] border border-white/80 bg-white/75 px-5 py-4 shadow-[0_14px_40px_rgba(15,118,110,0.07)] backdrop-blur-xl sm:px-6 sm:py-5"
                    >

                        <div
                            class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald-300/70 to-transparent"
                        ></div>

                        <div
                            class="pointer-events-none absolute -right-16 -top-20 h-40 w-40 rounded-full bg-emerald-200/20 blur-3xl"
                        ></div>

                        <div class="relative min-w-0">
                            <slot name="header" />
                        </div>

                    </div>

                    <slot />

                </main>
            </div>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>