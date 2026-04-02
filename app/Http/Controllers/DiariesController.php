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
        public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'date' => ['required', 'date'],
        ]);

        Diary::create($validated);
        
        return redirect('/diaries')->with('success', 'Dienasgrāmatas ieraksts veiksmīgi izveidots!');
    }
    public function create(){
        return view('diaries.create');
}
}