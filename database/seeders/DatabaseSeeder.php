<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Category,Menu,Promo,EventPackage};
class DatabaseSeeder extends Seeder { public function run(): void {
 User::updateOrCreate(['email'=>'admin@uptown.test'],['name'=>'Administrator Uptown','phone'=>'081234567890','password'=>Hash::make('password'),'role'=>'admin','segment'=>'umum','member_level'=>'Platinum','points'=>500]);
 User::updateOrCreate(['email'=>'member@uptown.test'],['name'=>'Bagas Saputra','phone'=>'081234567891','password'=>Hash::make('password'),'role'=>'customer','segment'=>'mahasiswa','member_level'=>'Silver','points'=>20]);
 $items=['Coffee','Non-Coffee','Juice','Makanan','Camilan','Dessert'];$cats=[];foreach($items as $name)$cats[$name]=Category::firstOrCreate(['name'=>$name]);
 $menus=[['Coffee','Kopi Tubruk','Kopi hitam klasik pilihan',8000,'photo- coffee',true],['Coffee','Americano','Espresso dengan air',15000,'coffee',false],['Coffee','Kopi Susu Uptown','Espresso, susu, dan gula aren',18000,'coffee',true],['Coffee','Cafe Latte','Espresso dengan steamed milk',22000,'coffee',false],['Non-Coffee','Matcha Latte','Matcha creamy premium',22000,'matcha',false],['Juice','Jus Alpukat','Alpukat segar pilihan',18000,'juice',false],['Makanan','Nasi Goreng Uptown','Nasi goreng spesial',22000,'food',true],['Camilan','French Fries','Kentang goreng renyah',15000,'fries',false],['Dessert','Cheesecake','Cheesecake lembut',25000,'cake',true],['Dessert','Banana Toast','Roti panggang pisang',18000,'toast',false]];
 foreach($menus as $m) Menu::firstOrCreate(['name'=>$m[1]],['category_id'=>$cats[$m[0]]->id,'description'=>$m[2],'price'=>$m[3],'image'=>null,'is_bestseller'=>$m[5],'is_active'=>true]);
 foreach([['HEMATNUGAS','Paket Hemat Nugas',10,50000,'mahasiswa'],['BUKBER2026','Early Bird Bukber',15000,100000,'semua'],['WELCOME20','Welcome Member',20,0,'semua']] as $p) Promo::firstOrCreate(['code'=>$p[0]],['title'=>$p[1],'discount_type'=>$p[2]===20?'percent':'fixed','discount_value'=>$p[2],'min_purchase'=>$p[3],'target_segment'=>$p[4],'min_level'=>'Silver','valid_until'=>now()->addMonths(2),'is_active'=>true]);
 foreach([['Buka Bersama',80000,20],['Ulang Tahun',85000,15],['Komunitas & Meeting',75000,10],['Pameran & Exhibition',100000,25],['Malam Tahun Baru',120000,30]] as $p) EventPackage::firstOrCreate(['name'=>$p[0]],['includes'=>['Ruang privat','Sound system','Dekorasi standar','Layanan staf'],'price_per_pax'=>$p[1],'min_pax'=>$p[2],'max_pax'=>100,'duration_hours'=>3,'is_active'=>true]);
}}
