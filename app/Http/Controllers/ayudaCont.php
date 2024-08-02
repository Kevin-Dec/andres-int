<?php

namespace App\Http\Controllers;

class ayudaCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('main.ayuda.index');
    }

}