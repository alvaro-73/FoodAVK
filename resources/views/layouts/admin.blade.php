@extends('layouts.app')

@section('title', 'Painel Administrativo - FoodAVK')

@section('content')

<div class="min-h-screen bg-gray-100">

    <header class="bg-orange-600 text-white p-4">
        <h1 class="text-xl font-bold">
            FoodAVK - Administração
        </h1>
    </header>

    <main class="p-6">
        @yield('admin-content')
    </main>

</div>

@endsection
