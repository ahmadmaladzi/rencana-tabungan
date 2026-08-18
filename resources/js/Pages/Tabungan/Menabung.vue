<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    tabungans: Array,
    selectedTabunganId: [String, Number],
});

const form = useForm({
    tabungan_id: props.selectedTabunganId || '',
    nominal: '',
    tanggal: new Date().toISOString().slice(0, 10),
});

const submit = () => {
    form.post(route('menabung.store'));
};
</script>

<template>
    <Head title="Menabung" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Menabung</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-md">
                    <div v-if="tabungans.length === 0" class="py-6 text-center text-gray-500">
                        Semua tabungan sudah tercapai, atau belum ada tabungan.
                        <Link :href="route('tabungan.create')" class="mt-2 block text-indigo-600 hover:underline">Buat tabungan baru</Link>
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-5">
                        <div>
                            <InputLabel for="tabungan_id" value="Simpan ke Tujuan Tabungan" />
                            <select
                                id="tabungan_id"
                                v-model="form.tabungan_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="" disabled>-- Pilih Tabungan --</option>
                                <option v-for="t in tabungans" :key="t.id" :value="t.id">{{ t.judul }}</option>
                            </select>
                            <InputError :message="form.errors.tabungan_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="nominal" value="Nominal (Rp)" />
                            <TextInput id="nominal" v-model="form.nominal" type="number" min="1" class="mt-1 block w-full" placeholder="100000" />
                            <InputError :message="form.errors.nominal" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="tanggal" value="Tanggal Menabung" />
                            <TextInput id="tanggal" v-model="form.tanggal" type="date" class="mt-1 block w-full" />
                            <InputError :message="form.errors.tanggal" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <PrimaryButton :disabled="form.processing">Simpan</PrimaryButton>
                            <Link :href="route('home')" class="text-sm text-gray-500 hover:underline">Batal</Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
