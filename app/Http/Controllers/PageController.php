<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Show the public home page of the store.
     */
    public function home(): View
    {
        $store = [
            'address' => 'Pasar Besar Malang, Kota Malang, Jawa Timur',
            'hours' => 'Senin – Sabtu: 08.00 – 16.00 WIB',
            'phone' => '+62 812-0000-0000',
            'whatsapp' => '6281200000000',
        ];

        $advantages = [
            ['title' => 'Produk Orisinal', 'description' => 'Seluruh baterai, kabel, dan perangkat kelistrikan dijamin 100% asli dan memenuhi standar keamanan nasional (SNI).', 'label' => 'Kualitas Terjamin', 'icon' => 'badge-check'],
            ['title' => 'Stok Lengkap', 'description' => 'Dari baterai jam tangan, baterai remote, baterai industri, hingga perlengkapan panel & penerangan tersedia dalam satu tempat.', 'label' => 'Eceran & Grosir', 'icon' => 'layers'],
            ['title' => 'Harga Bersaing', 'description' => 'Penawaran harga transparan dan kompetitif untuk pelanggan rumah tangga, kontraktor, maupun pembelian skala proyek.', 'label' => 'Hemat & Transparan', 'icon' => 'tag'],
            ['title' => 'Respon Cepat', 'description' => 'Tim toko kami siap membantu mencarikan spesifikasi baterai, ukuran kabel, maupun komponen pengganti yang tepat.', 'label' => 'Konsultasi Produk', 'icon' => 'headphones'],
        ];

        return view('home', compact('store', 'advantages'));
    }
}
