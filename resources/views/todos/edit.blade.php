<x-layout>
    <x-slot:title>Edit Todo</x-slot:title>

    <h1>Edit Todo</h1>

    <form method="POST" action="/todos/{{ $todo->id }}">
        @csrf
        @method('PUT')

        <label>
            Content
            <input type="text" name="content" value="{{ old('content', $todo->content) }}">
        </label>
        
        
        <label>
          Izpildīts:
          <input name="completed" type="hidden" value="0">
          <input name="completed" type="checkbox" value="1" {{ old('completed', $todo->completed) ? 'checked' : '' }}>
        </label>
                
                   
        <button type="submit">Save</button>
            @error("completed")
            <p>{{ $message }}</p>
            @enderror
    </form>
</x-layout>