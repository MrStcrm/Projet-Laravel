@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4">Ajouter une Compétence</h2>

    @auth
        @if(Auth::user()->role === 'admin')
            <form action="{{ route('competences.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input type="text"
                       name="nom"
                       placeholder="Nom"
                       class="w-full border p-2 mb-4 rounded"
                       required>

                <input type="text"
                       name="niveau"
                       placeholder="Niveau"
                       class="w-full border p-2 mb-4 rounded"
                       required>

                <textarea name="description"
                          placeholder="Description"
                          class="w-full border p-2 mb-4 rounded"
                          required></textarea>

                <input type="file"
                       name="image"
                       class="mb-4">

                <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded">
                    Enregistrer
                </button>
            </form>
        @else
            <p class="text-red-500 font-semibold mt-4">
                Accès réservé aux administrateurs.
            </p>
        @endif
    @endauth

</div>

@endsection
