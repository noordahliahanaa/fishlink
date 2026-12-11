<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Original Laravel test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // FishLink sample products
        $items = [
            ['Ikan Siakap','Seafood',18,24,'kg','Kuala Kedah, Kedah','Siakap segar hasil tangkapan tempatan.','🐟',true,'Pak Din Seafood'],
            ['Udang Harimau','Prawn',32,12,'kg','Kuala Perlis, Perlis','Udang harimau segar, saiz besar.','🦐',true,'Laut Biru Enterprise'],
            ['Ikan Kembung','Seafood',12,0,'kg','Yan, Kedah','Ikan kembung tempatan.','🐠',false,'Nelayan Muda'],
            ['Sotong Segar','Shellfish',25,8,'kg','Kuala Kedah, Kedah','Sotong segar dengan tekstur lembut.','🦑',true,'Pak Din Seafood'],
            ['Ketam Nipah','Crab',38,6,'kg','Kangar, Perlis','Ketam nipah hidup, tertakluk kepada stok.','🦀',true,'Pantai Utara Fresh'],
            ['Ikan Merah','Seafood',29,10,'kg','Langkawi, Kedah','Ikan merah segar daripada nelayan tempatan.','🐟',false,'Langkawi Fisher'],
        ];

        foreach ($items as [$name,$category,$price,$stock,$unit,$location,$description,$emoji,$delivery,$seller]) {
            Product::updateOrCreate(
                ['name' => $name, 'seller_name' => $seller],
                compact('name','category','price','stock','unit','location','description','emoji') + ['delivery_available' => $delivery]
            );
        }
    }
}
