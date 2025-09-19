<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index($id)
    {
        $var = "20";
        return view('products',['id'=> $id, 'var' => $var]);
    }

}
