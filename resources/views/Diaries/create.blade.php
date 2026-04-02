<x-layout>
    <x-slot:title>
        Izveidot uzdevumu
    </x-slot:title>
    <h1>Izveidot dienasgrāmatuierakstu</h1>
        <form action="/diaries" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Dienasgrāmatuieraksta nosaukums">
            
             @error("title")
             <p>{{ $message }}</p>
            @enderror
            
            <textarea name="body" placeholder="Dienasgrāmatuieraksta apraksts"></textarea>
            
             @error("body")
             <p>{{ $message }}</p>
            @enderror
            
            <input type="date" name="date">
            
             @error("date")
             <p>{{ $message }}</p>
            @enderror
            
            <button type="submit">Saglabāt</button>
        </form>
    </x-layout>