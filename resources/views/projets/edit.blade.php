@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Modifier le Projet</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projets.update', $projet) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Titre --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Titre</label>
            <input type="text"
                   name="titre"
                   value="{{ old('titre', $projet->titre) }}"
                   class="w-full border p-2 rounded"
                   required>
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Description</label>
            <textarea name="description"
                      class="w-full border p-2 rounded"
                      rows="5"
                      required>{{ old('description', $projet->description) }}</textarea>
        </div>

        {{-- Image actuelle --}}
        @if($projet->image)
            <div class="mb-4">
                <p class="font-semibold mb-2">Image actuelle :</p>
                <img src="{{ asset('storage/'.$projet->image) }}"
                     class="w-40 rounded shadow">
            </div>
        @endif

        {{-- Nouvelle image --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Changer l'image</label>
            <input type="file" name="image">
        </div>

        {{-- Boutons --}}
        <div class="flex justify-between">
            <a href="{{ route('projets.index') }}"
               class="text-gray-600">
                ← Retour
            </a>

            <button type="submit"
                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Mettre à jour
            </button>
        </div>

    </form>

</div>

@endsection
