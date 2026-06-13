<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import SupplierController from '@/actions/App/Http/Controllers/SupplierController';

interface Supplier {
    id: number;
    name: string;
    vat_number: string;
    email: string;
    phone: string;
    active: boolean;
    products_count: number;
}

defineProps<{
    suppliers: Supplier[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Fornitori',
                href: SupplierController.index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Fornitori" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Nome</th>
                        <th class="px-4 py-3 text-left font-medium">P.IVA</th>
                        <th class="px-4 py-3 text-left font-medium">Email</th>
                        <th class="px-4 py-3 text-left font-medium">Telefono</th>
                        <th class="px-4 py-3 text-left font-medium">Prodotti</th>
                        <th class="px-4 py-3 text-left font-medium">Attivo</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="supplier in suppliers"
                        :key="supplier.id"
                        class="border-t border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <td class="px-4 py-3 font-medium">{{ supplier.name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ supplier.vat_number }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ supplier.email }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ supplier.phone }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ supplier.products_count }}</td>
                        <td class="px-4 py-3">
                            <span
                                :class="supplier.active
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                    : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'"
                                class="rounded-full px-2 py-0.5 text-xs font-medium"
                            >
                                {{ supplier.active ? 'Sì' : 'No' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <Link
                                :href="SupplierController.show(supplier.id)"
                                class="rounded-md border px-3 py-1 text-xs font-medium hover:bg-muted"
                            >
                                Dettagli
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
