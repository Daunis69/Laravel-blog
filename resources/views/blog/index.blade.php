<x-layout>
    <x-slot:title>Blog</x-slot:title>

    <h1>Blog</h1>
    <p><a href="/blog/create">Izveidot jaunu ierakstu</a> | <a href="/categories">Kategorijas</a></p>

    <ul>
        @foreach ($blogs as $blog)
            <li>
                <a href="/blog/{{ $blog->id }}">{{ $blog->title }}</a>
                @if($blog->category)
                    <span>({{ $blog->category->name }})</span>
                @endif
                <small>{{ $blog->comments->count() }} komentāri</small>
            </li>
        @endforeach
    </ul>
</x-layout>
