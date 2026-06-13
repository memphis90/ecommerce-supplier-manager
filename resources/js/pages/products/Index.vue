<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import ProductController from '@/actions/App/Http/Controllers/ProductController';

interface OfferInfo {
    supplier_id: number;
    supplier_name: string;
    quantity: number;
    cost: number;
}

interface Product {
    id: number;
    sku: string;
    name: string;
    category: string;
    sale_price: string;
    current_offer: OfferInfo | null;
    best_alternative: OfferInfo | null;
}

defineProps<{
    products: Product[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Prodotti',
                href: ProductController.index(),
            },
        ],
    },
});

function costDiff(product: Product): number | null {
    if (!product.best_alternative) {
        return null;
    }

    const currentCost = product.current_offer?.cost ?? null;

    if (currentCost === null) {
        return null;
    }

    return product.best_alternative.cost - currentCost;
}

async function switchSupplier(product: Product) {
    if (!product.best_alternative) {
        return;
    }

    const diff = costDiff(product);
    const diffLabel = diff !== null
        ? `Differenza: <strong>${diff > 0 ? '+' : ''}€ ${diff.toFixed(2)}</strong>`
        : '';

    const result = await Swal.fire({
        title: 'Conferma switch fornitore',
        html: `Passare da <strong>${product.current_offer?.supplier_name ?? '—'}</strong> a <strong>${product.best_alternative.supplier_name}</strong>?<br><br>${diffLabel}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Conferma',
        cancelButtonText: 'Annulla',
    });

    if (!result.isConfirmed) {
        return;
    }

    router.patch(ProductController.switchSupplier(product.id).url, {
        supplier_id: product.best_alternative.supplier_id,
    });
}
</script>

<template>
    <Head title="Prodotti" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div class="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">SKU</th>
                        <th class="px-4 py-3 text-left font-medium">Nome</th>
                        <th class="px-4 py-3 text-left font-medium">Categoria</th>
                        <th class="px-4 py-3 text-right font-medium">Prezzo</th>
                        <th class="px-4 py-3 text-left font-medium">Fornitore attuale</th>
                        <th class="px-4 py-3 text-left font-medium">Alternativa</th>
                        <th class="px-4 py-3 text-right font-medium">Δ Costo</th>
                        <th class="px-4 py-3 text-left font-medium">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="product in products"
                        :key="product.id"
                        class="border-t border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <td class="px-4 py-3 font-mono text-xs text-muted-foreground">{{ product.sku }}</td>
                        <td class="px-4 py-3 font-medium">{{ product.name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ product.category }}</td>
                        <td class="px-4 py-3 text-right">€ {{ product.sale_price }}</td>

                        <td class="px-4 py-3">
                            <template v-if="product.current_offer">
                                <div class="font-medium">{{ product.current_offer.supplier_name }}</div>
                                <div class="text-xs text-muted-foreground">
                                    € {{ product.current_offer.cost }} &middot; {{ product.current_offer.quantity }} pz
                                </div>
                            </template>
                            <span v-else class="text-muted-foreground">—</span>
                        </td>

                        <td class="px-4 py-3">
                            <template v-if="product.best_alternative">
                                <div class="font-medium">{{ product.best_alternative.supplier_name }}</div>
                                <div class="text-xs text-muted-foreground">
                                    € {{ product.best_alternative.cost }} &middot; {{ product.best_alternative.quantity }} pz
                                </div>
                            </template>
                            <span v-else class="text-muted-foreground">—</span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <template v-if="costDiff(product) !== null">
                                <span
                                    :class="costDiff(product)! > 0
                                        ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'
                                        : 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'"
                                    class="rounded-full px-2 py-0.5 text-xs font-medium"
                                >
                                    {{ costDiff(product)! > 0 ? '+' : '' }}€ {{ costDiff(product)!.toFixed(2) }}
                                </span>
                            </template>
                            <span v-else class="text-muted-foreground">—</span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <button
                                    v-if="product.best_alternative"
                                    class="rounded-md bg-primary px-3 py-1 text-xs font-medium text-primary-foreground hover:bg-primary/90"
                                    @click="switchSupplier(product)"
                                >
                                    Switch
                                </button>
                                <Link
                                    :href="ProductController.show(product.id)"
                                    class="rounded-md border px-3 py-1 text-xs font-medium hover:bg-muted"
                                >
                                    Dettagli
                                </Link>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
