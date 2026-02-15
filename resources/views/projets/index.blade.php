@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-cover bg-center py-10 px-4"
     style="background-image: url('{{ asset('images/projet.jpg') }}');">
    <div class="max-w-6xl mx-auto mt-10">

        <div class="flex justify-between mb-6">
            <div class="bg-white/80 dark:bg-gray-700/80 p-6 rounded shadow mb-8">
                <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-white">
                    Mes projets
                </h2>
                <p class="text-gray-700 dark:text-gray-300">
                    Explorez ici les différents projets que j'ai réalisé ou que je mène actuellement. 
                    Chaque projet illustre ma capacité à transformer des idées en solutions concrètes, 
                    modernes et adaptées aux besoins de nos utilisateurs. 
                    Je mets un point d’honneur à allier innovation, qualité et efficacité dans chacune de mes réalisations.
                    Je vous invite alors à voir ce qu'il en est.
                </p>
            </div>
        </div>
         @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('projets.create') }}"
                        class="bg-blue-500 text-white px-4 py-2 rounded mb-16 hover:bg-blue-600">
                            + Ajouter
                    </a>

                @endif
            @endauth
            <br>
            <br>
        <div class="grid md:grid-cols-3 gap-6">

            @forelse($projets as $projet)
                <div class="bg-white shadow rounded overflow-hidden">

                    @if($projet->image)
                        <img src="{{ asset('storage/'.$projet->image) }}"
                            alt="{{ $projet->titre }}"
                            class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                            Pas d'image
                        </div>
                    @endif

                    <div class="p-4">
                        <h2 class="text-xl font-bold mb-2">
                            {{ $projet->titre }}
                        </h2>

                        <div class="flex gap-3">
                            <a href="{{ route('projets.show', $projet) }}"
                            class="text-blue-500 hover:underline">Voir</a>

                            @auth
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('projets.edit', $projet) }}"
                                    class="text-green-500 hover:underline">Modifier</a>

                                    <form action="{{ route('projets.destroy', $projet) }}"
                                        method="POST"
                                        onsubmit="return confirm('Supprimer ce projet ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-500 hover:underline">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Aucun projet disponible.</p>
            @endforelse

        </div>

    </div>
    
</div>
<p class="text-gray-600 dark:text-gray-400 mb-4 md:mb-0">
            © {{ date('Y') }} Kossi Elie VIAGBO & Akinlaiya G. AKPONIKPE — Tous droits réservés
</p>
@endsection
