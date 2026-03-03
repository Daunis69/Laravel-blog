<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class create extends Controller
{
   public function create()
   {
       return view('todos.create');
   }
    

}