<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RestoranController extends Controller
{
    public function index()
    {
        // String: nama restoran
        $nama = "Restoran Rasa Nusantara";

        // Integer: tahun berdiri
        $tahunBerdiri = 2015;

        // Array String: daftar menu makanan
        $menuMakanan = [
            'Nasi Goreng Spesial',
            'Sate Ayam Madura',
            'Soto Betawi',
            'Rendang Sapi'
        ];

        // Array Integer: daftar harga makanan
        $harga = [25000, 30000, 35000, 40000];

        // Mengirim data ke View
        return view('restoran', [
            'nama' => $nama,
            'tahunBerdiri' => $tahunBerdiri,
            'menuMakanan' => $menuMakanan,
            'harga' => $harga
        ]);
    }
}