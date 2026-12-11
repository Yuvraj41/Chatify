<!DOCTYPE html>
<html lang="en">

<head>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard — Chatify</title>

</head>


<body class="bg-[#08090b] text-white min-h-screen antialiased">


    {{-- ================================================= --}}
    {{-- NAVBAR --}}
    {{-- ================================================= --}}

    <header class="border-b border-white/[0.07] bg-[#08090b]">

        <nav class="max-w-7xl mx-auto px-6 lg:px-8 py-5">

            <div class="flex items-center justify-between">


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


                {{-- Navigation --}}
                <div class="hidden md:flex items-center gap-2">

                    <a
                        href="{{ route('dashboard') }}"
                        class="px-4 py-2 rounded-lg bg-white/[0.07] text-white text-sm"
                    >
                        Dashboard
                    </a>

                    <a
                        href="{{ route('friends.index') }}"
                        class="px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/[0.05] transition text-sm"
                    >
                        Friends
                    </a>

                    <a
                        href="{{ route('users.index') }}"
                        class="px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/[0.05] transition text-sm"
                    >
                        Find People
                    </a>

                </div>


                {{-- User / Logout --}}
                <div class="flex items-center gap-4">

                    <div class="hidden sm:block text-right">

                        <p class="text-sm font-medium">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-gray-500">
                            {{ auth()->user()->email }}
                        </p>

                    </div>


                    <div
                        class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center font-semibold"
                    >
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="hidden sm:block text-sm text-gray-500 hover:text-red-400 transition"
                        >
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </nav>

    </header>



    {{-- ================================================= --}}
    {{-- MAIN --}}
    {{-- ================================================= --}}

    <main class="max-w-7xl mx-auto px-6 lg:px-8 py-12">


        {{-- ================================================= --}}
        {{-- WELCOME --}}
        {{-- ================================================= --}}

        <section class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-[#0e1013] p-8 md:p-10">


            {{-- Glow --}}
            <div
                class="absolute -top-32 -right-32 w-96 h-96 bg-white/[0.035] rounded-full blur-3xl"
            ></div>


            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-8">


                <div>

                    <p class="text-sm text-gray-500 uppercase tracking-widest">
                        Welcome back
                    </p>

                    <h1 class="text-4xl md:text-5xl font-semibold tracking-tight mt-3">
                        Hey, {{ auth()->user()->name }}.
                    </h1>

                    <p class="text-gray-400 mt-4 max-w-xl leading-7">
                        Your conversations are waiting.
                        Connect with your friends and start chatting.
                    </p>


                    <div class="flex flex-wrap gap-3 mt-7">

                        <a
                            href="{{ route('friends.index') }}"
                            class="bg-white text-black px-6 py-3 rounded-full text-sm font-medium hover:bg-gray-200 transition"
                        >
                            Open Chats →
                        </a>

                        <a
                            href="{{ route('users.index') }}"
                            class="border border-white/10 text-gray-300 px-6 py-3 rounded-full text-sm hover:bg-white/[0.05] hover:text-white transition"
                        >
                            Find People
                        </a>

                    </div>

                </div>


                {{-- User Avatar --}}
                <div class="hidden md:flex items-center justify-center">

                    <div
                        class="w-32 h-32 rounded-full border border-white/10 bg-white/[0.04] flex items-center justify-center"
                    >

                        <span class="text-5xl font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>

                    </div>

                </div>

            </div>

        </section>



        {{-- ================================================= --}}
        {{-- QUICK ACTIONS --}}
        {{-- ================================================= --}}

        <section class="mt-10">


            <div class="flex items-end justify-between mb-5">

                <div>

                    <p class="text-sm text-gray-500 uppercase tracking-widest">
                        Quick access
                    </p>

                    <h2 class="text-2xl font-semibold mt-2">
                        What would you like to do?
                    </h2>

                </div>

            </div>


            <div class="grid md:grid-cols-3 gap-5">


                {{-- Friends --}}
                <a
                    href="{{ route('friends.index') }}"
                    class="group rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6 hover:border-white/20 hover:bg-[#111317] transition"
                >

                    <div
                        class="w-11 h-11 rounded-xl bg-white text-black flex items-center justify-center text-lg"
                    >
                        💬
                    </div>

                    <h3 class="text-lg font-medium mt-5">
                        My Friends
                    </h3>

                    <p class="text-gray-500 text-sm leading-6 mt-2">
                        View your friends and continue your conversations.
                    </p>

                    <div class="text-sm text-gray-400 mt-5 group-hover:text-white transition">
                        Open friends →
                    </div>

                </a>


                {{-- Find People --}}
                <a
                    href="{{ route('users.index') }}"
                    class="group rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6 hover:border-white/20 hover:bg-[#111317] transition"
                >

                    <div
                        class="w-11 h-11 rounded-xl bg-white text-black flex items-center justify-center text-lg"
                    >
                        👥
                    </div>

                    <h3 class="text-lg font-medium mt-5">
                        Find People
                    </h3>

                    <p class="text-gray-500 text-sm leading-6 mt-2">
                        Discover users and send friend requests.
                    </p>

                    <div class="text-sm text-gray-400 mt-5 group-hover:text-white transition">
                        Find people →
                    </div>

                </a>


                {{-- Requests --}}
                <a
                    href="{{ route('friend-requests.index') }}"
                    class="group rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6 hover:border-white/20 hover:bg-[#111317] transition"
                >

                    <div
                        class="w-11 h-11 rounded-xl bg-white text-black flex items-center justify-center text-lg"
                    >
                        🔔
                    </div>

                    <h3 class="text-lg font-medium mt-5">
                        Friend Requests
                    </h3>

                    <p class="text-gray-500 text-sm leading-6 mt-2">
                        Check incoming friend requests and manage them.
                    </p>

                    <div class="text-sm text-gray-400 mt-5 group-hover:text-white transition">
                        View requests →
                    </div>

                </a>

            </div>

        </section>



        {{-- ================================================= --}}
        {{-- CHATIFY FEATURES --}}
        {{-- ================================================= --}}

        <section class="mt-16">


            <div class="mb-6">

                <p class="text-sm text-gray-500 uppercase tracking-widest">
                    Chatify
                </p>

                <h2 class="text-2xl font-semibold mt-2">
                    Stay connected
                </h2>

            </div>


            <div class="grid md:grid-cols-3 gap-5">


                {{-- Real time --}}
                <div
                    class="rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6"
                >

                    <div class="flex items-center justify-between">

                        <span class="text-gray-500 text-sm">
                            Messaging
                        </span>

                        <span class="text-green-400 text-sm">
                            ● Live
                        </span>

                    </div>

                    <h3 class="text-xl font-medium mt-5">
                        Real-time chat
                    </h3>

                    <p class="text-gray-500 text-sm leading-6 mt-2">
                        Send and receive messages instantly using
                        real-time communication.
                    </p>

                </div>



                {{-- Online --}}
                <div
                    class="rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6"
                >

                    <div class="flex items-center justify-between">

                        <span class="text-gray-500 text-sm">
                            Presence
                        </span>

                        <span class="text-green-400 text-sm">
                            ● Active
                        </span>

                    </div>

                    <h3 class="text-xl font-medium mt-5">
                        Online status
                    </h3>

                    <p class="text-gray-500 text-sm leading-6 mt-2">
                        Know when your friends are online and see
                        their last active time.
                    </p>

                </div>



                {{-- Unread --}}
                <div
                    class="rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6"
                >

                    <div class="flex items-center justify-between">

                        <span class="text-gray-500 text-sm">
                            Notifications
                        </span>

                        <span class="text-white text-sm">
                            ● Ready
                        </span>

                    </div>

                    <h3 class="text-xl font-medium mt-5">
                        Unread messages
                    </h3>

                    <p class="text-gray-500 text-sm leading-6 mt-2">
                        Keep track of messages you haven't read yet,
                        without refreshing the page.
                    </p>

                </div>

            </div>

        </section>



        {{-- ================================================= --}}
        {{-- PROFILE --}}
        {{-- ================================================= --}}

        <section class="mt-16">


            <div
                class="rounded-3xl border border-white/[0.08] bg-[#0e1013] p-7 md:p-8"
            >

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">


                    <div class="flex items-center gap-5">

                        <div
                            class="w-16 h-16 rounded-2xl bg-white text-black flex items-center justify-center text-2xl font-semibold"
                        >
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>


                        <div>

                            <p class="text-xs text-gray-500 uppercase tracking-widest">
                                Your account
                            </p>

                            <h3 class="text-xl font-medium mt-1">
                                {{ auth()->user()->name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ auth()->user()->email }}
                            </p>

                        </div>

                    </div>


                    <div class="flex items-center gap-3">

                        <span
                            class="flex items-center gap-2 text-sm text-gray-400"
                        >

                            <span class="w-2 h-2 rounded-full bg-green-400"></span>

                            Active account

                        </span>

                    </div>

                </div>

            </div>

        </section>


    </main>



    {{-- ================================================= --}}
    {{-- FOOTER --}}
    {{-- ================================================= --}}

    <footer class="border-t border-white/[0.07] mt-10">

        <div
            class="max-w-7xl mx-auto px-6 lg:px-8 py-8 flex flex-col md:flex-row items-center justify-between gap-4"
        >

            <div class="flex items-center gap-3">

                <div
                    class="w-8 h-8 rounded-lg bg-white text-black flex items-center justify-center font-bold text-sm"
                >
                    C
                </div>

                <span class="font-medium">
                    Chatify
                </span>

            </div>


            <p class="text-sm text-gray-600">
                Built with Laravel
            </p>


            <p class="text-sm text-gray-600">
                © {{ date('Y') }} Chatify
            </p>

        </div>

    </footer>


</body>

</html>