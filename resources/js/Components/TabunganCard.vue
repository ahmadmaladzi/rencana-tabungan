<script setup>
import { computed } from 'vue';

const props = defineProps({
    tabungan: Object,
    showActions: { type: Boolean, default: false },
});

defineEmits(['edit', 'delete']);

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(angka);
};

const formatTanggal = (tanggal) => {
    return new Date(tanggal).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};

const progress = computed(() => {
    const pct = (props.tabungan.current_nominal / props.tabungan.target_nominal) * 100;
    return Math.min(Math.round(pct), 100);
});
</script>

<template>
    <div class="group overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-gray-100 transition hover:shadow-xl">
        <div class="relative h-44 w-full overflow-hidden bg-gradient-to-br from-emerald-100 to-teal-100">
            <img
                v-if="tabungan.foto_url"
                :src="tabungan.foto_url"
                :alt="tabungan.judul"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
            />
            <div v-else class="flex h-full w-full items-center justify-center text-emerald-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 3h18M3 21h18" />
                </svg>
            </div>

            <span
                class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold shadow"
                :class="tabungan.status === 'tercapai' ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-amber-900'"
            >
                {{ tabungan.status === 'tercapai' ? '🎉 Tercapai' : 'Belum Tercapai' }}
            </span>
        </div>

        <div class="p-4">
            <h3 class="truncate text-lg font-bold text-gray-800">{{ tabungan.judul }}</h3>
            <p class="mt-0.5 text-sm text-gray-500">Target: {{ formatTanggal(tabungan.target_tanggal) }}</p>

            <div class="mt-3">
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div
                        class="h-full rounded-full transition-all duration-500"
                        :class="tabungan.status === 'tercapai' ? 'bg-emerald-500' : 'bg-emerald-500'"
                        :style="{ width: progress + '%' }"
                    ></div>
                </div>
                <div class="mt-1.5 flex items-center justify-between text-sm">
                    <span class="font-semibold text-emerald-600">{{ formatRupiah(tabungan.current_nominal) }}</span>
                    <span class="text-gray-400">dari {{ formatRupiah(tabungan.target_nominal) }}</span>
                </div>
            </div>

            <div v-if="showActions" class="mt-4 flex gap-2">
                <button @click="$emit('edit', tabungan)" class="flex-1 rounded-lg bg-gray-100 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-200">
                    Edit
                </button>
                <button @click="$emit('delete', tabungan)" class="flex-1 rounded-lg bg-red-50 py-1.5 text-sm font-medium text-red-600 hover:bg-red-100">
                    Hapus
                </button>
            </div>
        </div>
    </div>
</template>
