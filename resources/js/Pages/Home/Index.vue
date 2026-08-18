<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TabunganCard from '@/Components/TabunganCard.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    tabungans: Array,
});

const totalTerkumpul = computed(() =>
    props.tabungans.reduce((sum, t) => sum + Number(t.current_nominal), 0)
);
const totalTarget = computed(() =>
    props.tabungans.reduce((sum, t) => sum + Number(t.target_nominal), 0)
);
const jumlahTercapai = computed(() =>
    props.tabungans.filter((t) => t.status === 'tercapai').length
);

const formatRupiah = (angka) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
</script>

<template>
    <Head title="Home" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-100">Selamat datang kembali</p>
                    <h2 class="mt-1 text-2xl font-bold text-white">Rencana Tabungan Saya</h2>
                </div>

                <div class="flex gap-2">
                    <Link :href="route('menabung.create')" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow hover:bg-emerald-50">
                        + Menabung
                    </Link>
                    <Link :href="route('tabungan.create')" class="rounded-xl bg-emerald-800/40 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/30 hover:bg-emerald-800/60">
                        + Buat Tabungan
                    </Link>
                </div>
            </div>

            <div v-if="tabungans.length > 0" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white/15 p-4 backdrop-blur">
                    <p class="text-xs font-medium text-emerald-100">Total Terkumpul</p>
                    <p class="mt-1 text-xl font-bold text-white">{{ formatRupiah(totalTerkumpul) }}</p>
                </div>
                <div class="rounded-2xl bg-white/15 p-4 backdrop-blur">
                    <p class="text-xs font-medium text-emerald-100">Total Target</p>
                    <p class="mt-1 text-xl font-bold text-white">{{ formatRupiah(totalTarget) }}</p>
                </div>
                <div class="rounded-2xl bg-white/15 p-4 backdrop-blur">
                    <p class="text-xs font-medium text-emerald-100">Tujuan Tercapai</p>
                    <p class="mt-1 text-xl font-bold text-white">{{ jumlahTercapai }} / {{ tabungans.length }}</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div v-if="tabungans.length === 0" class="rounded-2xl border-2 border-dashed border-gray-200 bg-white py-16 text-center">
                    <p class="text-gray-500">Belum ada rencana tabungan. Yuk buat yang pertama!</p>
                    <Link :href="route('tabungan.create')" class="mt-3 inline-block font-medium text-emerald-600 hover:underline">
                        Buat Tabungan Sekarang
                    </Link>
                </div>

                <div v-else>
                    <p class="mb-4 text-sm text-gray-500">{{ tabungans.length }} rencana tabungan</p>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <TabunganCard v-for="t in tabungans" :key="t.id" :tabungan="t" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
