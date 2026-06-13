<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder{
    public function run(){

        // 1) CASO RICHIESTO: esaurito / qty 10 economico / qty 20 caro.
        //    Attuale = il piu' caro (Bianchi, 20 pz) -> alternativa = Lombardi (10 pz, piu' economico).
        $trapano = Product::create([
            'sku'                 => 'BRC-TRAP-18V',
            'name'                => 'Trapano a percussione 18V',
            'category'            => 'Elettroutensili',
            'sale_price'          => 89.90,
            'current_supplier_id' => 3,
        ]);
        $trapano->suppliers()->attach([
            1    => ['quantity' => 0,  'cost' => 41.00], // esaurito
            2 => ['quantity' => 10, 'cost' => 42.00], // economico
            3  => ['quantity' => 20, 'cost' => 48.50], // caro (attuale)
        ]);

        // 2) PAREGGIO DI PREZZO -> vince la quantita' maggiore.
        $bit = Product::create([
            'sku'                 => 'BRC-BIT-40',
            'name'                => 'Set 40 punte e inserti',
            'category'            => 'Accessori',
            'sale_price'          => 29.90,
            'current_supplier_id' => 1,
        ]);
        $bit->suppliers()->attach([
            1    => ['quantity' => 15, 'cost' => 18.00], // attuale
            2 => ['quantity' => 0,  'cost' => 17.50], // esaurito (scartato anche se piu' economico)
            3  => ['quantity' => 30, 'cost' => 18.00], // stesso prezzo, piu' scorte -> migliore
        ]);

        // 3) L'ATTUALE E' GIA' IL PIU' CONVENIENTE -> l'alternativa esiste ma costa di piu'.
        $martello = Product::create([
            'sku'                 => 'BRC-MART-500',
            'name'                => 'Martello da carpentiere 500g',
            'category'            => 'Utensili a mano',
            'sale_price'          => 16.50,
            'current_supplier_id' => 2,
        ]);
        $martello->suppliers()->attach([
             1  => ['quantity' => 5, 'cost' => 9.90],
             2  => ['quantity' => 8, 'cost' => 8.50], // attuale, gia' il migliore
             3  => ['quantity' => 0, 'cost' => 8.20], // esaurito (sarebbe il piu' economico)
        ]);

        // 4) TUTTE LE ALTERNATIVE ESAURITE -> nessuna alternativa.
        $metro = Product::create([
            'sku'                 => 'BRC-METR-5M',
            'name'                => 'Metro a nastro 5m',
            'category'            => 'Misurazione',
            'sale_price'          => 7.90,
            'current_supplier_id' => 3,
        ]);
        $metro->suppliers()->attach([
             1  => ['quantity' => 0,  'cost' => 3.90], // esaurito
             2  => ['quantity' => 0,  'cost' => 4.00], // esaurito
             3  => ['quantity' => 12, 'cost' => 4.20], // attuale (unico disponibile)
        ]);

        // 5) VINCITORE NETTO SUL PREZZO.
        $cassetta = Product::create([
            'sku'                 => 'BRC-CASS-22',
            'name'                => 'Cassetta attrezzi 22"',
            'category'            => 'Organizzazione',
            'sale_price'          => 39.90,
            'current_supplier_id' => 1,
        ]);
        $cassetta->suppliers()->attach([
             1 => ['quantity' => 20, 'cost' => 24.00], // attuale (caro)
             2 => ['quantity' => 10, 'cost' => 22.50],
             3 => ['quantity' => 6,  'cost' => 21.00], // piu' economico -> migliore
        ]);

    }
}
