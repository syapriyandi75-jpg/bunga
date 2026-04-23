<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function register (){
        return view ('register'); //nama blade.php
    }

    public function kirim(Request $request)
    {
        return view('welcome', [
            'nama_depan' => $request->nama_depan
        ]);
    }

}