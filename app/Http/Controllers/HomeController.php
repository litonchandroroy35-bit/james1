<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index(){
         $name = "James Liton";
         $email = "james@example.com";
         $age = 28;
       $data =['Bangladesh', 'India', 'Pakistan', 'Srilanka'];
        return view("page.index", compact('name', 'email', 'age', 'data'));
    }
}
