@extends('layouts.app')

@section('title', 'FoodAVK - Área do Cliente')

@section('content')

<div class="min-h-screen bg-gray-50">

    <header class="bg-orange-600 text-white p-4">
        <h1 class="text-xl font-bold">
            FoodAVK
        </h1>
    </header>

    <main class="p-6">
        @yield('cliente-content')
    </main>

</div>

@endsection
