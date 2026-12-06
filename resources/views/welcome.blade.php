<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodAVK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="bg-white p-10 rounded-2xl shadow-lg text-center max-w-lg w-full mx-4">
        <h1 class="text-4xl font-bold text-orange-600">
            FoodAVK
        </h1>

        <p class="mt-4 text-gray-600">
            Sistema de gerenciamento para restaurantes.
        </p>

        <div class="mt-8 flex flex-col gap-3">

            <a href="{{ route('cardapio.index') }}"
               class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700">
                Acessar cardápio
            </a>

            @guest
                <a href="{{ route('login') }}"
                   class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900">
                    Entrar
                </a>

                <a href="{{ route('register') }}"
                   class="border border-orange-600 text-orange-600 px-6 py-3 rounded-lg hover:bg-orange-50">
                    Criar conta
                </a>
            @else
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900">
                        Painel administrativo
                    </a>
                @else
                    <a href="{{ route('cliente.index') }}"
                       class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900">
                        Minha conta
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full border border-red-500 text-red-600 px-6 py-3 rounded-lg hover:bg-red-50">
                        Sair da conta
                    </button>
                </form>
            @endguest

        </div>
    </div>

</body>
</html>