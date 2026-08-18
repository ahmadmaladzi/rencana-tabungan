<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TabunganCard from '@/Components/TabunganCard.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    tabungans: Array,
});

const handleEdit = (tabungan) => {
    router.get(route('tabungan.edit', tabungan.id));
};

const handleDelete = (tabungan) => {
    if (confirm(`Hapus tabungan "${tabungan.judul}"? Data menabung terkait juga akan terhapus.`)) {
        router.delete(route('tabungan.destroy', tabungan.id));
    }
};
</script>

<template>
    <Head title="Kelola Tabungan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Kelola Tabungan</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-6 flex justify-end">
                    <Link
                        :href="route('tabungan.create')"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700"
                    >
                        + Buat Tabungan
                    </Link>
                </div>

                <div v-if="tabungans.length === 0" class="rounded-2xl border-2 border-dashed border-gray-200 py-16 text-center text-gray-500">
                    Belum ada tabungan.
                </div>

                <div v-else class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <TabunganCard
                        v-for="t in tabungans"
                        :key="t.id"
                        :tabungan="t"
                        :show-actions="true"
                        @edit="handleEdit"
                        @delete="handleDelete"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
