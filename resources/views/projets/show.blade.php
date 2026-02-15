@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">

    @if($projet->image)
        <img src="{{ asset('storage/'.$projet->image) }}"
             alt="{{ $projet->titre }}"
             class="w-full h-64 object-cover rounded mb-6">
    @endif

    <h1 class="text-3xl font-bold mb-4">{{ $projet->titre }}</h1>

    <p class="text-gray-700 mb-6">
        {{ $projet->description }}
    </p>

    <a href="{{ route('projets.index') }}"
       class="text-blue-500 hover:underline">
        ← Retour à la liste
    </a>

</div>

@endsection
