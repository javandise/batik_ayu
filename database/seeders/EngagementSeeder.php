<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class EngagementSeeder extends Seeder
{
    use Concerns\Upserts;

    public function run(): void
    {
        $now = now();
        $user = (int) DB::table('users')->where('email','pelanggan@batikayu.id')->value('id');
        $slugs = DB::table('products')->orderBy('id')->pluck('slug')->all();
        foreach([['alamat@contoh.id','Sari Wulandari','Malang',5,'Warna soga sangat dalam, kain terasa jatuh dan halus.'],['kolektor@contoh.id','Bima Santoso','Surakarta',4,'Detail canting rapi, pengemasan aman dan elegan.'],['wastra@contoh.id','Nadia Prameswari','Jakarta',5,'Kemeja nyaman dipakai, motifnya berkarakter.']] as $i=>$r){$pid=DB::table('products')->where('slug',$slugs[$i] ?? 'kemeja-sutra-parang-barong')->value('id')??DB::table('products')->where('slug','kemeja-sutra-parang-barong')->value('id');$this->upsert('reviews',['product_id'=>$pid,'author_name'=>$r[1]],['user_id'=>$user,'city'=>$r[2],'rating'=>$r[3],'body'=>$r[4],'is_published'=>true,'created_at'=>$now,'updated_at'=>$now]);} foreach([['BA-2026-0001','selesai',1800000,50000,1850000,'JNE Express Reguler',null],['BA-2026-0002','dikirim',2450000,35000,2485000,'SiCepat BEST Next Day','SCP123456789'],['BA-2026-0003','menunggu_pembayaran',875000,25000,900000,'Paxel Wastra Handling',null]] as $o){$id=$this->upsert('orders',['number'=>$o[0]],['user_id'=>$user,'customer_name'=>'Raka Pratama','email'=>'pelanggan@batikayu.id','phone'=>'081234567890','shipping_address'=>'Jl. Candi Singhasari No. 12','shipping_city'=>'Malang','shipping_postal_code'=>'65153','courier'=>$o[5],'shipping_cost'=>$o[3],'subtotal'=>$o[2],'total'=>$o[4],'status'=>$o[1],'tracking_number'=>$o[6],'paid_at'=>$o[1]==='menunggu_pembayaran'?null:$now,'shipped_at'=>$o[1]==='dikirim'?$now:null,'created_at'=>$now,'updated_at'=>$now]);$p=DB::table('products')->first();$this->upsert('order_items',['order_id'=>$id,'product_id'=>$p->id],['product_name'=>$p->name,'variant'=>'M','quantity'=>1,'unit_price'=>$o[2],'subtotal'=>$o[2],'created_at'=>$now,'updated_at'=>$now]);} foreach([['12 November 2026','10:00','baru'],['20 November 2026','13:00','dikonfirmasi'],['5 October 2026','14:00','selesai']] as [$d,$t,$s])$this->upsert('reservations',['email'=>'pelanggan@batikayu.id','visit_date'=>date('Y-m-d',strtotime($d))],['user_id'=>$user,'name'=>'Raka Pratama','phone'=>'081234567890','visit_time'=>$t,'guests'=>2,'message'=>'Kunjungan kuratorial ke galeri.','status'=>$s,'created_at'=>$now,'updated_at'=>$now]); foreach(['sahabat@batikayu.id','kolektor@batikayu.id','warta@batikayu.id'] as $e)$this->upsert('newsletters',['email'=>$e],['created_at'=>$now,'updated_at'=>$now]);
    }
}
