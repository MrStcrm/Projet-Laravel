@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Modifier la Compétence</h2>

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

    @auth
        @if(Auth::user()->role === 'admin')
            <form action="{{ route('competences.update', $competence->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Nom --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Nom</label>
                    <input type="text"
                           name="nom"
                           value="{{ old('nom', $competence->nom) }}"
                           class="w-full border p-2 rounded"
                           required>
                </div>

                {{-- Niveau --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Niveau</label>
                    <input type="text"
                           name="niveau"
                           value="{{ old('niveau', $competence->niveau) }}"
                           class="w-full border p-2 rounded"
                           required>
                </div>

                {{-- Description --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Description</label>
                    <textarea name="description"
                              class="w-full border p-2 rounded"
                              rows="5"
                              required>{{ old('description', $competence->description) }}</textarea>
                </div>

                {{-- Image actuelle --}}
                @if($competence->image)
                    <div class="mb-4">
                        <p class="font-semibold mb-2">Image actuelle :</p>
                        <img src="{{ asset('storage/'.$competence->image) }}"
                             alt="{{ $competence->nom }}"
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
                    <a href="{{ route('competences.index') }}"
                       class="text-gray-600">
                        ← Retour
                    </a>

                    <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Mettre à jour
                    </button>
                </div>

            </form>
        @else
            <p class="text-red-500 font-semibold mt-4">
                Accès réservé aux administrateurs.
            </p>
        @endif
    @endauth

</div>

@endsection
