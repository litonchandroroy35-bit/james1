<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function category(){
        $name= "liton";
        $nick_name="Chandro";
        $email= "liton@gmail.com";
        $age= 24;
        return view('page.categorypage', compact('name', 'nick_name', 'email', 'age'));
    }
}
