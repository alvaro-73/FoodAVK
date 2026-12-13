
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodAVK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F3E9D9] flex items-center justify-center px-5 py-10">

    <main class="w-full max-w-3xl">

        <div class="bg-[#FFFCF6] rounded-[28px] border border-[#D9C6B5] shadow-xl shadow-[#641E2B]/10 px-6 py-10 sm:px-12 sm:py-12 text-center">

            {{-- LOGO --}}
            <div class="flex justify-center mb-6">
                <img
                    src="{{ asset('imagens/logo-foodavk.jpeg') }}"
                    alt="Logo FoodAVK"
                    class="w-24 h-24 object-contain rounded-2xl"
                >
            </div>

            {{-- TÍTULO --}}
            <h1 class="text-4xl sm:text-5xl font-extrabold text-[#641E2B]">
                FoodAVK
            </h1>

            <p class="mt-4 text-lg text-[#77716B]">
                Sistema de gerenciamento para restaurantes.
            </p>

            <div class="w-20 h-1.5 bg-[#641E2B] rounded-full mx-auto mt-7 mb-10"></div>

            {{-- ÁREA DE OPÇÕES --}}
            <div class="bg-[#F5EBDD] border border-[#E4D2BF] rounded-3xl p-5 sm:p-7 space-y-4">

                <p class="text-sm font-bold uppercase tracking-widest text-[#805A4B] mb-5">
                    Escolha uma opção
                </p>

                {{-- CARDÁPIO --}}
                <a href="{{ route('cardapio.index') }}"
                   class="flex items-center gap-4 w-full bg-[#641E2B] hover:bg-[#7B2938] text-white rounded-2xl px-5 py-5 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition duration-300">

                    <span class="text-3xl">🍔</span>
                    <span class="flex-1 text-left font-bold text-lg">Acessar cardápio</span>
                    <span class="text-2xl">→</span>
                </a>

                @guest

                    {{-- ENTRAR --}}
                    <a href="{{ route('login') }}"
                       class="flex items-center gap-4 w-full bg-[#FFFCF6] border-2 border-[#641E2B] hover:bg-[#F1E2D3] text-[#641E2B] rounded-2xl px-5 py-5 transition duration-300">

                        <span class="text-3xl">🔐</span>
                        <span class="flex-1 text-left font-bold text-lg">Entrar</span>
                        <span class="text-2xl">→</span>
                    </a>

                    {{-- CRIAR CONTA --}}
                    <a href="{{ route('register') }}"
                       class="flex items-center gap-4 w-full bg-[#FFFCF6] border-2 border-[#641E2B] hover:bg-[#F1E2D3] text-[#641E2B] rounded-2xl px-5 py-5 transition duration-300">

                        <span class="text-3xl">👤</span>
                        <span class="flex-1 text-left font-bold text-lg">Criar conta</span>
                        <span class="text-2xl">→</span>
                    </a>

                @else

                    @if(auth()->user()->role === 'admin')

                        {{-- PAINEL ADMINISTRATIVO --}}
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-4 w-full bg-[#FFFCF6] border-2 border-[#641E2B] hover:bg-[#F1E2D3] text-[#641E2B] rounded-2xl px-5 py-5 transition duration-300">

                            <span class="text-3xl">📊</span>
                            <span class="flex-1 text-left font-bold text-lg">Painel administrativo</span>
                            <span class="text-2xl">→</span>
                        </a>

                    @else

                        {{-- MINHA CONTA --}}
                        <a href="{{ route('cliente.index') }}"
                           class="flex items-center gap-4 w-full bg-[#FFFCF6] border-2 border-[#641E2B] hover:bg-[#F1E2D3] text-[#641E2B] rounded-2xl px-5 py-5 transition duration-300">

                            <span class="text-3xl">👤</span>
                            <span class="flex-1 text-left font-bold text-lg">Minha conta</span>
                            <span class="text-2xl">→</span>
                        </a>

                    @endif

                    {{-- SAIR --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="flex items-center gap-4 w-full bg-[#FFF8F5] border-2 border-[#C98F88] hover:bg-[#F8E5E1] text-[#9A3434] rounded-2xl px-5 py-5 transition duration-300">

                            <span class="text-3xl">🚪</span>
                            <span class="flex-1 text-left font-bold text-lg">Sair da conta</span>
                            <span class="text-2xl">→</span>
                        </button>
                    </form>

                @endguest

            </div>

            <p class="text-xs text-[#96877D] mt-9">
                FoodAVK © {{ date('Y') }} — Todos os direitos reservados.
            </p>

        </div>

    </main>

</body>
</html>
