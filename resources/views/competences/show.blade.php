@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">

    @if($competence->image)
        <img src="{{ asset('storage/'.$competence->image) }}"
             alt="{{ $competence->nom }}"
             class="w-full h-64 object-cover rounded mb-6">
    @endif

    <h1 class="text-3xl font-bold mb-4">{{ $competence->nom }}</h1>

    <p class="text-gray-700 mb-4">
        <span class="font-semibold">Niveau :</span> {{ $competence->niveau }}
    </p>

    <p class="text-gray-700 mb-6">
        {{ $competence->description }}
    </p>

    <a href="{{ route('competences.index') }}"
       class="text-blue-500 hover:underline">
        ← Retour à la liste
    </a>

</div>

@endsection
