<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()  {
        //kita siapkan data dummy dahulu
        $daftarBarang= Barang::paginate(10);

        //kirim ke view
        return view('halaman_barang',['items'=> $daftarBarang]);
        
    }
}
