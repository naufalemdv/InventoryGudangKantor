<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;


class DatabaseSeeder extends Seeder
{
public function run()
{
User::create([ 'name'=>'Admin','email'=>'admin@example.com','password'=>Hash::make('password'),'role'=>'admin']);
User::create([ 'name'=>'Manager','email'=>'manager@example.com','password'=>Hash::make('password'),'role'=>'manager']);


$c1 = Category::create(['name'=>'Kertas']);
$c2 = Category::create(['name'=>'Alat Tulis']);


Item::create(['name'=>'Kertas A4','category_id'=>$c1->id,'stock'=>100,'description'=>'Kertas A4 80gsm']);
Item::create(['name'=>'Pulpen','category_id'=>$c2->id,'stock'=>50,'description'=>'Pulpen hitam']);
}
}