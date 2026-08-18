<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-b from-emerald-50 via-white to-white px-4 py-10">
        <Link href="/" class="mb-8 flex flex-col items-center">
            <span class="text-2xl font-extrabold tracking-tight text-emerald-700">Rencana<span class="text-gray-800">Tabungan</span></span>
        </Link>

        <div class="w-full overflow-hidden rounded-2xl bg-white px-6 py-7 shadow-xl shadow-emerald-100/60 sm:max-w-md">
            <slot />
        </div>
    </div>
</template>
