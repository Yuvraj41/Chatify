<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Friend Requests - Chatify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#08090b] text-white min-h-screen">

    <!-- Navbar -->
    <nav class="border-b border-white/10 bg-[#08090b]/90 backdrop-blur-xl sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Logo -->
            <a href="{{ route('friends.index') }}"
               class="text-xl font-bold tracking-tight">
                <span class="text-white">Chat</span><span class="text-gray-400">ify</span>
            </a>

            <!-- Navigation -->
            <div class="hidden md:flex items-center gap-7 text-sm">

                <a href="{{ route('dashboard') }}"
                   class="text-gray-400 hover:text-white transition">
                    Dashboard
                </a>

                <a href="{{ route('friends.index') }}"
                   class="text-gray-400 hover:text-white transition">
                    Friends
                </a>

                <a href="{{ route('users.index') }}"
                   class="text-gray-400 hover:text-white transition">
                    Find People
                </a>

                <a href="{{ route('friend-requests.index') }}"
                   class="text-white font-medium">
                    Requests
                </a>

            </div>

            <!-- User -->
            <div class="flex items-center gap-4">

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-white text-black
                            flex items-center justify-center font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="text-sm text-gray-400 hover:text-white transition">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </nav>


    <!-- Main -->
    <main class="max-w-5xl mx-auto px-6 py-12">

        <!-- Heading -->
        <div class="mb-10">

            <p class="text-sm text-gray-500 mb-3">
                Connections
            </p>

            <h1 class="text-4xl md:text-5xl font-bold tracking-tight">
                Friend Requests
            </h1>

            <p class="text-gray-400 mt-4 max-w-xl">
                Manage people who want to connect with you on Chatify.
            </p>

        </div>


        <!-- Success Message -->
        @if (session('success'))

            <div class="mb-6 rounded-xl border border-green-500/20
                        bg-green-500/10 px-5 py-4 text-sm text-green-400">

                {{ session('success') }}

            </div>

        @endif


        <!-- Error Message -->
        @if (session('error'))

            <div class="mb-6 rounded-xl border border-red-500/20
                        bg-red-500/10 px-5 py-4 text-sm text-red-400">

                {{ session('error') }}

            </div>

        @endif


        <!-- Requests -->
        @if ($requests->count() > 0)

            <div class="space-y-4">

                @foreach ($requests as $request)

                    <div class="group border border-white/10
                                bg-white/[0.03]
                                hover:bg-white/[0.05]
                                rounded-2xl p-5
                                transition duration-300">

                        <div class="flex flex-col md:flex-row
                                    md:items-center
                                    justify-between gap-5">

                            <!-- User Information -->
                            <div class="flex items-center gap-4">

                                <!-- Avatar -->
                                <div class="w-14 h-14 rounded-full
                                            bg-white text-black
                                            flex items-center justify-center
                                            text-lg font-bold">

                                    {{ strtoupper(substr($request->sender->name, 0, 1)) }}

                                </div>


                                <!-- Details -->
                                <div>

                                    <h2 class="text-lg font-semibold">
                                        {{ $request->sender->name }}
                                    </h2>

                                    <p class="text-sm text-gray-500">
                                        {{ $request->sender->email }}
                                    </p>

                                    <div class="flex items-center gap-2 mt-2">

                                        <span class="w-2 h-2 rounded-full bg-yellow-400"></span>

                                        <span class="text-xs text-gray-500">
                                            Wants to connect with you
                                        </span>

                                    </div>

                                </div>

                            </div>


                            <!-- Buttons -->
                            <div class="flex items-center gap-3">

                                <!-- Accept -->
                                <form method="POST"
                                      action="{{ route('friend-requests.accept', $request) }}">

                                    @csrf

                                    <button type="submit"
                                            class="px-5 py-2.5 rounded-xl
                                                   bg-white text-black
                                                   text-sm font-medium
                                                   hover:bg-gray-200
                                                   transition">

                                        Accept

                                    </button>

                                </form>


                                <!-- Reject -->
                                <form method="POST"
                                      action="{{ route('friend-requests.reject', $request) }}">

                                    @csrf

                                    <button type="submit"
                                            class="px-5 py-2.5 rounded-xl
                                                   border border-white/10
                                                   bg-white/5
                                                   text-gray-300
                                                   text-sm font-medium
                                                   hover:bg-red-500/10
                                                   hover:text-red-400
                                                   hover:border-red-500/20
                                                   transition">

                                        Reject

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <!-- Empty State -->
            <div class="border border-white/10
                        bg-white/[0.03]
                        rounded-3xl
                        px-6 py-20
                        text-center">

                <div class="w-16 h-16 mx-auto
                            rounded-2xl
                            bg-white/5
                            border border-white/10
                            flex items-center justify-center
                            text-2xl">

                    ✨

                </div>

                <h2 class="text-2xl font-semibold mt-6">
                    You're all caught up
                </h2>

                <p class="text-gray-500 mt-3 max-w-md mx-auto">
                    You don't have any pending friend requests right now.
                    Find some people and start connecting.
                </p>

                <a href="{{ route('users.index') }}"
                   class="inline-flex items-center justify-center
                          mt-7 px-6 py-3
                          rounded-xl
                          bg-white text-black
                          text-sm font-medium
                          hover:bg-gray-200
                          transition">

                    Find People

                </a>

            </div>

        @endif

    </main>


    <!-- Footer -->
    <footer class="border-t border-white/10 mt-20">

        <div class="max-w-7xl mx-auto px-6 py-8
                    flex flex-col md:flex-row
                    items-center justify-between gap-4">

            <p class="text-sm text-gray-600">
                © {{ date('Y') }} Chatify
            </p>

            <p class="text-sm text-gray-600">
                Conversations that feel effortless.
            </p>

        </div>

    </footer>

</body>
</html>