<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref } from 'vue';

const MAX_FOTO_BYTES = 2 * 1024 * 1024; // 2 MB

const form = useForm({ judul: '', target_nominal: '', target_tanggal: '', foto: null });
const preview = ref(null);
const fileInput = ref(null);
const fileMeta = ref(null);
const clientError = ref(null);

const sizeLabel = (bytes) => (bytes >= 1024 * 1024
    ? `${(bytes / 1024 / 1024).toFixed(1)} MB`
    : `${Math.max(1, Math.round(bytes / 1024))} KB`);

const revokePreview = () => {
    if (preview.value && preview.value.startsWith('blob:')) URL.revokeObjectURL(preview.value);
};

const onFotoChange = (e) => {
    const file = e.target.files[0];
    revokePreview();
    clientError.value = null;

    if (!file) {
        form.foto = null;
        preview.value = null;
        fileMeta.value = null;
        return;
    }

    form.foto = file;
    preview.value = URL.createObjectURL(file);
    fileMeta.value = { name: file.name, sizeLabel: sizeLabel(file.size) };

    if (file.size > MAX_FOTO_BYTES) {
        clientError.value = 'Ukuran foto maksimal 2 MB. Silakan pilih foto yang lebih kecil.';
    }
};

const removeFoto = () => {
    revokePreview();
    form.foto = null;
    preview.value = null;
    fileMeta.value = null;
    clientError.value = null;
    if (fileInput.value) fileInput.value.value = '';
};

const fotoError = computed(() => clientError.value || form.errors.foto);

onBeforeUnmount(revokePreview);

const submit = () => {
    if (clientError.value) return;
    form.post(route('tabungan.store'));
};
const rupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(Number(n) || 0);
</script>

<template>
    <Head title="Buat Target Tabungan" />
    <AuthenticatedLayout>
        <template #header><div><p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-600">Target baru</p><h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950">Buat rencana tabungan</h2></div></template>
        <div class="mx-auto max-w-6xl">
            <div class="grid overflow-hidden rounded-[32px] bg-white shadow-[0_25px_70px_rgba(15,23,42,0.08)] ring-1 ring-slate-200/70 lg:grid-cols-[0.85fr_1.15fr]">
                <section class="relative min-h-[600px] overflow-hidden bg-[#063f36] p-7 text-white sm:p-9">
                    <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-emerald-400/15 blur-3xl"></div><div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-lime-300/10 blur-3xl"></div>
                    <div class="relative flex h-full flex-col">
                        <div class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-400/15 text-xl">🎯</span><div><p class="text-sm font-black">RencanaTabungan</p><p class="text-xs text-emerald-100/60">Tentukan tujuanmu</p></div></div>
                        <h1 class="mt-12 text-4xl font-black leading-tight">Mulai dari<br><span class="text-emerald-300">satu tujuan.</span></h1>
                        <p class="mt-4 max-w-sm text-sm leading-6 text-emerald-50/70">Buat target yang jelas supaya setiap kali menabung terasa seperti satu langkah nyata menuju sesuatu yang kamu inginkan.</p>
                        <div class="mt-auto rounded-[26px] bg-white/10 p-5 ring-1 ring-white/10 backdrop-blur">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-100/50">Live preview</p><div class="mt-4 flex items-center gap-4"><div class="h-20 w-24 overflow-hidden rounded-2xl bg-white/10 ring-1 ring-white/10"><img v-if="preview" :src="preview" class="h-full w-full object-cover" /><div v-else class="grid h-full place-items-center text-2xl">🌱</div></div><div class="min-w-0"><p class="truncate text-lg font-black">{{ form.judul || 'Nama targetmu' }}</p><p class="mt-1 text-xs text-emerald-100/60">{{ form.target_tanggal || 'Tentukan tanggal' }}</p><p class="mt-2 text-sm font-bold text-emerald-300">{{ rupiah(form.target_nominal) }}</p></div></div>
                        </div>
                    </div>
                </section>
                <section class="p-6 sm:p-9">
                    <form @submit.prevent="submit" class="space-y-5">
                        <div class="mb-2"><h3 class="text-lg font-black text-slate-950">Detail target</h3><p class="mt-1 text-sm text-slate-500">Isi informasi sederhana tentang tujuan yang ingin kamu capai.</p></div>
                        <div><InputLabel for="judul" value="Nama target" /><TextInput id="judul" v-model="form.judul" type="text" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3.5 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10" placeholder="Contoh: Laptop Baru" /><InputError :message="form.errors.judul" class="mt-2" /></div>
                        <div><InputLabel for="target_nominal" value="Target nominal" /><div class="relative mt-2"><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">Rp</span><TextInput id="target_nominal" v-model="form.target_nominal" type="number" min="1" class="block w-full rounded-2xl border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 font-bold focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10" placeholder="5000000" /></div><InputError :message="form.errors.target_nominal" class="mt-2" /></div>
                        <div><InputLabel for="target_tanggal" value="Target tanggal tercapai" /><TextInput id="target_tanggal" v-model="form.target_tanggal" type="date" class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3.5 font-semibold focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10" /><InputError :message="form.errors.target_tanggal" class="mt-2" /></div>
                        <div>
                            <InputLabel for="foto" value="Foto target (opsional)" />
                            <label for="foto" class="mt-2 block cursor-pointer rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40">
                                <div v-if="fileMeta" class="flex items-center gap-4">
                                    <img v-if="preview" :src="preview" alt="Pratinjau foto" class="h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-slate-200" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-slate-800">{{ fileMeta.name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-400">{{ fileMeta.sizeLabel }} · Klik untuk ganti foto</p>
                                    </div>
                                    <button type="button" class="shrink-0 rounded-lg bg-rose-50 px-3 py-2 text-xs font-black text-rose-600 transition hover:bg-rose-100" @click.prevent.stop="removeFoto">Hapus</button>
                                </div>
                                <div v-else class="flex items-center gap-4">
                                    <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-white text-xl shadow-sm">🖼️</div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Pilih foto</p>
                                        <p class="mt-0.5 text-xs text-slate-400">Gunakan gambar yang bikin targetmu terasa nyata.</p>
                                    </div>
                                </div>
                                <input id="foto" ref="fileInput" type="file" accept="image/jpeg,image/png,image/webp" @change="onFotoChange" class="hidden" />
                            </label>
                            <p class="mt-2 text-xs text-slate-400">Format JPG, PNG, atau WEBP · Maksimal 2 MB</p>
                            <InputError :message="fotoError" class="mt-2" />
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 text-xs leading-5 text-slate-500"><span class="font-bold text-slate-700">Catatan:</span> nominal dan tanggal bisa kamu ubah lagi nanti melalui menu Edit.</div>
                        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center"><Link :href="route('tabungan.index')" class="rounded-2xl px-5 py-3 text-center text-sm font-bold text-slate-500 hover:bg-slate-50">Batal</Link><PrimaryButton :disabled="form.processing" class="!rounded-2xl !px-6 !py-3.5 !font-black">{{ form.processing ? 'Menyimpan...' : 'Simpan Target →' }}</PrimaryButton></div>
                    </form>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
