<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Friends - Chatify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-[#08090b] text-white min-h-screen">


    <!-- Navbar -->
    <nav class="border-b border-white/10 bg-[#08090b]/90 backdrop-blur-xl sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">


            <!-- Logo -->
            <a href="{{ route('friends.index') }}"
               class="text-xl font-bold tracking-tight">

                <span class="text-white">
                    Chat
                </span>

                <span class="text-gray-500">
                    ify
                </span>

            </a>


            <!-- Navigation -->
            <div class="hidden md:flex items-center gap-7 text-sm">

                <a href="{{ route('dashboard') }}"
                   class="text-gray-400 hover:text-white transition">

                    Dashboard

                </a>


                <a href="{{ route('friends.index') }}"
                   class="text-white font-medium">

                    Friends

                </a>


                <a href="{{ route('users.index') }}"
                   class="text-gray-400 hover:text-white transition">

                    Find People

                </a>


                <a href="{{ route('friend-requests.index') }}"
                   class="relative text-gray-400 hover:text-white transition">

                    Requests


                    @if ($pendingRequests > 0)

                        <span
                  id="friend-request-count"
                  class="{{ $pendingRequests > 0 ? '' : 'hidden' }}
                         absolute -top-3 -right-4
                         min-w-[20px] h-5
                         px-1
                         rounded-full
                         bg-red-500
                         text-white
                         text-[10px]
                         font-bold
                         flex items-center justify-center">

                   {{ $pendingRequests }}

                   </span>

                    @endif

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


                <!-- Avatar -->
                <div
                    class="w-10 h-10 rounded-full
                           bg-white text-black
                           flex items-center justify-center
                           font-semibold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>


                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="text-sm text-gray-400
                               hover:text-white transition">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>



    <!-- Main -->
    <main class="max-w-5xl mx-auto px-6 py-12">


        <!-- Header -->
        <div class="flex flex-col md:flex-row
                    md:items-end md:justify-between
                    gap-6 mb-10">


            <div>

                <p class="text-sm text-gray-500 mb-3">
                    Your connections
                </p>


                <h1 class="text-4xl md:text-5xl
                           font-bold tracking-tight">

                    My Friends

                </h1>


                <p class="text-gray-400 mt-4 max-w-xl">

                    Start a conversation with your friends
                    and see who's online.

                </p>

            </div>


            <!-- Find People -->
            <a
                href="{{ route('users.index') }}"
                class="inline-flex items-center justify-center
                       px-5 py-3
                       rounded-xl
                       bg-white text-black
                       text-sm font-medium
                       hover:bg-gray-200
                       transition">

                Find People

            </a>

        </div>



        <!-- Success -->
        @if (session('success'))

            <div
                class="mb-6 rounded-xl
                       border border-green-500/20
                       bg-green-500/10
                       px-5 py-4
                       text-sm text-green-400">

                {{ session('success') }}

            </div>

        @endif



        <!-- Error -->
        @if (session('error'))

            <div
                class="mb-6 rounded-xl
                       border border-red-500/20
                       bg-red-500/10
                       px-5 py-4
                       text-sm text-red-400">

                {{ session('error') }}

            </div>

        @endif



        <!-- Friends -->
        @if ($sentRequests->isEmpty() && $receivedRequests->isEmpty())


            <!-- Empty State -->
            <div
                class="border border-white/10
                       bg-white/[0.03]
                       rounded-3xl
                       px-6 py-20
                       text-center">


                <div
                    class="w-16 h-16 mx-auto
                           rounded-2xl
                           bg-white/5
                           border border-white/10
                           flex items-center justify-center
                           text-2xl">

                    👥

                </div>


                <h2 class="text-2xl
                           font-semibold mt-6">

                    No friends yet

                </h2>


                <p
                    class="text-gray-500
                           mt-3
                           max-w-md
                           mx-auto">

                    Find people on Chatify,
                    send them a friend request,
                    and start chatting.

                </p>


                <a
                    href="{{ route('users.index') }}"
                    class="inline-flex
                           items-center
                           justify-center
                           mt-7
                           px-6 py-3
                           rounded-xl
                           bg-white text-black
                           text-sm font-medium
                           hover:bg-gray-200
                           transition">

                    Find People

                </a>

            </div>


        @else


            <!-- Friends List -->
            <div class="space-y-4">



                <!-- ================================= -->
                <!-- FRIENDS YOU SENT REQUESTS TO -->
                <!-- ================================= -->

                @foreach ($sentRequests as $request)

                    @php

                        $friend = $request->receiver;

                    @endphp


                    <div
                        class="group
                               border border-white/10
                               bg-white/[0.03]
                               hover:bg-white/[0.05]
                               rounded-2xl
                               p-5
                               transition duration-300">


                        <div
                            class="flex flex-col sm:flex-row
                                   sm:items-center
                                   justify-between
                                   gap-5">


                            <!-- Friend -->
                            <div class="flex items-center gap-4">


                                <!-- Avatar -->
                                <div
                                    class="w-14 h-14
                                           rounded-full
                                           bg-white text-black
                                           flex items-center
                                           justify-center
                                           text-lg font-bold">

                                    {{ strtoupper(substr($friend->name, 0, 1)) }}

                                </div>


                                <!-- Details -->
                                <div>

                                    <h2
                                        class="text-lg
                                               font-semibold">

                                        {{ $friend->name }}

                                    </h2>


                                    <p
                                        class="text-sm
                                               text-gray-500">

                                        {{ $friend->email }}

                                    </p>


                                    <!-- Status -->
                                    <p
                                        id="user-status-{{ $friend->id }}"
                                        class="text-xs mt-2">


                                        @if ($friend->isOnline())

                                            <span
                                                class="text-green-500">

                                                🟢 Online

                                            </span>

                                        @else

                                            <span
                                                class="text-gray-500">

                                                ⚫ Last seen
                                                {{ $friend->last_seen_at?->diffForHumans() ?? 'long ago' }}

                                            </span>

                                        @endif

                                    </p>

                                </div>

                            </div>



                            <!-- Actions -->
                            <div
                                class="flex items-center
                                       gap-3">


                                <!-- Unread -->
                                @if ($request->unread_count > 0)

                                    <span
                                        id="unread-count-{{ $friend->id }}"
                                        class="bg-red-500
                                               text-white
                                               text-xs
                                               px-2 py-1
                                               rounded-full">

                                        {{ $request->unread_count }}

                                    </span>

                                @else

                                    <span
                                        id="unread-count-{{ $friend->id }}"
                                        class="hidden
                                               bg-red-500
                                               text-white
                                               text-xs
                                               px-2 py-1
                                               rounded-full">

                                        0

                                    </span>

                                @endif



                                <!-- Chat -->
                                <a
                                    href="{{ route('chat', $friend) }}"
                                    class="px-5 py-2.5
                                           rounded-xl
                                           bg-white
                                           text-black
                                           text-sm
                                           font-medium
                                           hover:bg-gray-200
                                           transition">

                                    Message

                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach



                <!-- ================================= -->
                <!-- FRIENDS WHO SENT REQUESTS TO YOU -->
                <!-- ================================= -->

                @foreach ($receivedRequests as $request)

                    @php

                        $friend = $request->sender;

                    @endphp


                    <div
                        class="group
                               border border-white/10
                               bg-white/[0.03]
                               hover:bg-white/[0.05]
                               rounded-2xl
                               p-5
                               transition duration-300">


                        <div
                            class="flex flex-col sm:flex-row
                                   sm:items-center
                                   justify-between
                                   gap-5">


                            <!-- Friend -->
                            <div class="flex items-center gap-4">


                                <!-- Avatar -->
                                <div
                                    class="w-14 h-14
                                           rounded-full
                                           bg-white text-black
                                           flex items-center
                                           justify-center
                                           text-lg font-bold">

                                    {{ strtoupper(substr($friend->name, 0, 1)) }}

                                </div>


                                <!-- Details -->
                                <div>

                                    <h2
                                        class="text-lg
                                               font-semibold">

                                        {{ $friend->name }}

                                    </h2>


                                    <p
                                        class="text-sm
                                               text-gray-500">

                                        {{ $friend->email }}

                                    </p>


                                    <!-- Status -->
                                    <p
                                        id="user-status-{{ $friend->id }}"
                                        class="text-xs mt-2">


                                        @if ($friend->is_online)

                                            <span
                                                class="text-green-500">

                                                🟢 Online

                                            </span>

                                        @else

                                            <span
                                                class="text-gray-500">

                                                ⚫ Last seen
                                                {{ $friend->last_seen_at?->diffForHumans() ?? 'long ago' }}

                                            </span>

                                        @endif

                                    </p>

                                </div>

                            </div>



                            <!-- Actions -->
                            <div
                                class="flex items-center
                                       gap-3">


                                <!-- Unread -->
                                @if ($request->unread_count > 0)

                                    <span
                                        id="unread-count-{{ $friend->id }}"
                                        class="bg-red-500
                                               text-white
                                               text-xs
                                               px-2 py-1
                                               rounded-full">

                                        {{ $request->unread_count }}

                                    </span>

                                @else

                                    <span
                                        id="unread-count-{{ $friend->id }}"
                                        class="hidden
                                               bg-red-500
                                               text-white
                                               text-xs
                                               px-2 py-1
                                               rounded-full">

                                        0

                                    </span>

                                @endif



                                <!-- Chat -->
                                <a
                                    href="{{ route('chat', $friend) }}"
                                    class="px-5 py-2.5
                                           rounded-xl
                                           bg-white
                                           text-black
                                           text-sm
                                           font-medium
                                           hover:bg-gray-200
                                           transition">

                                    Message

                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach


            </div>

        @endif


    </main>



    <!-- Footer -->
    <footer class="border-t border-white/10 mt-20">

        <div
            class="max-w-7xl mx-auto
                   px-6 py-8
                   flex flex-col md:flex-row
                   items-center
                   justify-between
                   gap-4">

            <p class="text-sm text-gray-600">

                © {{ date('Y') }} Chatify

            </p>


            <p class="text-sm text-gray-600">

                Conversations that feel effortless.

            </p>

        </div>

    </footer>



    <!-- ================================= -->
    <!-- REAL-TIME JAVASCRIPT -->
    <!-- ================================= -->

    <script type="module">


        /*
        |--------------------------------------------------------------------------
        | ONLINE / OFFLINE STATUS
        |--------------------------------------------------------------------------
        */


        window.Echo.channel('user-status')

            .listen('.user.online', (event) => {

                const status = document.getElementById(
                    'user-status-' + event.userId
                );


                if (status) {

                    status.innerHTML =
                        '<span class="text-green-500">🟢 Online</span>';

                }

            })


            .listen('.user.offline', (event) => {

                const status = document.getElementById(
                    'user-status-' + event.userId
                );


                if (status) {

                    status.innerHTML =
                        '<span class="text-gray-400">⚫ Last seen just now</span>';

                }

            });



        /*
        |--------------------------------------------------------------------------
        | REAL-TIME UNREAD MESSAGES
        |--------------------------------------------------------------------------
        */


        window.Echo.channel('chat.{{ auth()->id() }}')

            .listen('MessageSent', (event) => {


                // ID of the person who sent the message
                const senderId = event.message.sender_id;


                // Find that friend's unread badge
                const unreadBadge = document.getElementById(
                    'unread-count-' + senderId
                );


                // If the friend exists on this page
                if (unreadBadge) {


                    // Get current unread count
                    let count =
                        parseInt(unreadBadge.innerText) || 0;


                    // Increase count
                    count++;


                    // Update badge
                    unreadBadge.innerText = count;


                    // Show badge
                    unreadBadge.classList.remove('hidden');

                }

            });

            /*
|--------------------------------------------------------------------------
| REAL-TIME FRIEND REQUESTS
|--------------------------------------------------------------------------
*/

 window.Echo.channel('friend-requests.{{ auth()->id() }}')

    .listen('FriendRequestSent', (event) => {

        const requestBadge = document.getElementById(
            'friend-request-count'
        );

        if (requestBadge) {

            let count = parseInt(requestBadge.innerText) || 0;

            count++;

            requestBadge.innerText = count;

            requestBadge.classList.remove('hidden');

        }

    });


    </script>


</body>

</html>