<script setup>
import { computed, ref } from 'vue';
const props = defineProps({ tabungan: Object, showActions: { type: Boolean, default: false } });
defineEmits(['edit', 'delete']);
const formatRupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n || 0);
const formatTanggal = (t) => new Date(t).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
const progress = computed(() => Math.min(Math.round((Number(props.tabungan.current_nominal || 0) / Number(props.tabungan.target_nominal || 1)) * 100), 100));

// Kalau gambar gagal dimuat (file hilang/URL error), tampilkan placeholder rapi
// alih-alih ikon gambar rusak.
const fotoError = ref(false);
const showFoto = computed(() => Boolean(props.tabungan.foto_url) && !fotoError.value);
</script>
<template>
    <article class="group relative overflow-hidden rounded-[26px] bg-white shadow-[0_14px_45px_rgba(15,23,42,0.06)] ring-1 ring-slate-200/70 transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_24px_55px_rgba(15,23,42,0.1)]">
        <div class="relative h-48 overflow-hidden bg-gradient-to-br from-emerald-100 via-teal-50 to-lime-100">
            <img v-if="showFoto" :src="tabungan.foto_url" :alt="tabungan.judul" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" @error="fotoError = true" />
            <div v-else class="flex h-full w-full items-center justify-center"><div class="grid h-20 w-20 place-items-center rounded-[24px] bg-white/60 text-4xl shadow-sm backdrop-blur">🌱</div></div>
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-950/30 to-transparent"></div>
            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-black text-slate-700 shadow-sm backdrop-blur">{{ tabungan.status === 'tercapai' ? '✓ Tercapai' : '● Sedang berjalan' }}</span>
            <span class="absolute bottom-4 right-4 rounded-xl bg-slate-950/55 px-3 py-1.5 text-xs font-black text-white backdrop-blur">{{ progress }}%</span>
        </div>
        <div class="p-5">
            <div class="flex items-start justify-between gap-3"><div class="min-w-0"><h3 class="truncate text-lg font-black text-slate-950">{{ tabungan.judul }}</h3><p class="mt-1 text-xs font-medium text-slate-400">Target {{ formatTanggal(tabungan.target_tanggal) }}</p></div></div>
            <div class="mt-5"><div class="h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 transition-all duration-700" :style="{ width: progress + '%' }"></div></div><div class="mt-2.5 flex items-baseline justify-between gap-2"><span class="text-sm font-black text-emerald-700">{{ formatRupiah(tabungan.current_nominal) }}</span><span class="text-[11px] font-semibold text-slate-400">dari {{ formatRupiah(tabungan.target_nominal) }}</span></div></div>
            <div v-if="showActions" class="mt-5 grid grid-cols-2 gap-2"><button @click="$emit('edit', tabungan)" class="rounded-xl bg-slate-50 py-2.5 text-xs font-black text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">Edit Target</button><button @click="$emit('delete', tabungan)" class="rounded-xl bg-rose-50 py-2.5 text-xs font-black text-rose-600 transition hover:bg-rose-100">Hapus</button></div>
        </div>
    </article>
</template>
