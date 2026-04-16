<x-layout>
    <x-slot:title>Kategorijas</x-slot:title>

    <h1>Kategorijas</h1>
    <a href="/categories/create">Pievienot jaunu kategoriju</a>

    <ul>
        @forelse($categories as $category)
            <li>
                <a href="/categories/{{ $category->id }}">{{ $category->name }}</a>
                ({{ $category->blogs_count }} ieraksti)
            </li>
        @empty
            <li>Nav nevienas kategorijas. <a href="/categories/create">Izveidot kategoriju</a></li>
        @endforelse
    </ul>
</x-layout>
