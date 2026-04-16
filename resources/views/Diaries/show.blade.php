

<x-layout>
    <x-slot:title>{{ $blog->title }}</x-slot:title>

    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <article>
        <h1>{{ $blog->title }}</h1>
        <p>{{ $blog->body }}</p>
        <p><strong>Datums:</strong> {{ $blog->date }}</p>
        <p><strong>Kategorija:</strong> {{ $blog->category->name ?? 'Nav kategorijas' }}</p>
    </article>

    <section>
        <form action="/blog/{{ $blog->id }}" method="POST" onsubmit="return confirm('Vai tiešām vēlies izdzēst šo ierakstu?');">
            @csrf
            @method('DELETE')
            <button type="submit">Dzēst ierakstu</button>
        </form>
    </section>

    <section id="comments">
        <h2>Komentāri ({{ $blog->comments->count() }})</h2>

        @forelse($blog->comments as $comment)
            <article>
                <p><strong>{{ $comment->author }}</strong> <small>{{ $comment->created_at->format('Y-m-d H:i') }}</small></p>
                <p>{{ $comment->body }}</p>
            </article>
        @empty
            <p>Šeit vēl nav komentāru.</p>
        @endforelse

        <h3>Pievienot komentāru</h3>
        <form action="/blog/{{ $blog->id }}/comments" method="POST">
            @csrf

            <label for="author">Vārds</label>
            <input type="text" id="author" name="author" value="{{ old('author') }}" required>
            @error('author')
                <p>{{ $message }}</p>
            @enderror

            <label for="body">Komentārs</label>
            <textarea id="body" name="body" required>{{ old('body') }}</textarea>
            @error('body')
                <p>{{ $message }}</p>
            @enderror

            <button type="submit">Pievienot komentāru</button>
        </form>
    </section>
</x-layout>
