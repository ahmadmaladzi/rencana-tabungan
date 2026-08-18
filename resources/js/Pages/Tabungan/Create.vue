<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({
    judul: '',
    target_nominal: '',
    target_tanggal: '',
    foto: null,
});

const preview = ref(null);

const onFotoChange = (e) => {
    const file = e.target.files[0];
    form.foto = file;
    preview.value = file ? URL.createObjectURL(file) : null;
};

const submit = () => {
    form.post(route('tabungan.store'));
};
</script>

<template>
    <Head title="Buat Tabungan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Buat Tabungan Baru</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-md">
                    <form @submit.prevent="submit" class="space-y-5">
                        <div>
                            <InputLabel for="judul" value="Judul Tabungan" />
                            <TextInput id="judul" v-model="form.judul" type="text" class="mt-1 block w-full" placeholder="Contoh: Liburan ke Bali" />
                            <InputError :message="form.errors.judul" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="target_nominal" value="Target Nominal (Rp)" />
                            <TextInput id="target_nominal" v-model="form.target_nominal" type="number" min="1" class="mt-1 block w-full" placeholder="5000000" />
                            <InputError :message="form.errors.target_nominal" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="target_tanggal" value="Target Tanggal Tercapai" />
                            <TextInput id="target_tanggal" v-model="form.target_tanggal" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.target_tanggal" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="foto" value="Foto" />
                            <input id="foto" type="file" accept="image/*" @change="onFotoChange" class="mt-1 block w-full text-sm text-gray-600" />
                            <InputError :message="form.errors.foto" class="mt-2" />
                            <img v-if="preview" :src="preview" class="mt-3 h-32 w-full rounded-lg object-cover" />
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <PrimaryButton :disabled="form.processing">Simpan</PrimaryButton>
                            <Link :href="route('tabungan.index')" class="text-sm text-gray-500 hover:underline">Batal</Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
