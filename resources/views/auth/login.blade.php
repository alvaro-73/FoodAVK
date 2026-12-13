
<x-guest-layout>

    <div class="mb-8">
        <span class="text-sm font-bold uppercase tracking-widest text-[#ad3025]">
            Bem-vindo de volta!
        </span>

        <h2 class="text-3xl font-extrabold text-[#392b25] mt-3">
            Faça seu login
        </h2>

        <p class="text-gray-500 mt-2">
            Entre na sua conta para continuar.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block text-sm font-bold text-[#49372f] mb-2">
                E-mail
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Digite seu e-mail"
                class="input-food"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5">
            <label for="password" class="block text-sm font-bold text-[#49372f] mb-2">
                Senha
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Digite sua senha"
                class="input-food"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-5 flex-wrap gap-3">
            <label for="remember_me" class="flex items-center gap-2 text-sm text-gray-600">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-[#ad3025] focus:ring-[#ad3025]"
                >
                Lembrar de mim
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-sm font-semibold text-[#ad3025] hover:underline">
                    Esqueceu a senha?
                </a>
            @endif
        </div>

        <button
            type="submit"
            class="btn-food w-full rounded-xl py-4 font-bold mt-7 shadow-lg shadow-red-900/10"
        >
            Entrar na minha conta →
        </button>
    </form>

    @if (Route::has('register'))
        <div class="text-center mt-8 text-sm text-gray-500">
            Ainda não tem uma conta?

            <a href="{{ route('register') }}"
               class="font-bold text-[#ad3025] hover:underline">
                Criar conta
            </a>
        </div>
    @endif

</x-guest-layout>
