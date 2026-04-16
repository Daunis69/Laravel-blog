<x-layout>
    <x-slot:title>Pievienot kategoriju</x-slot:title>

    <h1>Pievienot kategoriju</h1>

    <form action="/categories" method="POST">
        @csrf

        <label for="name">Kategorijas nosaukums</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Saglabāt kategoriju</button>
    </form>
</x-layout>
