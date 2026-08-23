<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({ tabungans: { type: Array, default: () => [] }, selectedTabunganId: [String, Number] });
const form = useForm({ tabungan_id: props.selectedTabunganId || '', nominal: '', tanggal: new Date().toISOString().slice(0, 10) });
const submit = () => form.post(route('menabung.store'));
const selected = () => props.tabungans.find(t => String(t.id) === String(form.tabungan_id));
const rupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n || 0);
</script>

<template>
    <Head title="Menabung" />
    <AuthenticatedLayout>
        <template #header>
            <div><p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-600">Menabung</p><h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950">Catat tabunganmu</h2></div>
        </template>
        <div class="mx-auto max-w-6xl">
            <div class="grid overflow-hidden rounded-[32px] bg-white shadow-[0_25px_70px_rgba(15,23,42,0.08)] ring-1 ring-slate-200/70 lg:grid-cols-[0.9fr_1.1fr]">
                <section class="relative overflow-hidden bg-gradient-to-br from-[#064e43] via-[#08765f] to-[#0ca878] p-7 text-white sm:p-9">
                    <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                    <div class="relative flex h-full flex-col">
                        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold ring-1 ring-white/10"><span class="h-2 w-2 rounded-full bg-lime-300"></span> Kebiasaan kecil, hasil besar</div>
                        <h1 class="mt-7 text-3xl font-black leading-tight sm:text-4xl">Setiap setoran adalah<br><span class="text-emerald-200">progress baru.</span></h1>
                        <p class="mt-4 max-w-md text-sm leading-6 text-emerald-50/80">Masukkan nominal yang kamu tabungkan hari ini. Sistem akan mencatatnya dan memperbarui progres target secara otomatis.</p>
                        <div class="mt-auto pt-10">
                            <div class="rounded-[24px] bg-white/10 p-5 ring-1 ring-white/10 backdrop-blur">
                                <p class="text-xs font-bold uppercase tracking-wider text-emerald-100/60">Target dipilih</p>
                                <p class="mt-2 text-lg font-black">{{ selected()?.judul || 'Pilih target di samping' }}</p>
                                <div v-if="selected()" class="mt-4"><div class="flex justify-between text-xs text-emerald-100/70"><span>{{ rupiah(selected().current_nominal) }}</span><span>{{ rupiah(selected().target_nominal) }}</span></div><div class="mt-2 h-2.5 rounded-full bg-white/15"><div class="h-full rounded-full bg-lime-300" :style="{ width: Math.min((selected().current_nominal / selected().target_nominal) * 100, 100) + '%' }"></div></div></div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="p-6 sm:p-9">
                    <div v-if="tabungans.length === 0" class="flex min-h-[430px] flex-col items-center justify-center text-center">
                        <div class="grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl">🌱</div><h3 class="mt-5 text-xl font-black text-slate-950">Belum ada target aktif</h3><p class="mt-2 max-w-sm text-sm leading-6 text-slate-500">Buat target terlebih dahulu supaya kamu bisa mencatat setoran.</p><Link :href="route('tabungan.create')" class="mt-6 rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white">Buat Target →</Link>
                    </div>
                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <div><p class="text-sm font-black text-slate-950">Detail setoran</p><p class="mt-1 text-sm text-slate-500">Isi data di bawah untuk menyimpan transaksi.</p></div>
                        <div><InputLabel for="tabungan_id" value="Tujuan tabungan" /><select id="tabungan_id" v-model="form.tabungan_id" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm font-semibold text-slate-800 shadow-sm outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"><option value="" disabled>-- Pilih target --</option><option v-for="t in tabungans" :key="t.id" :value="t.id">{{ t.judul }}</option></select><InputError :message="form.errors.tabungan_id" class="mt-2" /></div>
                        <div><InputLabel for="nominal" value="Nominal yang ditabung" /><div class="relative mt-2"><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">Rp</span><TextInput id="nominal" v-model="form.nominal" type="number" min="1" class="block w-full rounded-2xl border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-base font-bold shadow-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10" placeholder="100000" /></div><InputError :message="form.errors.nominal" class="mt-2" /></div>
                        <div><InputLabel for="tanggal" value="Tanggal menabung" /><TextInput id="tanggal" v-model="form.tanggal" type="date" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3.5 font-semibold shadow-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10" /><InputError :message="form.errors.tanggal" class="mt-2" /></div>
                        <div class="rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-800"><span class="font-bold">Tips:</span> menabung rutin lebih penting daripada nominal besar sesekali.</div>
                        <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center"><Link :href="route('home')" class="rounded-2xl px-5 py-3 text-center text-sm font-bold text-slate-500 transition hover:bg-slate-50">Batal</Link><PrimaryButton :disabled="form.processing" class="!rounded-2xl !px-6 !py-3.5 !font-black">{{ form.processing ? 'Menyimpan...' : 'Simpan Setoran →' }}</PrimaryButton></div>
                    </form>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
