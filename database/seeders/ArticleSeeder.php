<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

final class ArticleSeeder extends Seeder
{
    use Concerns\Upserts;

    public function run(): void
    {
        $now = now();
        $img = ['https://lh3.googleusercontent.com/aida-public/AB6AXuBoWl23D0ymm7WcSdwGLp0VCSGQVbuz78e9b5Uy-YV-6P7JjAZDsrfp7Lj2MG4OMbffi-0RBbaHLJG3kGHbicC2nLjIhPx0iTRvds9Vg4oFluiwV3NZsQ0OT7EcNiIXDMf9a_ei6F01HMk-2YT_-5mgBqNtrOa_MgymltWGlfPGwwsvA7SWpkZhMMdm5aIvTKEK9Mv0o8lngrz0V-wObrXcjGgx5v3cZGMn_ehGKw'];
        $articles=[['rahasia-ornamen-parang-barong','Menyingkap Rahasia Ornamen Parang Barong: Simbol Keteguhan Ombak Selatan & Spirit Kepemimpinan Jawa','Filosofi Motif Sakral',7,true],['perbedaan-batik-tulis-canting-vs-cap','Perbedaan Mendasar Batik Tulis Canting vs Batik Cap: 5 Cara Membedakan di Lapangan','Teknik & Proses Canting',6,false],['buah-lerak-sahabat-sutra-soga','Mengapa Buah Lerak Adalah Sahabat Terbaik Sutra & Pewarna Soga Alami?','Panduan Perawatan Wastra',5,false],['jejak-motif-sekar-jagad','Jejak Motif Sekar Jagad: Peta Keberagaman Nusantara dalam Selembar Kain','Filosofi Motif Sakral',6,false],['evolusi-kebaya-kutubaru','Evolusi Kebaya Kutubaru & Padu Padan Jarik di Era Modern','Kisah Dinasti Singhasari',5,false],['mengenal-nglorod','Mengenal Nglorod: Fase Pelepasan Lilin Malam dalam Suhu Air Mendidih','Teknik & Proses Canting',4,false],['misteri-ken-dedes','Misteri Ken Dedes & Kemegahan Pola Geometris Candi Singhasari','Kisah Dinasti Singhasari',7,false],['kamus-wastra-soga','Kamus Istilah Batik: Dari Soga hingga Mori Primisima','Kamus Istilah Batik',4,false]];
        foreach($articles as [$slug,$title,$cat,$mins,$featured]) $this->upsert('articles',['slug'=>$slug],['title'=>$title,'category'=>$cat,'excerpt'=>'Catatan kuratorial tentang wastra, sejarah, dan ketekunan tangan.','body'=>"<h2>Warisan yang dirawat perlahan</h2><p>Setiap helai wastra menyimpan ingatan, doa, dan kerja tangan yang teliti.</p><blockquote>Prasaja lan luhur: sederhana dalam sikap, luhur dalam karya.</blockquote><p>Di atelier Ayu Singhasari, pengetahuan diteruskan melalui praktik dan penghormatan pada alam.</p>",'author'=>'Dra. Ayu Kartika Ningrum','author_role'=>'Kurator Utama & Peneliti Tekstil Singhasari','image'=>$img[0],'read_minutes'=>$mins,'featured'=>$featured,'published_at'=>$now->copy()->subDays($mins),'updated_at'=>$now,'created_at'=>$now]);
    }
}
