@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-cover bg-center py-10 px-4"
     style="background-image: url('{{ asset('images/competence.png') }}');">
    <div class="max-w-6xl mx-auto py-10 px-4">

        <div class="bg-white/80 dark:bg-gray-700/80 p-6 rounded shadow mb-8">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-white">
                        Mes compétences
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300">
                        Découvrez ici les différentes compétences que je mets en œuvre
                        pour réaliser des projets. Chaque compétence reflète mon savoir-faire
                        et mon engagement à fournir des solutions modernes et efficaces.
                        Vous les trouverez ci-dessous.
                    </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('competences.create') }}"
                class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 mb-6">
                    Ajouter une compétence
                </a>
            @endif
        @endauth

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($competences as $competence)
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">

                    @if($competence->image)
                        <img src="{{ asset('storage/'.$competence->image) }}"
                            alt="{{ $competence->nom }}"
                            class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                            Pas d'image
                        </div>
                    @endif

                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">
                            <a href="{{ route('competences.show', $competence->id) }}">
                                {{ $competence->nom }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                            Niveau : {{ $competence->niveau }}
                        </p>
                        <p class="text-gray-700 dark:text-gray-400 mb-4">
                            {{ $competence->description }}
                        </p>

                        @auth
                            @if(Auth::user()->role === 'admin')
                                <div class="flex space-x-3">
                                    <a href="{{ route('competences.edit', $competence->id) }}"
                                    class="text-indigo-600 hover:underline">Modifier</a>

                                    <form action="{{ route('competences.destroy', $competence->id) }}"
                                        method="POST" onsubmit="return confirm('Supprimer cette compétence ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Aucune compétence disponible.</p>
            @endforelse
        </div>
    </div>
</div>
<p class="text-gray-600 dark:text-gray-400 mb-4 md:mb-0">
            © {{ date('Y') }} Kossi Elie VIAGBO & Akinlaiya G. AKPONIKPE — Tous droits réservés
</p>
@endsection
