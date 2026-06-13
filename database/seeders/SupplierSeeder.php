<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;


class SupplierSeeder extends Seeder
{
    public function run(){

        $rossi = Supplier::create([
            'name'       => 'Ferramenta Rossi S.r.l.',
            'vat_number' => 'IT01234567890',
            'email'      => 'ordini@ferramentarossi.it',
            'phone'      => '+39 02 1234567',
        ]);

        $lombardi = Supplier::create([
            'name'       => 'Brico Lombardi',
            'vat_number' => 'IT09876543210',
            'email'      => 'acquisti@bricolombardi.it',
            'phone'      => '+39 035 998877',
        ]);

        $bianchi = Supplier::create([
            'name'       => 'Utensili Bianchi',
            'vat_number' => 'IT05556667778',
            'email'      => 'info@utensilibianchi.it',
            'phone'      => '+39 011 445566',
        ]);
    }
}
