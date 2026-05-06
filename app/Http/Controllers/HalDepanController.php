<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalDepanController extends Controller
{
    public function index()  {

        //kirim ke view
        return view('awal');
        
    }
}
