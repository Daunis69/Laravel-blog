<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset("styles.css") }}"></head>

        

<x-layout>
  <x-slot:title>
    {{ $todo->content }}
  </x-slot:title>
  <h1>{{ $todo->content }}</h1>
</x-layout>        
        <a href="/todos/{{ $todo->id }}/edit">Atjaunot ierakstu</a>
        
@error("completed")
  <p>{{ $message }}</p>
@enderror
        
              

</html>