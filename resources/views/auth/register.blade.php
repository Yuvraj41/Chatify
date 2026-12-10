<!DOCTYPE html>
<html lang="en">

<head>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account — Chatify</title>

</head>

<body class="bg-[#08090b] text-white min-h-screen">


    <div class="min-h-screen flex">


        {{-- ========================================== --}}
        {{-- LEFT SIDE --}}
        {{-- ========================================== --}}

        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">

            <div class="absolute inset-0 bg-[#08090b]"></div>

            {{-- Glow --}}
            <div
                class="absolute w-[600px] h-[600px] bg-white/[0.04] rounded-full blur-3xl -top-40 -right-40"
            ></div>


            {{-- Grid --}}
            <div
                class="absolute inset-0 opacity-[0.035]"
                style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 70px 70px;"
            ></div>


            <div class="relative z-10 flex flex-col justify-between p-12 w-full">


                {{-- Logo --}}
                <a
                    href="/"
                    class="flex items-center gap-3"
                >

                    <div
                        class="w-10 h-10 rounded-xl bg-white text-black flex items-center justify-center font-bold"
                    >
                        C
                    </div>

                    <span class="text-xl font-semibold">
                        Chatify
                    </span>

                </a>


                {{-- Main Content --}}
                <div class="max-w-lg">

                    <p class="text-sm text-gray-500 uppercase tracking-widest">
                        Join Chatify
                    </p>


                    <h1
                        class="text-5xl font-semibold tracking-tight leading-tight mt-5"
                    >
                        Better conversations
                        <span class="text-gray-600">
                            start here.
                        </span>
                    </h1>


                    <p class="text-gray-400 text-lg leading-8 mt-6">
                        Create your account, connect with your friends,
                        and start having real-time conversations.
                    </p>


                    {{-- Features --}}
                    <div class="space-y-4 mt-8">


                        <div class="flex items-center gap-3">

                            <div
                                class="w-8 h-8 rounded-lg bg-white/[0.06] flex items-center justify-center text-sm"
                            >
                                💬
                            </div>

                            <span class="text-gray-400 text-sm">
                                Real-time messaging
                            </span>

                        </div>


                        <div class="flex items-center gap-3">

                            <div
                                class="w-8 h-8 rounded-lg bg-white/[0.06] flex items-center justify-center text-sm"
                            >
                                🟢
                            </div>

                            <span class="text-gray-400 text-sm">
                                See who's online
                            </span>

                        </div>


                        <div class="flex items-center gap-3">

                            <div
                                class="w-8 h-8 rounded-lg bg-white/[0.06] flex items-center justify-center text-sm"
                            >
                                🔔
                            </div>

                            <span class="text-gray-400 text-sm">
                                Never miss an unread message
                            </span>

                        </div>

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

                    <a
                        href="/"
                        class="flex items-center gap-3"
                    >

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
                        Create your account
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Join Chatify and start connecting.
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


                {{-- Register Form --}}
                <form
                    method="POST"
                    action="{{ route('register') }}"
                    class="space-y-5"
                >

                    @csrf


                    {{-- Name --}}
                    <div>

                        <label
                            for="name"
                            class="block text-sm text-gray-400 mb-2"
                        >
                            Full name
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Your name"
                            class="w-full bg-[#111317] border border-white/[0.08] rounded-xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-white/30 transition"
                        >

                    </div>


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
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="w-full bg-[#111317] border border-white/[0.08] rounded-xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-white/30 transition"
                        >

                    </div>


                    {{-- Password --}}
                    <div>

                        <label
                            for="password"
                            class="block text-sm text-gray-400 mb-2"
                        >
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Create a password"
                            class="w-full bg-[#111317] border border-white/[0.08] rounded-xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-white/30 transition"
                        >

                    </div>


                    {{-- Confirm Password --}}
                    <div>

                        <label
                            for="password_confirmation"
                            class="block text-sm text-gray-400 mb-2"
                        >
                            Confirm password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Repeat your password"
                            class="w-full bg-[#111317] border border-white/[0.08] rounded-xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-white/30 transition"
                        >

                    </div>


                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full bg-white text-black py-3.5 rounded-xl font-medium hover:bg-gray-200 transition"
                    >
                        Create account
                    </button>

                </form>


                {{-- Login --}}
                <p class="text-center text-sm text-gray-500 mt-8">

                    Already have an account?

                    <a
                        href="{{ route('login') }}"
                        class="text-white hover:text-gray-300 transition font-medium"
                    >
                        Log in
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