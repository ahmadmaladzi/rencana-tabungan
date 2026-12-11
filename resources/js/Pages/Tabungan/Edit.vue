<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref } from 'vue';

const MAX_FOTO_BYTES = 2 * 1024 * 1024; // 2 MB

const props = defineProps({
    tabungan: Object,
});

const form = useForm({
    _method: 'put',
    judul: props.tabungan.judul,
    target_nominal: props.tabungan.target_nominal,
    target_tanggal: props.tabungan.target_tanggal,
    foto: null,
});

const preview = ref(props.tabungan.foto_url);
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
        fileMeta.value = null;
        preview.value = props.tabungan.foto_url;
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
    fileMeta.value = null;
    clientError.value = null;
    preview.value = props.tabungan.foto_url;
    if (fileInput.value) fileInput.value.value = '';
};

const fotoError = computed(() => clientError.value || form.errors.foto);

onBeforeUnmount(revokePreview);

const submit = () => {
    if (clientError.value) return;
    form.post(route('tabungan.update', props.tabungan.id));
};
</script>

<template>
    <Head title="Edit Tabungan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Tabungan</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-md">
                    <span
                        class="mb-4 inline-block rounded-full px-3 py-1 text-xs font-semibold"
                        :class="tabungan.status === 'tercapai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                    >
                        Status saat ini: {{ tabungan.status === 'tercapai' ? 'Tercapai' : 'Belum Tercapai' }}
                    </span>

                    <form @submit.prevent="submit" class="space-y-5">
                        <div>
                            <InputLabel for="judul" value="Judul Tabungan" />
                            <TextInput id="judul" v-model="form.judul" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.judul" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="target_nominal" value="Target Nominal (Rp)" />
                            <TextInput id="target_nominal" v-model="form.target_nominal" type="number" min="1" class="mt-1 block w-full" />
                            <InputError :message="form.errors.target_nominal" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="target_tanggal" value="Target Tanggal Tercapai" />
                            <TextInput id="target_tanggal" v-model="form.target_tanggal" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.target_tanggal" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="foto" value="Foto (kosongkan jika tidak diubah)" />
                            <label for="foto" class="mt-1 block cursor-pointer rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40">
                                <div v-if="fileMeta" class="flex items-center gap-4">
                                    <img v-if="preview" :src="preview" alt="Pratinjau foto" class="h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-gray-200" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-gray-800">{{ fileMeta.name }}</p>
                                        <p class="mt-0.5 text-xs text-gray-400">{{ fileMeta.sizeLabel }} · Klik untuk ganti foto</p>
                                    </div>
                                    <button type="button" class="shrink-0 rounded-lg bg-rose-50 px-3 py-2 text-xs font-black text-rose-600 transition hover:bg-rose-100" @click.prevent.stop="removeFoto">Hapus</button>
                                </div>
                                <div v-else class="flex items-center gap-4">
                                    <img v-if="preview" :src="preview" alt="Foto saat ini" class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-gray-200" />
                                    <div v-else class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-white text-xl shadow-sm">🖼️</div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ preview ? 'Klik untuk ganti foto' : 'Pilih foto' }}</p>
                                        <p class="mt-0.5 text-xs text-gray-400">{{ preview ? 'Foto saat ini masih dipakai.' : 'Gunakan gambar yang bikin targetmu terasa nyata.' }}</p>
                                    </div>
                                </div>
                                <input id="foto" ref="fileInput" type="file" accept="image/jpeg,image/png,image/webp" @change="onFotoChange" class="hidden" />
                            </label>
                            <p class="mt-2 text-xs text-gray-400">Format JPG, PNG, atau WEBP · Maksimal 2 MB</p>
                            <InputError :message="fotoError" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <PrimaryButton :disabled="form.processing">Update</PrimaryButton>
                            <Link :href="route('tabungan.index')" class="text-sm text-gray-500 hover:underline">Batal</Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
