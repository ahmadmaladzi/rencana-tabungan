<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TabunganCard from '@/Components/TabunganCard.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ tabungans: { type: Array, default: () => [] } });

const totalTarget = computed(() => props.tabungans.reduce((s, t) => s + Number(t.target_nominal || 0), 0));
const totalTerkumpul = computed(() => props.tabungans.reduce((s, t) => s + Number(t.current_nominal || 0), 0));
const tercapai = computed(() => props.tabungans.filter(t => t.status === 'tercapai').length);
const progress = computed(() => totalTarget.value ? Math.min(Math.round(totalTerkumpul.value / totalTarget.value * 100), 100) : 0);
const rupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n || 0);

const handleEdit = (tabungan) => router.get(route('tabungan.edit', tabungan.id));
const handleDelete = (tabungan) => {
    if (confirm(`Hapus tabungan "${tabungan.judul}"? Data menabung terkait juga akan terhapus.`)) router.delete(route('tabungan.destroy', tabungan.id));
};
</script>

<template>
    <Head title="Target Saya" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-600">Target saya</p>
                    <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950">Semua rencana tabunganmu</h2>
                </div>
                <Link :href="route('tabungan.create')" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">+ Buat Target</Link>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6">
            <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-[#064e43] via-[#08765f] to-[#0ca878] p-6 text-white shadow-[0_24px_70px_rgba(4,120,87,0.18)] sm:p-8">
                <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-lime-300/10 blur-3xl"></div>
                <div class="relative grid gap-7 lg:grid-cols-[1fr_340px] lg:items-center">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold ring-1 ring-white/10"><span class="h-2 w-2 rounded-full bg-emerald-300"></span> Perjalanan menuju target</span>
                        <h1 class="mt-4 max-w-2xl text-3xl font-black leading-tight sm:text-4xl">Satu target hari ini,<br><span class="text-emerald-200">satu langkah lebih dekat.</span></h1>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/80">Atur tujuan, pantau nominal, dan jaga konsistensi menabung tanpa harus menghitung progres secara manual.</p>
                    </div>
                    <div class="rounded-[26px] bg-white/10 p-5 ring-1 ring-white/10 backdrop-blur-md">
                        <div class="flex items-end justify-between"><div><p class="text-xs font-bold uppercase tracking-wider text-emerald-100/60">Progress total</p><p class="mt-1 text-4xl font-black">{{ progress }}%</p></div><div class="text-right text-xs text-emerald-100/70">{{ tercapai }} / {{ tabungans.length }} tercapai</div></div>
                        <div class="mt-4 h-3 overflow-hidden rounded-full bg-white/15"><div class="h-full rounded-full bg-gradient-to-r from-emerald-300 to-lime-300 transition-all duration-700" :style="{ width: progress + '%' }"></div></div>
                        <p class="mt-3 text-xs text-emerald-100/70">{{ rupiah(totalTerkumpul) }} terkumpul dari {{ rupiah(totalTarget) }}</p>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-[24px] bg-white p-5 shadow-sm ring-1 ring-slate-200/70"><p class="text-xs font-black uppercase tracking-wider text-slate-400">Total target</p><p class="mt-2 text-2xl font-black text-slate-950">{{ tabungans.length }}</p><p class="mt-1 text-xs text-slate-400">rencana yang sedang kamu kejar</p></div>
                <div class="rounded-[24px] bg-gradient-to-br from-emerald-50 to-teal-50 p-5 ring-1 ring-emerald-100"><p class="text-xs font-black uppercase tracking-wider text-emerald-700/60">Terkumpul</p><p class="mt-2 text-2xl font-black text-emerald-700">{{ rupiah(totalTerkumpul) }}</p><p class="mt-1 text-xs text-emerald-700/60">modal yang sudah disisihkan</p></div>
                <div class="rounded-[24px] bg-gradient-to-br from-violet-50 to-indigo-50 p-5 ring-1 ring-violet-100"><p class="text-xs font-black uppercase tracking-wider text-violet-600/60">Tercapai</p><p class="mt-2 text-2xl font-black text-violet-700">{{ tercapai }}</p><p class="mt-1 text-xs text-violet-600/60">target yang sudah selesai</p></div>
            </section>

            <section>
                <div v-if="tabungans.length === 0" class="rounded-[30px] bg-white p-10 text-center shadow-sm ring-1 ring-slate-200/70 sm:p-14">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600"><span class="text-3xl">🎯</span></div>
                    <h3 class="mt-5 text-xl font-black text-slate-950">Belum ada target</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Mulai dengan satu tujuan yang ingin kamu capai. Tentukan nominal dan tanggalnya, lalu mulai menabung.</p>
                    <Link :href="route('tabungan.create')" class="mt-6 inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">Buat Target Pertama →</Link>
                </div>
                <div v-else class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <TabunganCard v-for="t in tabungans" :key="t.id" :tabungan="t" :show-actions="true" @edit="handleEdit" @delete="handleDelete" />
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
