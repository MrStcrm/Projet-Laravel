@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-cover bg-center py-10 px-4"
     style="background-image: url('{{ asset('images/commentaire.jpg') }}');">

    <div class="max-w-4xl mx-auto bg-white/80 dark:bg-gray-800/80 p-8 rounded-xl shadow-lg">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @guest
            <h1 class="text-3xl font-bold mb-8 text-gray-800 dark:text-white">
                Veuillez laisser votre message
            </h1>
            <form action="{{ route('commentaires.store') }}" method="POST"
                  class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-10">
                @csrf

                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <input type="text" name="nom" required placeholder="Nom"
                           class="w-full p-3 border rounded">

                    <input type="text" name="prenom" required placeholder="Prénom"
                           class="w-full p-3 border rounded">
                </div>

                <textarea name="contenu" required placeholder="Votre commentaire"
                          class="w-full p-3 border rounded mb-4"></textarea>

                <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700">
                    Envoyer
                </button>
            </form>
        @endguest

        @auth
            @if(strtolower(auth()->user()->role ?? '') === 'admin')
                <h2 class="text-2xl font-semibold mb-4 text-gray-800 dark:text-white">
                    Messages récents
                </h2>

                @forelse($commentaires as $commentaire)
                    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow mb-4">
                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ $commentaire->prenom }} {{ $commentaire->nom }}
                        </p>
                        <p class="text-gray-600 dark:text-gray-300 mt-2">
                            {{ $commentaire->contenu }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">Aucun commentaire pour le moment.</p>
                @endforelse
            @endif
        @endauth

    </div>
</div>
<p class="text-gray-600 dark:text-gray-400 mb-4 md:mb-0">
            © {{ date('Y') }} Kossi Elie VIAGBO & Akinlaiya G. AKPONIKPE — Tous droits réservés
</p>
@endsection
