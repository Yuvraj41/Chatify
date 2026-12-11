<!DOCTYPE html>
<html lang="en">

<head>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Find People — Chatify</title>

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
                        class="px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/[0.05] transition text-sm"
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
                        class="px-4 py-2 rounded-lg bg-white/[0.07] text-white text-sm"
                    >
                        Find People
                    </a>

                    <a
                        href="{{ route('friend-requests.index') }}"
                        class="px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/[0.05] transition text-sm"
                    >
                        Requests
                    </a>

                </div>


                {{-- User --}}
                <div class="flex items-center gap-3">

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


        <!-- Page Heading -->
<div class="mb-8">

    <p class="text-sm uppercase tracking-widest text-gray-500 mb-3">
        Community
    </p>

    <h1 class="text-4xl md:text-5xl font-bold tracking-tight">
        Find People
    </h1>

    <p class="text-gray-400 mt-4">
        Discover new people and start connecting on Chatify.
    </p>

</div>

<!-- Search Bar -->
<form method="GET"
      action="{{ route('users.index') }}"
      class="flex flex-col sm:flex-row gap-3 mb-10">

    <div class="relative flex-1">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="absolute left-4 top-1/2 -translate-y-1/2
                    w-5 h-5 text-gray-500"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <circle cx="11" cy="11" r="8" stroke-width="2"/>

            <path d="m21 21-4.35-4.35" stroke-width="2"/>

        </svg>

        <input
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Search people by name or email..."
            class="w-full rounded-xl
                   border border-white/10
                   bg-white/5
                   pl-12 pr-5 py-4
                   text-white
                   placeholder-gray-500
                   outline-none
                   focus:border-white/30
                   transition">

    </div>

    <button type="submit"
            class="px-8 py-4 rounded-xl
                   bg-white text-black
                   font-semibold
                   hover:bg-gray-200 transition">

        Search

    </button>

    @if ($search)

        <a href="{{ route('users.index') }}"
           class="px-6 py-4 rounded-xl
                  border border-white/10
                  text-gray-400 hover:text-white">

            Clear

        </a>

    @endif

</form>

                    <p class="text-gray-500 mt-3 max-w-xl">
                        Find other Chatify users and connect with people
                        you know.
                    </p>

                </div>

            </div>

        </section>



        {{-- ================================================= --}}
        {{-- USERS --}}
        {{-- ================================================= --}}

        <section class="mt-10">


            @if ($users->isEmpty())

                {{-- Empty State --}}

                <div
                    class="rounded-3xl border border-white/[0.08] bg-[#0e1013] p-12 text-center"
                >

                    <div
                        class="mx-auto w-14 h-14 rounded-2xl bg-white text-black flex items-center justify-center text-xl"
                    >
                        👥
                    </div>

                    <h2 class="text-xl font-medium mt-5">
                        No users found
                    </h2>

                    <p class="text-gray-500 mt-2">
                        There are no other users to connect with yet.
                    </p>

                </div>

            @else

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">


                    @foreach ($users as $user)

                        <div
                            class="group rounded-2xl border border-white/[0.08] bg-[#0e1013] p-6 hover:border-white/20 hover:bg-[#111317] transition"
                        >


                            {{-- User Header --}}
                            <div class="flex items-start justify-between">


                                <div class="flex items-center gap-4">


                                    {{-- Avatar --}}
                                    <div
                                        class="w-12 h-12 rounded-xl bg-white text-black flex items-center justify-center font-semibold text-lg"
                                    >
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>


                                    <div>

                                        <h2 class="font-medium text-white">
                                            {{ $user->name }}
                                        </h2>

                                        <p class="text-sm text-gray-500 mt-0.5">
                                            {{ $user->email }}
                                        </p>

                                    </div>

                                </div>


                            </div>



                            {{-- Status --}}
                            <div class="mt-5">


                                @if ($user->isOnline())

                                    <div class="flex items-center gap-2">

                                        <span class="w-2 h-2 rounded-full bg-green-400"></span>

                                        <span class="text-sm text-green-400">
                                            Online
                                        </span>

                                    </div>

                                @else

                                    <div class="flex items-center gap-2">

                                        <span class="w-2 h-2 rounded-full bg-gray-600"></span>

                                        <span class="text-sm text-gray-500">
                                            Offline
                                        </span>

                                    </div>

                                @endif


                            </div>



                            {{-- Send Request --}}
                            <form
                                method="POST"
                                action="{{ route('friends.request', $user) }}"
                                class="mt-5"
                            >

                                @csrf

                               <div>

    @if ($user->friend_status == 'none')

        <form method="POST"
              action="{{ route('friends.request', $user) }}">

            @csrf

            <button type="submit"
                    class="px-5 py-2.5 rounded-xl
                           bg-white text-black
                           text-sm font-medium
                           hover:bg-gray-200
                           transition">

                Add Friend

            </button>

        </form>


    @elseif ($user->friend_status == 'sent')

        <button disabled
                class="px-5 py-2.5 rounded-xl
                       bg-white/5
                       border border-white/10
                       text-gray-500
                       text-sm font-medium
                       cursor-not-allowed">

            Request Sent

        </button>


    @elseif ($user->friend_status == 'received')

        <a href="{{ route('friend-requests.index') }}"
           class="inline-flex items-center
                  px-5 py-2.5 rounded-xl
                  bg-white text-black
                  text-sm font-medium
                  hover:bg-gray-200
                  transition">

            Respond

        </a>


    @elseif ($user->friend_status == 'accepted')

        <a href="{{ route('chat', $user) }}"
           class="inline-flex items-center
                  px-5 py-2.5 rounded-xl
                  bg-white text-black
                  text-sm font-medium
                  hover:bg-gray-200
                  transition">

            Message

               </a>

               @endif

               </div>

                            </form>


                        </div>

                    @endforeach


                </div>

            @endif


        </section>


    </main>



    {{-- ================================================= --}}
    {{-- FOOTER --}}
    {{-- ================================================= --}}

    <footer class="border-t border-white/[0.07] mt-16">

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
                Find people and connect.
            </p>


            <p class="text-sm text-gray-600">
                © {{ date('Y') }} Chatify
            </p>

        </div>

    </footer>


</body>

</html>