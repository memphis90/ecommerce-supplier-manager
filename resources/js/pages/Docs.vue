<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineProps<{
    html: string;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Documentazione', href: '/docs' },
        ],
    },
});
</script>

<template>
    <Head title="Documentazione" />

    <div class="flex h-full flex-1 flex-col p-4">
        <div class="rounded-xl border border-sidebar-border/70 p-8 dark:border-sidebar-border">
            <!-- eslint-disable-next-line vue/no-v-html -->
            <div class="prose prose-neutral max-w-none dark:prose-invert" v-html="html" />
        </div>
    </div>
</template>
