<script setup lang="ts">
import { Head, router, useForm, setLayoutProps } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import SupplierController from '@/actions/App/Http/Controllers/SupplierController';

interface PivotProduct {
    id: number;
    sku: string;
    name: string;
    category: string;
    pivot: {
        quantity: number;
        cost: number;
    };
}

interface AvailableProduct {
    id: number;
    name: string;
    sku: string;
}

interface Supplier {
    id: number;
    name: string;
    vat_number: string;
    email: string;
    phone: string;
    active: boolean;
    products: PivotProduct[];
}

const props = defineProps<{
    supplier: Supplier;
    availableProducts: AvailableProduct[];
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Fornitori', href: SupplierController.index() },
        { title: props.supplier.name, href: SupplierController.show(props.supplier.id) },
    ],
});

const addForm = useForm({
    product_id: '',
    quantity: '',
    cost: '',
});

function attachProduct() {
    addForm.post(SupplierController.attachProduct(props.supplier.id).url, {
        onSuccess: () => addForm.reset(),
    });
}

async function detachProduct(product: PivotProduct) {
    const result = await Swal.fire({
        title: 'Rimuovere prodotto?',
        text: `Scollegare ${product.name} da questo fornitore?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Rimuovi',
        cancelButtonText: 'Annulla',
        confirmButtonColor: '#ef4444',
    });

    if (!result.isConfirmed) {
        return;
    }

    router.delete(SupplierController.detachProduct(props.supplier.id, product.id).url);
}
</script>

<template>
    <Head :title="supplier.name" />

    <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-4">

        <!-- Dettagli fornitore -->
        <div class="rounded-xl border border-sidebar-border/70 p-6 dark:border-sidebar-border">
            <h2 class="mb-4 text-sm font-semibold">Dettagli fornitore</h2>
            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">Ragione sociale</dt>
                    <dd class="mt-1 text-sm font-medium">{{ supplier.name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">P.IVA</dt>
                    <dd class="mt-1 text-sm">{{ supplier.vat_number }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">Email</dt>
                    <dd class="mt-1 text-sm">{{ supplier.email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">Telefono</dt>
                    <dd class="mt-1 text-sm">{{ supplier.phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">Stato</dt>
                    <dd class="mt-1">
                        <span
                            :class="supplier.active
                                ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'"
                            class="rounded-full px-2 py-0.5 text-xs font-medium"
                        >
                            {{ supplier.active ? 'Attivo' : 'Inattivo' }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Lista prodotti collegati -->
        <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
            <div class="border-b border-sidebar-border/70 px-6 py-4 dark:border-sidebar-border">
                <h2 class="text-sm font-semibold">Prodotti collegati</h2>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">SKU</th>
                        <th class="px-4 py-3 text-left font-medium">Prodotto</th>
                        <th class="px-4 py-3 text-left font-medium">Categoria</th>
                        <th class="px-4 py-3 text-right font-medium">Costo (€)</th>
                        <th class="px-4 py-3 text-right font-medium">Qty</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="product in supplier.products"
                        :key="product.id"
                        class="border-t border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <td class="px-4 py-3 font-mono text-xs text-muted-foreground">{{ product.sku }}</td>
                        <td class="px-4 py-3 font-medium">{{ product.name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ product.category }}</td>
                        <td class="px-4 py-3 text-right">{{ product.pivot.cost }}</td>
                        <td class="px-4 py-3 text-right">{{ product.pivot.quantity }}</td>
                        <td class="px-4 py-3 text-right">
                            <button
                                class="text-xs text-red-500 hover:underline"
                                @click="detachProduct(product)"
                            >
                                Rimuovi
                            </button>
                        </td>
                    </tr>
                    <tr v-if="supplier.products.length === 0">
                        <td colspan="6" class="px-4 py-6 text-center text-muted-foreground">
                            Nessun prodotto collegato.
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Form aggiungi prodotto -->
            <div class="border-t border-sidebar-border/70 p-4 dark:border-sidebar-border">
                <h3 class="mb-3 text-xs font-semibold text-muted-foreground uppercase tracking-wide">Aggiungi prodotto</h3>
                <form class="flex flex-wrap items-end gap-3" @submit.prevent="attachProduct">
                    <div class="flex-1 min-w-40">
                        <label class="mb-1 block text-xs font-medium text-muted-foreground">Prodotto</label>
                        <select
                            v-model="addForm.product_id"
                            class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                            <option value="" disabled>Seleziona...</option>
                            <option
                                v-for="p in availableProducts"
                                :key="p.id"
                                :value="p.id"
                            >
                                {{ p.sku }} — {{ p.name }}
                            </option>
                        </select>
                        <p v-if="addForm.errors.product_id" class="mt-1 text-xs text-red-500">{{ addForm.errors.product_id }}</p>
                    </div>
                    <div class="w-28">
                        <label class="mb-1 block text-xs font-medium text-muted-foreground">Qty</label>
                        <input
                            v-model="addForm.quantity"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                        />
                        <p v-if="addForm.errors.quantity" class="mt-1 text-xs text-red-500">{{ addForm.errors.quantity }}</p>
                    </div>
                    <div class="w-28">
                        <label class="mb-1 block text-xs font-medium text-muted-foreground">Costo (€)</label>
                        <input
                            v-model="addForm.cost"
                            type="number"
                            step="0.01"
                            min="0"
                            placeholder="0.00"
                            class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                        />
                        <p v-if="addForm.errors.cost" class="mt-1 text-xs text-red-500">{{ addForm.errors.cost }}</p>
                    </div>
                    <button
                        type="submit"
                        :disabled="addForm.processing"
                        class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
                    >
                        Aggiungi
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
