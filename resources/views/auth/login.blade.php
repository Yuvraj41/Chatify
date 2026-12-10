<!DOCTYPE html>
<html lang="en">

<head>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login — Chatify</title>

</head>

<body class="bg-[#08090b] text-white min-h-screen">


    <div class="min-h-screen flex">


        {{-- ========================================== --}}
        {{-- LEFT SIDE --}}
        {{-- ========================================== --}}

        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">

            {{-- Background --}}
            <div class="absolute inset-0 bg-[#08090b]"></div>

            {{-- Glow --}}
            <div
                class="absolute w-[600px] h-[600px] bg-white/[0.04] rounded-full blur-3xl -top-40 -left-40"
            ></div>


            {{-- Grid --}}
            <div
                class="absolute inset-0 opacity-[0.035]"
                style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 70px 70px;"
            ></div>


            <div class="relative z-10 flex flex-col justify-between p-12 w-full">


                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-white text-black flex items-center justify-center font-bold"
                    >
                        C
                    </div>

                    <span class="text-xl font-semibold">
                        Chatify
                    </span>

                </a>


                {{-- Content --}}
                <div class="max-w-lg">

                    <p class="text-sm text-gray-500 uppercase tracking-widest">
                        Welcome back
                    </p>

                    <h1
                        class="text-5xl font-semibold tracking-tight leading-tight mt-5"
                    >
                        Your conversations
                        <span class="text-gray-600">
                            are waiting.
                        </span>
                    </h1>

                    <p class="text-gray-400 text-lg leading-8 mt-6">
                        Log in to continue chatting with your friends,
                        see who's online and never miss a message.
                    </p>


                    <div class="flex items-center gap-6 mt-8 text-sm text-gray-500">

                        <span>
                            <span class="text-green-400">✓</span>
                            Real-time chat
                        </span>

                        <span>
                            <span class="text-green-400">✓</span>
                            Online status
                        </span>

                    </div>

                </div>


                {{-- Footer --}}
                <p class="text-sm text-gray-600">
                    © {{ date('Y') }} Chatify
                </p>

            </div>

        </div>



        {{-- ========================================== --}}
        {{-- RIGHT SIDE --}}
        {{-- ========================================== --}}

        <div
            class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 bg-[#0c0d10]"
        >

            <div class="w-full max-w-md">


                {{-- Mobile Logo --}}
                <div class="lg:hidden mb-10">

                    <a href="/" class="flex items-center gap-3">

                        <div
                            class="w-10 h-10 rounded-xl bg-white text-black flex items-center justify-center font-bold"
                        >
                            C
                        </div>

                        <span class="text-xl font-semibold">
                            Chatify
                        </span>

                    </a>

                </div>


                {{-- Heading --}}
                <div class="mb-8">

                    <h2 class="text-3xl font-semibold tracking-tight">
                        Welcome back
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Log in to your Chatify account.
                    </p>

                </div>


                {{-- Validation Errors --}}
                @if ($errors->any())

                    <div
                        class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4"
                    >

                        @foreach ($errors->all() as $error)

                            <p class="text-sm text-red-400">
                                {{ $error }}
                            </p>

                        @endforeach

                    </div>

                @endif


                {{-- Login Form --}}
                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="space-y-5"
                >

                    @csrf


                    {{-- Email --}}
                    <div>

                        <label
                            for="email"
                            class="block text-sm text-gray-400 mb-2"
                        >
                            Email address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="w-full bg-[#111317] border border-white/[0.08] rounded-xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-white/30 transition"
                        >

                    </div>


                    {{-- Password --}}
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <label
                                for="password"
                                class="text-sm text-gray-400"
                            >
                                Password
                            </label>

                        </div>


                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full bg-[#111317] border border-white/[0.08] rounded-xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-white/30 transition"
                        >

                    </div>


                    {{-- Remember --}}
                    <div class="flex items-center gap-3">

                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-white/10 bg-[#111317]"
                        >

                        <label
                            for="remember"
                            class="text-sm text-gray-500"
                        >
                            Remember me
                        </label>

                    </div>


                    {{-- Button --}}
                    <button
                        type="submit"
                        class="w-full bg-white text-black py-3.5 rounded-xl font-medium hover:bg-gray-200 transition"
                    >
                        Log in
                    </button>

                </form>


                {{-- Register --}}
                <p class="text-center text-sm text-gray-500 mt-8">

                    Don't have an account?

                    <a
                        href="{{ route('register') }}"
                        class="text-white hover:text-gray-300 transition font-medium"
                    >
                        Create one
                    </a>

                </p>


                {{-- Back --}}
                <div class="text-center mt-6">

                    <a
                        href="/"
                        class="text-sm text-gray-600 hover:text-gray-400 transition"
                    >
                        ← Back to Chatify
                    </a>

                </div>

            </div>

        </div>

    </div>

</body>

</html>