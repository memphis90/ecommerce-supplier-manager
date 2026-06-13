<script setup lang="ts">
import { Head, router, useForm, setLayoutProps } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import ProductController from '@/actions/App/Http/Controllers/ProductController';
import SupplierController from '@/actions/App/Http/Controllers/SupplierController';

interface PivotSupplier {
    id: number;
    name: string;
    email: string;
    pivot: {
        quantity: number;
        cost: number;
    };
}

interface Product {
    id: number;
    sku: string;
    name: string;
    category: string;
    sale_price: string;
    current_supplier_id: number | null;
    suppliers: PivotSupplier[];
}

const props = defineProps<{
    product: Product;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Prodotti', href: ProductController.index() },
        { title: props.product.name, href: ProductController.show(props.product.id) },
    ],
});

const form = useForm({
    name: props.product.name,
    category: props.product.category,
    sale_price: props.product.sale_price,
});

function submitUpdate() {
    form.put(ProductController.update(props.product.id).url);
}

async function detachSupplier(supplier: PivotSupplier) {
    const result = await Swal.fire({
        title: 'Rimuovere fornitore?',
        text: `Scollegare ${supplier.name} da questo prodotto?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Rimuovi',
        cancelButtonText: 'Annulla',
        confirmButtonColor: '#ef4444',
    });

    if (!result.isConfirmed) {
        return;
    }

    router.delete(ProductController.detachSupplier(props.product.id, supplier.id).url);
}
</script>

<template>
    <Head :title="product.name" />

    <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-4">

        <!-- Form prodotto -->
        <div class="rounded-xl border border-sidebar-border/70 p-6 dark:border-sidebar-border">
            <h2 class="mb-4 text-sm font-semibold">Dati prodotto</h2>
            <form class="grid grid-cols-1 gap-4 sm:grid-cols-2" @submit.prevent="submitUpdate">
                <div>
                    <label class="mb-1 block text-xs font-medium text-muted-foreground">SKU</label>
                    <input
                        :value="product.sku"
                        disabled
                        class="w-full rounded-md border bg-muted px-3 py-2 text-sm text-muted-foreground"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-muted-foreground">Nome</label>
                    <input
                        v-model="form.name"
                        class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-muted-foreground">Categoria</label>
                    <input
                        v-model="form.category"
                        class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                    />
                    <p v-if="form.errors.category" class="mt-1 text-xs text-red-500">{{ form.errors.category }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-muted-foreground">Prezzo vendita (€)</label>
                    <input
                        v-model="form.sale_price"
                        type="number"
                        step="0.01"
                        min="0"
                        class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                    />
                    <p v-if="form.errors.sale_price" class="mt-1 text-xs text-red-500">{{ form.errors.sale_price }}</p>
                </div>
                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Salvataggio...' : 'Salva' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista fornitori collegati -->
        <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
            <div class="border-b border-sidebar-border/70 px-6 py-4 dark:border-sidebar-border">
                <h2 class="text-sm font-semibold">Fornitori collegati</h2>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Fornitore</th>
                        <th class="px-4 py-3 text-left font-medium">Email</th>
                        <th class="px-4 py-3 text-right font-medium">Costo (€)</th>
                        <th class="px-4 py-3 text-right font-medium">Qty</th>
                        <th class="px-4 py-3 text-left font-medium">Attuale</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="supplier in product.suppliers"
                        :key="supplier.id"
                        class="border-t border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <td class="px-4 py-3 font-medium">{{ supplier.name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ supplier.email }}</td>
                        <td class="px-4 py-3 text-right">{{ supplier.pivot.cost }}</td>
                        <td class="px-4 py-3 text-right">{{ supplier.pivot.quantity }}</td>
                        <td class="px-4 py-3">
                            <span
                                v-if="supplier.id === product.current_supplier_id"
                                class="rounded-full bg-primary/10 px-2 py-0.5 text-xs font-medium text-primary"
                            >
                                Sì
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button
                                class="text-xs text-red-500 hover:underline"
                                @click="detachSupplier(supplier)"
                            >
                                Rimuovi
                            </button>
                        </td>
                    </tr>
                    <tr v-if="product.suppliers.length === 0">
                        <td colspan="6" class="px-4 py-6 text-center text-muted-foreground">
                            Nessun fornitore collegato.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
