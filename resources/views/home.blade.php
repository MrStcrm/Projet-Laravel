@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-12 bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg text-center">

    <div class="flex justify-center mb-6">
        <img src="{{ asset('images/bojji.png') }}" 
             class="w-32 h-32 rounded-full border-4 border-indigo-500 shadow-lg">
    </div>

    <h1 class="text-3xl font-bold mb-4 text-gray-800 dark:text-gray-100">
        Bienvenue sur mon portfolio
    </h1>

    <p class="text-lg text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
        Je m'appelle <strong class="text-indigo-600 dark:text-indigo-400">Bojji</strong>, étudiant en informatique passionné par le développement web et logiciel.
        Ce portfolio présente mes <span class="font-semibold">compétences</span>, mes <span class="font-semibold">projets</span> et les <span class="font-semibold">avis</span>.
        Utilisez la barre de navigation pour découvrir mon travail !
    </p>

    <div class="bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 p-4 rounded-lg shadow">
        N'hésitez pas à parcourir mon portfolio!
    </div>
</div>
<footer class="mt-12 bg-gray-100 dark:bg-gray-900 py-6">
    <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center text-center md:text-left">
        
        <p class="text-gray-600 dark:text-gray-400 mb-4 md:mb-0">
            © {{ date('Y') }} Kossi Elie VIAGBO & Akinlaiya G. AKPONIKPE — Tous droits réservés
        </p>

    </div>
</footer>
@endsection
