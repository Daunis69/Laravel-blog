<x-layout>
    <x-slot:title>
        Izveidot bloga ierakstu
    </x-slot:title>

    <h1>Izveidot bloga ierakstu</h1>

    <form action="/blog" method="POST">
        @csrf

        <label for="title">Nosaukums</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Bloga ieraksta nosaukums" required>
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <label for="body">Apraksts</label>
        <textarea id="body" name="body" placeholder="Bloga ieraksta apraksts" required>{{ old('body') }}</textarea>
        @error('body')
            <p>{{ $message }}</p>
        @enderror

        <label for="date">Datums</label>
        <input type="date" id="date" name="date" value="{{ old('date') }}" required>
        @error('date')
            <p>{{ $message }}</p>
        @enderror

        <label for="category_id">Kategorija</label>
        <select id="category_id" name="category_id" required>
            <option value="">Izvēlies kategoriju</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>

        @error('category_id')
            <p>{{ $message }}</p>
        @enderror

        @if($categories->isEmpty())
            <p>Nav kategoriju. <a href="/categories/create">Pievieno kategoriju</a>.</p>
            <button type="submit" disabled>Saglabāt</button>
        @else
            <button type="submit">Saglabāt</button>
        @endif
    </form>
</x-layout>
