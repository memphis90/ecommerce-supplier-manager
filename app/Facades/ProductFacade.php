<?php

namespace App\Facades;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\Facade;

/**
 * Gateway statico al model Product.
 *
 */
class ProductFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Product::class;
    }

    /**
     * Offerta del fornitore attuale: il model Supplier con il pivot (qty/costo), o null.
     *
     * Richiede $product->suppliers gia' caricata (eager load) per evitare N+1.
     */
    public static function currentOffer(Product $product): ?Supplier
    {
        if (! $product->current_supplier_id) {
            return null;
        }

        return $product->suppliers->firstWhere('id', $product->current_supplier_id);
    }

    /**
     * Miglior fornitore ALTERNATIVO secondo le regole (prezzo > quantita > esaurito):
     *
     *   1) escluso il fornitore attuale -> vogliamo un'alternativa
     *   2) esauriti (quantity = 0) scartati -> da un fornitore vuoto non si riordina
     *   3) prezzo ASC (criterio primario), poi quantita DESC (spareggio)
     *
     * Ritorna il model Supplier (con pivot) o null se non c'e' alternativa.
     * Richiede $product->suppliers gia' caricata (eager load) per evitare N+1.
     */
    public static function bestAlternative(Product $product): ?Supplier
    {
        $candidati = [];

        foreach ($product->suppliers as $supplier) {
            if ($supplier->id === $product->current_supplier_id) {
                continue;
            }

            if ((int) $supplier->pivot->quantity <= 0) {
                continue;
            }

            $candidati[] = $supplier;
        }

        usort($candidati, fn (Supplier $a, Supplier $b) =>
            [(float) $a->pivot->cost, -(int) $a->pivot->quantity]
            <=> [(float) $b->pivot->cost, -(int) $b->pivot->quantity]
        );

        return $candidati[0] ?? null;
    }

}
