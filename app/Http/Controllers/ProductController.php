<?php

namespace App\Http\Controllers;

use App\Facades\ProductFacade;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        $products = ProductFacade::with(['suppliers'])
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) {
                $currentOffer = ProductFacade::currentOffer($product);
                $bestAlternative = ProductFacade::bestAlternative($product);

                return [
                    'id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'category' => $product->category,
                    'sale_price' => $product->sale_price,
                    'current_offer' => $currentOffer ? [
                        'supplier_id' => $currentOffer->id,
                        'supplier_name' => $currentOffer->name,
                        'quantity' => (int) $currentOffer->pivot->quantity,
                        'cost' => (float) $currentOffer->pivot->cost,
                    ] : null,
                    'best_alternative' => $bestAlternative ? [
                        'supplier_id' => $bestAlternative->id,
                        'supplier_name' => $bestAlternative->name,
                        'quantity' => (int) $bestAlternative->pivot->quantity,
                        'cost' => (float) $bestAlternative->pivot->cost,
                    ] : null,
                ];
            });

        return Inertia::render('products/Index', [
            'products' => $products,
        ]);
    }

    public function show(Product $product): Response
    {
        $product->load(['suppliers']);

        return Inertia::render('products/Show', [
            'product' => $product,
        ]);
    }

    public function update(Product $product, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'sale_price' => ['required', 'numeric', 'min:0'],
        ]);

        $product->update($validated);

        return back();
    }

    public function switchSupplier(Product $product, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
        ]);

        $product->update(['current_supplier_id' => $validated['supplier_id']]);

        return back();
    }

    public function detachSupplier(Product $product, Supplier $supplier): RedirectResponse
    {
        $product->suppliers()->detach($supplier);

        if ($product->current_supplier_id === $supplier->id) {
            $product->update(['current_supplier_id' => null]);
        }

        return back();
    }
}
