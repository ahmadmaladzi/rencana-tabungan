<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TabunganCard from '@/Components/TabunganCard.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    tabungans: { type: Array, default: () => [] },
});

const totalTerkumpul = computed(() =>
    props.tabungans.reduce((sum, t) => sum + Number(t.current_nominal || 0), 0)
);

const totalTarget = computed(() =>
    props.tabungans.reduce((sum, t) => sum + Number(t.target_nominal || 0), 0)
);

const jumlahTercapai = computed(() =>
    props.tabungans.filter((t) => t.status === 'tercapai').length
);

const overallProgress = computed(() => {
    if (!totalTarget.value) return 0;
    return Math.min(Math.round((totalTerkumpul.value / totalTarget.value) * 100), 100);
});

const formatRupiah = (angka) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(angka || 0);

</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-7xl space-y-7">
            <!-- Header -->
            <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-[#075749] via-[#08745f] to-[#08a879] p-6 text-white shadow-[0_24px_60px_rgba(4,120,87,0.18)] sm:p-8">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                <div class="pointer-events-none absolute bottom-[-90px] right-1/4 h-56 w-56 rounded-full bg-emerald-300/15 blur-3xl"></div>

                <div class="relative flex flex-col gap-7 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-emerald-50 ring-1 ring-white/10 backdrop-blur">
                            <span class="h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_12px_rgba(110,231,183,0.9)]"></span>
                            Dashboard tabunganmu
                        </div>
                        <h1 class="text-3xl font-black tracking-tight sm:text-4xl">
                            Halo, {{ $page.props.auth.user.name }} <span class="inline-block animate-[wave_2s_ease-in-out_infinite]">👋</span>
                        </h1>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/80 sm:text-base">
                            Atur tujuan, catat setiap tabungan, dan lihat progresmu. Sedikit demi sedikit, target besar jadi lebih dekat.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <Link :href="route('menabung.create')" class="group inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg shadow-emerald-950/10 transition duration-300 hover:-translate-y-0.5 hover:bg-emerald-50">
                            <span class="grid h-6 w-6 place-items-center rounded-lg bg-emerald-100 text-emerald-700">+</span>
                            Tambah Tabungan
                        </Link>
                        <Link :href="route('tabungan.create')" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-950/20 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/15 transition duration-300 hover:-translate-y-0.5 hover:bg-emerald-950/30">
                            Target Baru
                            <span>→</span>
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Summary -->
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="group rounded-[24px] bg-white p-5 shadow-[0_14px_40px_rgba(15,23,42,0.05)] ring-1 ring-slate-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_45px_rgba(15,23,42,0.08)]">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Terkumpul</p>
                            <p class="mt-2 text-xl font-black text-slate-900">{{ formatRupiah(totalTerkumpul) }}</p>
                        </div>
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 3v18M7 8.5C7 6.6 9.2 5 12 5s5 1.6 5 3.5S14.8 12 12 12s-5 1.6-5 3.5S9.2 19 12 19s5-1.6 5-3.5"/></svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Total uang yang sudah kamu sisihkan</p>
                </div>

                <div class="group rounded-[24px] bg-white p-5 shadow-[0_14px_40px_rgba(15,23,42,0.05)] ring-1 ring-slate-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_45px_rgba(15,23,42,0.08)]">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total target</p>
                            <p class="mt-2 text-xl font-black text-slate-900">{{ formatRupiah(totalTarget) }}</p>
                        </div>
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-50 text-sky-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Total nominal dari semua tujuan</p>
                </div>

                <div class="group rounded-[24px] bg-white p-5 shadow-[0_14px_40px_rgba(15,23,42,0.05)] ring-1 ring-slate-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_45px_rgba(15,23,42,0.08)]">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Target tercapai</p>
                            <p class="mt-2 text-xl font-black text-slate-900">{{ jumlahTercapai }} / {{ tabungans.length }}</p>
                        </div>
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Tujuan yang sudah selesai</p>
                </div>

                <div class="rounded-[24px] bg-gradient-to-br from-emerald-50 to-teal-50 p-5 shadow-[0_14px_40px_rgba(15,118,110,0.06)] ring-1 ring-emerald-100">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700/70">Progress keseluruhan</p>
                        <span class="text-xl font-black text-emerald-700">{{ overallProgress }}%</span>
                    </div>
                    <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-white/80">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 transition-all duration-700" :style="{ width: overallProgress + '%' }"></div>
                    </div>
                    <p class="mt-3 text-xs text-emerald-700/60">{{ overallProgress === 100 ? 'Semua target sudah tercapai 🎉' : 'Tetap konsisten, kamu makin dekat.' }}</p>
                </div>
            </section>

            <!-- Targets -->
            <section>
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-600">Target saya</p>
                        <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-900">Rencana yang sedang dikejar</h2>
                    </div>
                    <Link :href="route('tabungan.index')" class="hidden rounded-xl px-3 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 sm:inline-flex">Lihat semua →</Link>
                </div>

                <div v-if="tabungans.length === 0" class="overflow-hidden rounded-[28px] border border-dashed border-emerald-200 bg-white/70 p-10 text-center shadow-sm backdrop-blur">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-500">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M7 8.5C7 6.6 9.2 5 12 5s5 1.6 5 3.5S14.8 12 12 12s-5 1.6-5 3.5S9.2 19 12 19s5-1.6 5-3.5"/></svg>
                    </div>
                    <h3 class="mt-5 text-lg font-extrabold text-slate-900">Belum ada target tabungan</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Mulai dari satu tujuan kecil. Tentukan target dan tanggalnya, lalu biarkan progresmu berbicara.</p>
                    <Link :href="route('tabungan.create')" class="mt-6 inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">+ Buat Target Pertama</Link>
                </div>

                <div v-else class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <TabunganCard v-for="t in tabungans" :key="t.id" :tabungan="t" />
                </div>

                <Link v-if="tabungans.length > 0" :href="route('tabungan.index')" class="mt-5 flex items-center justify-center rounded-2xl bg-white py-3 text-sm font-bold text-emerald-700 shadow-sm ring-1 ring-slate-200/70 transition hover:bg-emerald-50 sm:hidden">Lihat semua target →</Link>
            </section>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
@keyframes wave {
    0%, 100% { transform: rotate(0deg); }
    10% { transform: rotate(14deg); }
    20% { transform: rotate(-8deg); }
    30% { transform: rotate(14deg); }
    40% { transform: rotate(-4deg); }
    50% { transform: rotate(0deg); }
}
</style>
