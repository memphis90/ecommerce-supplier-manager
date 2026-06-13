<script setup lang="ts">
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend,
} from 'chart.js';
import { Bar, Doughnut } from 'vue-chartjs';
import { dashboard } from '@/routes';

ChartJS.register(CategoryScale, LinearScale, BarElement, ArcElement, Title, Tooltip, Legend);

interface Stats {
    total_products: number;
    total_suppliers: number;
    products_without_supplier: number;
    products_with_alternative: number;
}

interface SupplierCost {
    name: string;
    avg_cost: number;
    products_count: number;
}

interface CategoryCount {
    category: string;
    count: number;
}

const props = defineProps<{
    stats: Stats;
    supplierCosts: SupplierCost[];
    productsByCategory: CategoryCount[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

const PALETTE = [
    'rgba(99,102,241,0.8)',
    'rgba(34,197,94,0.8)',
    'rgba(251,191,36,0.8)',
    'rgba(239,68,68,0.8)',
    'rgba(20,184,166,0.8)',
    'rgba(168,85,247,0.8)',
    'rgba(249,115,22,0.8)',
];

const barData = computed(() => ({
    labels: props.supplierCosts.map((s) => s.name),
    datasets: [
        {
            label: 'Costo medio (€)',
            data: props.supplierCosts.map((s) => s.avg_cost),
            backgroundColor: 'rgba(99,102,241,0.75)',
            borderColor: 'rgba(99,102,241,1)',
            borderWidth: 1,
            borderRadius: 4,
        },
    ],
}));

const barOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        title: { display: false },
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: { callback: (v: number) => `€ ${v}` },
        },
    },
};

const doughnutData = computed(() => ({
    labels: props.productsByCategory.map((c) => c.category),
    datasets: [
        {
            data: props.productsByCategory.map((c) => c.count),
            backgroundColor: PALETTE.slice(0, props.productsByCategory.length),
            borderWidth: 2,
        },
    ],
}));

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'right' as const },
    },
};

const statCards = computed(() => [
    {
        label: 'Prodotti totali',
        value: props.stats.total_products,
        color: 'text-indigo-600 dark:text-indigo-400',
    },
    {
        label: 'Fornitori attivi',
        value: props.stats.total_suppliers,
        color: 'text-green-600 dark:text-green-400',
    },
    {
        label: 'Senza fornitore',
        value: props.stats.products_without_supplier,
        color: 'text-red-600 dark:text-red-400',
    },
    {
        label: 'Con alternativa',
        value: props.stats.products_with_alternative,
        color: 'text-amber-600 dark:text-amber-400',
    },
]);

const topProductsPlaceholder = [
    { rank: 1, name: 'Prodotto A', category: '—', revenue: '—' },
    { rank: 2, name: 'Prodotto B', category: '—', revenue: '—' },
    { rank: 3, name: 'Prodotto C', category: '—', revenue: '—' },
    { rank: 4, name: 'Prodotto D', category: '—', revenue: '—' },
    { rank: 5, name: 'Prodotto E', category: '—', revenue: '—' },
];
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4">

        <!-- Stat cards -->
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <div
                v-for="card in statCards"
                :key="card.label"
                class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <p class="text-xs font-medium text-muted-foreground">{{ card.label }}</p>
                <p :class="card.color" class="mt-1 text-3xl font-bold">{{ card.value }}</p>
            </div>
        </div>

        <!-- Grafici -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <!-- Bar: costo medio per fornitore -->
            <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                <h2 class="mb-4 text-sm font-semibold">Costo medio per fornitore</h2>
                <div class="h-56">
                    <Bar :data="barData" :options="barOptions" />
                </div>
            </div>

            <!-- Doughnut: prodotti per categoria -->
            <div class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                <h2 class="mb-4 text-sm font-semibold">Prodotti per categoria</h2>
                <div class="h-56">
                    <Doughnut :data="doughnutData" :options="doughnutOptions" />
                </div>
            </div>
        </div>

        <!-- Placeholder top prodotti -->
        <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
            <div class="flex items-center justify-between border-b border-sidebar-border/70 px-6 py-4 dark:border-sidebar-border">
                <h2 class="text-sm font-semibold">Prodotti più venduti</h2>
                <span class="rounded-full bg-muted px-2 py-0.5 text-xs text-muted-foreground">placeholder</span>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">#</th>
                        <th class="px-4 py-3 text-left font-medium">Prodotto</th>
                        <th class="px-4 py-3 text-left font-medium">Categoria</th>
                        <th class="px-4 py-3 text-right font-medium">Ricavo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="row in topProductsPlaceholder"
                        :key="row.rank"
                        class="border-t border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <td class="px-4 py-3 text-muted-foreground">{{ row.rank }}</td>
                        <td class="px-4 py-3">
                            <div class="h-3 w-32 animate-pulse rounded bg-muted" />
                        </td>
                        <td class="px-4 py-3">
                            <div class="h-3 w-20 animate-pulse rounded bg-muted" />
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="ml-auto h-3 w-16 animate-pulse rounded bg-muted" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
