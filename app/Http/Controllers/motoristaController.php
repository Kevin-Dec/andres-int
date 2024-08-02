<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use Illuminate\Http\Request;

class motoristaController extends Controller
{
    public function index()
    {
        $data_req = Motorista::all();
        dd($data_req);
        // $data_req = Paises::orderBy('PAIS_ID', 'desc')->paginate(10);
        // return view('main.paises.index', compact('data_req'));
    }
}
