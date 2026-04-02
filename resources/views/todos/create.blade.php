<x-layout>
    <x-slot:title>
        Izveidot uzdevumu
    </x-slot:title>
    <h1>Izveidot uzdevumu</h1>
        <form action="/todos" method="POST">
            @csrf
            <input type="text" name="content" placeholder="Uzdevuma saturs">
            
             @error("content")
             <p>{{ $message }}</p>
            @enderror
            <button type="submit">Saglabāt</button>
        </form>
    </x-layout>