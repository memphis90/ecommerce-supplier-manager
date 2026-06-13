<?php

namespace App\Http\Controllers;

use App\Facades\SupplierFacade;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SupplierController extends Controller
{
    public function index(): Response
    {
        $suppliers = SupplierFacade::withCount('products')
            ->orderBy('name')
            ->get();

        return Inertia::render('suppliers/Index', [
            'suppliers' => $suppliers,
        ]);
    }

    public function show(Supplier $supplier): Response
    {
        $supplier->load(['products']);

        $availableProducts = Product::whereNotIn('id', $supplier->products->pluck('id'))
            ->orderBy('name')
            ->get(['id', 'name', 'sku']);

        return Inertia::render('suppliers/Show', [
            'supplier' => $supplier,
            'availableProducts' => $availableProducts,
        ]);
    }

    public function attachProduct(Supplier $supplier, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'cost' => ['required', 'numeric', 'min:0'],
        ]);

        $supplier->products()->attach($validated['product_id'], [
            'quantity' => $validated['quantity'],
            'cost' => $validated['cost'],
        ]);

        return back();
    }

    public function detachProduct(Supplier $supplier, Product $product): RedirectResponse
    {
        $supplier->products()->detach($product);

        if ($product->current_supplier_id === $supplier->id) {
            $product->update(['current_supplier_id' => null]);
        }

        return back();
    }
}
