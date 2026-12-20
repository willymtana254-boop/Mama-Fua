<?php
namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    //Prices start at 0 (hidden from clients)until you set them in /admin/services
    public function run(): void
    {
        foreach (['Standard Basket','Heavy Load (duvets,blankets)','Washing + Ironing','House Cleaning Add-on'] as $name) {
            Service::firstOrCreate(['name'=> $name],['price'=> 0]);
        }
    }
}