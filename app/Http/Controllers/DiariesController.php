<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Diary;
class DiariesController extends Controller
{
    public function index()
    {$diaries = Diary::all();
        return view('diaries.index', compact('diaries'));
        
    }
    public function show(Diary $diary){  
        //  $diaries = Diary::all();
        return view('diaries.show', compact('diary'));
    }
}
