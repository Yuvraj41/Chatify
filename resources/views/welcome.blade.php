<!DOCTYPE html>
<html lang="en">

<head>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chatify — Connect. Chat. Stay Close.</title>

</head>


<body class="bg-[#08090b] text-white antialiased">


    {{-- ===================================================== --}}
    {{-- NAVBAR --}}
    {{-- ===================================================== --}}

    <header class="absolute top-0 left-0 right-0 z-50">

        <nav class="max-w-7xl mx-auto px-6 lg:px-8 py-6">

            <div class="flex items-center justify-between">

                {{-- Logo --}}
                <a
                    href="/"
                    class="flex items-center gap-3"
                >

                    <div
                        class="w-10 h-10 rounded-xl bg-white text-black flex items-center justify-center font-bold text-lg"
                    >
                        C
                    </div>

                    <span class="text-xl font-semibold tracking-tight">
                        Chatify
                    </span>

                </a>


                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center gap-8 text-sm text-gray-400">

                    <a
                        href="#features"
                        class="hover:text-white transition"
                    >
                        Features
                    </a>

                    <a
                        href="#how-it-works"
                        class="hover:text-white transition"
                    >
                        How it works
                    </a>

                    <a
                        href="#about"
                        class="hover:text-white transition"
                    >
                        About
                    </a>

                </div>


                {{-- Auth Buttons --}}
                <div class="flex items-center gap-3">

                    @auth

                        <a
                            href="{{ route('friends.index') }}"
                            class="hidden sm:block text-sm text-gray-300 hover:text-white transition"
                        >
                            Friends
                        </a>

                        <a
                            href="{{ route('friends.index') }}"
                            class="bg-white text-black px-5 py-2.5 rounded-full text-sm font-medium hover:bg-gray-200 transition"
                        >
                            Open Chat
                        </a>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="hidden sm:block text-sm text-gray-300 hover:text-white transition"
                        >
                            Log in
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="bg-white text-black px-5 py-2.5 rounded-full text-sm font-medium hover:bg-gray-200 transition"
                        >
                            Get started
                        </a>

                    @endauth

                </div>

            </div>

        </nav>

    </header>



    {{-- ===================================================== --}}
    {{-- HERO --}}
    {{-- ===================================================== --}}

    <main>

        <section class="relative min-h-screen flex items-center overflow-hidden">


            {{-- Background glow --}}
            <div
                class="absolute top-[-300px] left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-white/[0.04] rounded-full blur-3xl"
            ></div>


            <div
                class="absolute inset-0 opacity-[0.035]"
                style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 80px 80px;"
            ></div>


            <div
                class="relative max-w-7xl mx-auto px-6 lg:px-8 pt-32 pb-20 w-full"
            >

                <div class="grid lg:grid-cols-2 gap-16 items-center">


                    {{-- LEFT --}}
                    <div>


                        {{-- Small badge --}}
                        <div
                            class="inline-flex items-center gap-2 border border-white/10 bg-white/[0.04] rounded-full px-4 py-2 mb-8"
                        >

                            <span class="w-2 h-2 rounded-full bg-green-400"></span>

                            <span class="text-sm text-gray-300">
                                Simple. Real-time. Connected.
                            </span>

                        </div>


                        {{-- Heading --}}
                        <h1
                            class="text-5xl sm:text-6xl lg:text-7xl font-semibold tracking-tight leading-[1.05]"
                        >

                            Conversations
                            <span class="text-gray-500">
                                that feel
                            </span>

                            <br>

                            effortless.

                        </h1>


                        {{-- Description --}}
                        <p
                            class="mt-7 text-lg leading-8 text-gray-400 max-w-xl"
                        >
                            Chatify brings your friends together in one simple
                            place. Send messages instantly, see who's online,
                            and never miss a conversation.
                        </p>


                        {{-- CTA --}}
                        <div class="flex flex-wrap items-center gap-4 mt-9">

                            @auth

                                <a
                                    href="{{ route('friends.index') }}"
                                    class="group bg-white text-black px-7 py-3.5 rounded-full font-medium hover:bg-gray-200 transition flex items-center gap-2"
                                >

                                    Start chatting

                                    <span class="group-hover:translate-x-1 transition">
                                        →
                                    </span>

                                </a>

                            @else

                                <a
                                    href="{{ route('register') }}"
                                    class="group bg-white text-black px-7 py-3.5 rounded-full font-medium hover:bg-gray-200 transition flex items-center gap-2"
                                >

                                    Create your account

                                    <span class="group-hover:translate-x-1 transition">
                                        →
                                    </span>

                                </a>


                                <a
                                    href="{{ route('login') }}"
                                    class="px-7 py-3.5 rounded-full border border-white/10 text-gray-300 hover:text-white hover:bg-white/[0.05] transition"
                                >
                                    Log in
                                </a>

                            @endauth

                        </div>


                        {{-- Trust line --}}
                        <div class="flex items-center gap-6 mt-10 text-sm text-gray-500">

                            <div class="flex items-center gap-2">
                                <span class="text-green-400">✓</span>
                                Real-time messaging
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-green-400">✓</span>
                                Online status
                            </div>

                        </div>

                    </div>



                    {{-- RIGHT — CHAT PREVIEW --}}
                    <div class="relative">


                        {{-- Glow --}}
                        <div
                            class="absolute -inset-10 bg-white/[0.025] blur-3xl rounded-full"
                        ></div>


                        {{-- App Window --}}
                        <div
                            class="relative rounded-3xl border border-white/10 bg-[#111317] shadow-2xl overflow-hidden"
                        >


                            {{-- Window top --}}
                            <div
                                class="flex items-center justify-between px-5 py-4 border-b border-white/[0.07]"
                            >

                                <div class="flex items-center gap-2">

                                    <span class="w-2.5 h-2.5 rounded-full bg-red-400/70"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-yellow-400/70"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-green-400/70"></span>

                                </div>

                                <span class="text-xs text-gray-600">
                                    Chatify
                                </span>

                                <div class="w-12"></div>

                            </div>


                            {{-- Chat header --}}
                            <div
                                class="px-6 py-5 flex items-center gap-4 border-b border-white/[0.07]"
                            >

                                <div class="relative">

                                    <div
                                        class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center font-semibold"
                                    >
                                        S
                                    </div>

                                    <span
                                        class="absolute bottom-0 right-0 w-3.5 h-3.5 rounded-full bg-green-400 border-2 border-[#111317]"
                                    ></span>

                                </div>


                                <div>

                                    <h3 class="font-medium">
                                        Sumit Bose
                                    </h3>

                                    <p class="text-xs text-green-400 mt-0.5">
                                        Online
                                    </p>

                                </div>

                            </div>


                            {{-- Messages --}}
                            <div class="px-6 py-7 space-y-5">


                                {{-- Other --}}
                                <div class="flex">

                                    <div
                                        class="bg-[#1c1f24] border border-white/[0.05] px-4 py-3 rounded-2xl rounded-bl-md max-w-[75%]"
                                    >

                                        <p class="text-sm text-gray-300">
                                            Hey bro! Are you free today?
                                        </p>

                                        <p class="text-[10px] text-gray-600 mt-2">
                                            10:24 PM
                                        </p>

                                    </div>

                                </div>


                                {{-- Mine --}}
                                <div class="flex justify-end">

                                    <div
                                        class="bg-white text-black px-4 py-3 rounded-2xl rounded-br-md max-w-[75%]"
                                    >

                                        <p class="text-sm">
                                            Yeah! What's up?
                                        </p>

                                        <p class="text-[10px] text-gray-500 mt-2 text-right">
                                            10:25 PM
                                        </p>

                                    </div>

                                </div>


                                {{-- Other --}}
                                <div class="flex">

                                    <div
                                        class="bg-[#1c1f24] border border-white/[0.05] px-4 py-3 rounded-2xl rounded-bl-md max-w-[75%]"
                                    >

                                        <p class="text-sm text-gray-300">
                                            Let's catch up! 🔥
                                        </p>

                                        <p class="text-[10px] text-gray-600 mt-2">
                                            10:25 PM
                                        </p>

                                    </div>

                                </div>


                                {{-- Unread --}}
                                <div class="flex justify-center">

                                    <span
                                        class="text-[10px] bg-white/[0.06] text-gray-500 px-3 py-1 rounded-full"
                                    >
                                        1 new message
                                    </span>

                                </div>


                            </div>


                            {{-- Input --}}
                            <div class="px-5 pb-5">

                                <div
                                    class="flex items-center gap-3 bg-[#191c20] border border-white/[0.06] rounded-full px-4 py-2.5"
                                >

                                    <span class="flex-1 text-sm text-gray-600">
                                        Type a message...
                                    </span>

                                    <div
                                        class="w-8 h-8 rounded-full bg-white text-black flex items-center justify-center text-sm"
                                    >
                                        ↑
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Floating unread card --}}
                        <div
                            class="absolute -bottom-6 -left-8 hidden sm:flex items-center gap-3 bg-[#17191d] border border-white/10 rounded-2xl px-4 py-3 shadow-xl"
                        >

                            <div
                                class="w-9 h-9 rounded-full bg-white text-black flex items-center justify-center"
                            >
                                ✓
                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Messages
                                </p>

                                <p class="text-sm font-medium">
                                    Delivered instantly
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- ===================================================== --}}
        {{-- STATS --}}
        {{-- ===================================================== --}}

        <!-- Feature Highlights -->
<section class="border-y border-white/10 bg-[#0d0e11]">

    <div class="max-w-7xl mx-auto px-6 py-12">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Real-time Messaging -->
            <div class="group rounded-2xl border border-white/10
                        bg-white/[0.02] p-6 text-center
                        hover:bg-white/[0.05]
                        hover:border-white/20
                        transition duration-300">

                <div class="w-12 h-12 mx-auto mb-4 rounded-xl
                            bg-white/5 border border-white/10
                            flex items-center justify-center
                            group-hover:bg-white
                            group-hover:text-black transition">

                    <svg class="w-6 h-6" fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M21 11.5a8.4 8.4 0 0 1-.9 3.8
                                 8.5 8.5 0 0 1-7.6 4.7
                                 8.4 8.4 0 0 1-3.8-.9
                                 L3 21l1.9-5.7
                                 a8.4 8.4 0 0 1-.9-3.8
                                 8.5 8.5 0 0 1 4.7-7.6
                                 8.4 8.4 0 0 1 3.8-.9
                                 h.5a8.5 8.5 0 0 1 8 8z"/>

                    </svg>

                </div>

                <h3 class="text-xl font-semibold text-white">
                    Real-time
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Seamless messaging
                </p>

            </div>


            <!-- Instant Notifications -->
            <div class="group rounded-2xl border border-white/10
                        bg-white/[0.02] p-6 text-center
                        hover:bg-white/[0.05]
                        hover:border-white/20
                        transition duration-300">

                <div class="w-12 h-12 mx-auto mb-4 rounded-xl
                            bg-white/5 border border-white/10
                            flex items-center justify-center
                            group-hover:bg-white
                            group-hover:text-black transition">

                    <svg class="w-6 h-6" fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M18 8a6 6 0 0 0-12 0
                                 c0 7-3 7-3 9h18
                                 c0-2-3-2-3-9
                                 M10 21h4"/>

                    </svg>

                </div>

                <h3 class="text-xl font-semibold text-white">
                    Instant
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Live notifications
                </p>

            </div>


            <!-- Online Status -->
            <div class="group rounded-2xl border border-white/10
                        bg-white/[0.02] p-6 text-center
                        hover:bg-white/[0.05]
                        hover:border-white/20
                        transition duration-300">

                <div class="w-12 h-12 mx-auto mb-4 rounded-xl
                            bg-white/5 border border-white/10
                            flex items-center justify-center
                            group-hover:bg-white
                            group-hover:text-black transition">

                    <svg class="w-6 h-6" fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 12h4l3-8 4 16 3-8h4"/>

                    </svg>

                </div>

                <h3 class="text-xl font-semibold text-white">
                    Live
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Online presence
                </p>

            </div>


            <!-- User Experience -->
            <div class="group rounded-2xl border border-white/10
                        bg-white/[0.02] p-6 text-center
                        hover:bg-white/[0.05]
                        hover:border-white/20
                        transition duration-300">

                <div class="w-12 h-12 mx-auto mb-4 rounded-xl
                            bg-white/5 border border-white/10
                            flex items-center justify-center
                            group-hover:bg-white
                            group-hover:text-black transition">

                    <svg class="w-6 h-6" fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m12 3 2.5 6.5L21 12
                                 l-6.5 2.5L12 21
                                 l-2.5-6.5L3 12
                                 l6.5-2.5L12 3z"/>

                    </svg>

                </div>

                <h3 class="text-xl font-semibold text-white">
                    Simple
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Effortless experience
                </p>

            </div>

        </div>

    </div>

</section>


        {{-- ===================================================== --}}
        {{-- FEATURES --}}
        {{-- ===================================================== --}}

        <section
            id="features"
            class="max-w-7xl mx-auto px-6 lg:px-8 py-28"
        >

            <div class="max-w-2xl">

                <p class="text-sm text-gray-500 uppercase tracking-widest">
                    Features
                </p>

                <h2
                    class="text-4xl sm:text-5xl font-semibold tracking-tight mt-4"
                >
                    Everything you need
                    <span class="text-gray-600">
                        to stay connected.
                    </span>
                </h2>

                <p class="text-gray-400 mt-5 text-lg leading-8">
                    Chatify focuses on the things that actually matter
                    when you're talking to people you care about.
                </p>

            </div>



            <div class="grid md:grid-cols-3 gap-5 mt-16">


                {{-- Feature --}}
                <div
                    class="group rounded-3xl border border-white/[0.08] bg-[#0e1013] p-7 hover:border-white/20 transition"
                >

                    <div
                        class="w-11 h-11 rounded-xl bg-white text-black flex items-center justify-center text-lg"
                    >
                        💬
                    </div>

                    <h3 class="text-xl font-medium mt-6">
                        Real-time conversations
                    </h3>

                    <p class="text-gray-500 leading-7 mt-3">
                        Messages appear instantly without requiring
                        you to refresh the page.
                    </p>

                </div>



                {{-- Feature --}}
                <div
                    class="group rounded-3xl border border-white/[0.08] bg-[#0e1013] p-7 hover:border-white/20 transition"
                >

                    <div
                        class="w-11 h-11 rounded-xl bg-white text-black flex items-center justify-center text-lg"
                    >
                        🟢
                    </div>

                    <h3 class="text-xl font-medium mt-6">
                        Know who's around
                    </h3>

                    <p class="text-gray-500 leading-7 mt-3">
                        See who's online right now and when your
                        friends were last active.
                    </p>

                </div>



                {{-- Feature --}}
                <div
                    class="group rounded-3xl border border-white/[0.08] bg-[#0e1013] p-7 hover:border-white/20 transition"
                >

                    <div
                        class="w-11 h-11 rounded-xl bg-white text-black flex items-center justify-center text-lg"
                    >
                        🔔
                    </div>

                    <h3 class="text-xl font-medium mt-6">
                        Never miss a message
                    </h3>

                    <p class="text-gray-500 leading-7 mt-3">
                        Unread message counts make it easy to know
                        when someone is waiting for a reply.
                    </p>

                </div>


            </div>

        </section>



        {{-- ===================================================== --}}
        {{-- HOW IT WORKS --}}
        {{-- ===================================================== --}}

        <section
            id="how-it-works"
            class="bg-[#0c0d10] border-y border-white/[0.07]"
        >

            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-28">

                <div class="text-center max-w-2xl mx-auto">

                    <p class="text-sm text-gray-500 uppercase tracking-widest">
                        How it works
                    </p>

                    <h2
                        class="text-4xl sm:text-5xl font-semibold mt-4"
                    >
                        Start chatting in minutes.
                    </h2>

                </div>


                <div class="grid md:grid-cols-3 gap-8 mt-16">


                    <div class="text-center">

                        <div
                            class="mx-auto w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-sm"
                        >
                            01
                        </div>

                        <h3 class="text-lg font-medium mt-5">
                            Create an account
                        </h3>

                        <p class="text-gray-500 mt-3 leading-7">
                            Sign up and create your Chatify profile.
                        </p>

                    </div>


                    <div class="text-center">

                        <div
                            class="mx-auto w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-sm"
                        >
                            02
                        </div>

                        <h3 class="text-lg font-medium mt-5">
                            Add your friends
                        </h3>

                        <p class="text-gray-500 mt-3 leading-7">
                            Find people and send them a friend request.
                        </p>

                    </div>


                    <div class="text-center">

                        <div
                            class="mx-auto w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-sm"
                        >
                            03
                        </div>

                        <h3 class="text-lg font-medium mt-5">
                            Start talking
                        </h3>

                        <p class="text-gray-500 mt-3 leading-7">
                            Once accepted, start chatting instantly.
                        </p>

                    </div>

                </div>

            </div>

        </section>



        {{-- ===================================================== --}}
        {{-- CTA --}}
        {{-- ===================================================== --}}

        <section
            id="about"
            class="relative overflow-hidden"
        >

            <div
                class="absolute inset-0 bg-gradient-to-b from-transparent via-white/[0.025] to-transparent"
            ></div>


            <div class="relative max-w-4xl mx-auto px-6 py-32 text-center">

                <p class="text-sm text-gray-500 uppercase tracking-widest">
                    Your conversations, simplified.
                </p>

                <h2
                    class="text-4xl sm:text-6xl font-semibold tracking-tight mt-5"
                >
                    Ready to start
                    <span class="text-gray-500">
                        chatting?
                    </span>
                </h2>

                <p
                    class="text-gray-400 text-lg mt-6 max-w-xl mx-auto leading-8"
                >
                    Create your account, find your friends,
                    and start a conversation.
                </p>


                <div class="mt-9">

                    @auth

                        <a
                            href="{{ route('friends.index') }}"
                            class="inline-flex items-center gap-2 bg-white text-black px-7 py-3.5 rounded-full font-medium hover:bg-gray-200 transition"
                        >
                            Open Chat
                            →
                        </a>

                    @else

                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 bg-white text-black px-7 py-3.5 rounded-full font-medium hover:bg-gray-200 transition"
                        >
                            Get started
                            →
                        </a>

                    @endauth

                </div>

            </div>

        </section>

    </main>



    {{-- ===================================================== --}}
    {{-- FOOTER --}}
    {{-- ===================================================== --}}

    <footer class="border-t border-white/[0.07] bg-[#08090b]">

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