<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $stats = [
            'total_products' => Product::count(),
            'total_suppliers' => Supplier::where('active', true)->count(),
            'products_without_supplier' => Product::whereNull('current_supplier_id')->count(),
            'products_with_alternative' => DB::table('product_supplier')
                ->select('product_id')
                ->where('quantity', '>', 0)
                ->groupBy('product_id')
                ->havingRaw('count(*) > 1')
                ->get()
                ->count(),
        ];

        $supplierCosts = Supplier::with('products')
            ->where('active', true)
            ->get()
            ->map(fn (Supplier $s) => [
                'name' => $s->name,
                'avg_cost' => round((float) $s->products->avg('pivot.cost'), 2),
                'products_count' => $s->products->count(),
            ])
            ->filter(fn (array $s) => $s['products_count'] > 0)
            ->values();

        $productsByCategory = Product::selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->orderByDesc('count')
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'supplierCosts' => $supplierCosts,
            'productsByCategory' => $productsByCategory,
        ]);
    }
}
