<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

final class CategorySeeder extends Seeder
{
    use Concerns\Upserts;

    public function run(): void
    {
        $now = now();
        $motifs = [
            ['Parang Barong','parang-barong','Garis ombak agung yang mengalir tegas.','Keteguhan, kepemimpinan, dan keberanian menjaga amanah.'], ['Kawung','kawung','Lingkar geometris yang jernih dan seimbang.','Kebijaksanaan, pengendalian diri, dan keadilan.'], ['Sekar Jagad','sekar-jagad','Peta bunga yang merangkum keragaman Nusantara.','Keindahan lahir dari perbedaan yang dirawat.'], ['Sidomukti','sidomukti','Pola sakral yang membawa doa kemuliaan.','Harapan hidup berkecukupan, tenteram, dan bermartabat.'], ['Semen Rama','semen-rama','Ragam hutan, burung, dan tumbuhan dalam harmoni.','Kesetiaan, kesuburan, dan keseimbangan alam.'], ['Truntum','truntum','Bintang-bintang kecil yang tumbuh perlahan.','Cinta yang menuntun dan kasih yang terus bersemi.'],
        ];
        foreach ($motifs as $i => [$name, $slug, $desc, $phil]) $this->upsert('categories', ['slug' => $slug], ['type'=>'motif','name'=>$name,'description'=>$desc,'philosophy'=>$phil,'sort'=>$i+1,'is_active'=>true,'updated_at'=>$now,'created_at'=>$now]);
        foreach ([['Pakaian Pria','pakaian-pria'],['Pakaian Wanita','pakaian-wanita'],['Kain Tradisional & Jarik','kain-tradisional-jarik'],['Mahakarya Keraton','mahakarya-keraton'],['Selendang & Aksesoris','selendang-aksesoris']] as $i => [$n,$s]) $this->upsert('categories',['slug'=>$s],['type'=>'kategori','name'=>$n,'description'=>'Koleksi kurasi '.$n.' dengan jiwa prasaja lan luhur.','sort'=>$i+1,'is_active'=>true,'updated_at'=>$now,'created_at'=>$now]);
        foreach ([['Sutra Alam','sutra-alam'],['Katun Primisima','katun-primisima'],['Katun Primisima ATBM','katun-primisima-atbm'],['Tenun Lurik','tenun-lurik']] as $i => [$n,$s]) $this->upsert('categories',['slug'=>$s],['type'=>'bahan','name'=>$n,'description'=>'Serat pilihan untuk wastra yang nyaman dan berumur panjang.','sort'=>$i+1,'is_active'=>true,'updated_at'=>$now,'created_at'=>$now]);
    }
}
