@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4">Ajouter un Projet</h2>

    <form action="{{ route('projets.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <input type="text"
               name="titre"
               placeholder="Titre"
               class="w-full border p-2 mb-4 rounded"
               required>

        <textarea name="description"
                  placeholder="Description"
                  class="w-full border p-2 mb-4 rounded"
                  required></textarea>

        <input type="file"
               name="image"
               class="mb-4">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Enregistrer
        </button>
    </form>

</div>

@endsection
