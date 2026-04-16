<x-layout>
    <x-slot:title>Kategorija: {{ $category->name }}</x-slot:title>

    <h1>Kategorija: {{ $category->name }}</h1>
    <p>{{ $category->blogs->count() }} ieraksti šajā kategorijā</p>

    <ul>
        @forelse($blogs as $blog)
            <li>
                <a href="/blog/{{ $blog->id }}">{{ $blog->title }}</a>
                <small>{{ $blog->comments->count() }} komentāri</small>
            </li>
        @empty
            <li>Šajā kategorijā nav pievienotu ierakstu.</li>
        @endforelse
    </ul>
</x-layout>
