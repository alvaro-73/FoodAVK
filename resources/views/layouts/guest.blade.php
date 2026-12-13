
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Entrar | FoodAVK</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: #faf6f0;
        }

        .login-panel {
            background: linear-gradient(145deg, #a92e24, #7f201b);
        }

        .login-card {
            background: #fffdf9;
            box-shadow: 0 20px 60px rgba(86, 49, 35, .09);
        }

        .food-decoration {
            position: absolute;
            font-size: 75px;
            opacity: .13;
            user-select: none;
        }

        .input-food {
            width: 100%;
            border: 1px solid #eadfd3;
            border-radius: 12px;
            padding: 13px 15px;
            background: #fff;
            outline: none;
            transition: .2s;
        }

        .input-food:focus {
            border-color: #b73529;
            box-shadow: 0 0 0 3px rgba(183, 53, 41, .10);
        }

        .btn-food {
            background: #ad3025;
            color: white;
            transition: .2s;
        }

        .btn-food:hover {
            background: #87231c;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <main class="min-h-screen flex items-center justify-center p-4 md:p-8">

        <div class="w-full max-w-6xl grid md:grid-cols-2 overflow-hidden rounded-[28px] login-card">

            <!-- PAINEL VISUAL -->
            <section class="login-panel relative min-h-[300px] md:min-h-[650px] flex flex-col justify-between p-8 md:p-12 text-white overflow-hidden">

                <div class="food-decoration top-24 right-10">🍔</div>
                <div class="food-decoration bottom-32 left-8">🍟</div>
                <div class="food-decoration bottom-10 right-12">🍕</div>

                <div class="relative z-10">
                    <a href="/" class="inline-flex items-center gap-3">
<img
    src="{{ asset('imagens/logo-foodavk.jpeg') }}"
    alt="Logo FoodAVK"
    class="w-14 h-14 object-contain rounded-xl"
>

<span class="text-2xl font-extrabold tracking-tight">FoodAVK</span>
                    </a>
                </div>

                <div class="relative z-10 my-12">
                    <span class="inline-block rounded-full bg-white/15 px-4 py-2 text-sm font-semibold mb-6">
                        ❤️ Feito para você
                    </span>

                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                        Seu sabor<br>
                        favorito está<br>
                        <span class="text-[#ffd9a8]">a um clique!</span>
                    </h1>

                    <p class="mt-6 text-white/80 text-base md:text-lg leading-relaxed max-w-md">
                        Faça seu login e aproveite uma experiência prática para escolher seus pratos e acompanhar seus pedidos.
                    </p>
                </div>

                <div class="relative z-10 border-t border-white/20 pt-6">
                    <p class="text-sm text-white/70">
                        FoodAVK · Sabor, praticidade e qualidade.
                    </p>
                </div>
            </section>

            <!-- CONTEÚDO DO LOGIN -->
            <section class="flex items-center justify-center p-7 sm:p-10 md:p-14">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </section>

        </div>
    </main>
</body>
</html>
