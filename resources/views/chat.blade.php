<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        Chat with {{ $user->name }} - Chatify
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-[#08090b] text-white min-h-screen">


    <!-- Main Chat Container -->
    <div class="min-h-screen flex flex-col">


        <!-- ================================= -->
        <!-- HEADER -->
        <!-- ================================= -->

        <header
            class="border-b border-white/10
                   bg-[#08090b]/95
                   backdrop-blur-xl
                   sticky top-0 z-50">


            <div
                class="max-w-6xl mx-auto
                       w-full
                       px-5 md:px-8
                       py-4
                       flex items-center
                       justify-between">


                <!-- Left -->
                <div class="flex items-center gap-4">


                    <!-- Back -->
                    <a
                        href="{{ route('friends.index') }}"
                        class="w-10 h-10
                               rounded-xl
                               border border-white/10
                               bg-white/5
                               flex items-center
                               justify-center
                               text-gray-300
                               hover:bg-white/10
                               hover:text-white
                               transition">

                        ←

                    </a>


                    <!-- Avatar -->
                    <div
                        class="w-11 h-11
                               rounded-full
                               bg-white
                               text-black
                               flex items-center
                               justify-center
                               font-bold">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </div>


                    <!-- User info -->
                    <div>

                        <h1
                            class="font-semibold
                                   text-base md:text-lg">

                            {{ $user->name }}

                        </h1>


                        <div
                            id="user-status"
                            class="text-xs mt-0.5">


                            @if ($user->isOnline())

                                <span class="text-green-400">
                                    🟢 Online
                                </span>

                            @else

                                <span class="text-gray-500">
                                    ⚫ Last seen
                                    {{ $user->last_seen_at?->diffForHumans() ?? 'long ago' }}
                                </span>

                            @endif


                        </div>

                    </div>

                </div>


                <!-- Right -->
                <a
                    href="{{ route('friends.index') }}"
                    class="hidden sm:flex
                           items-center gap-2
                           text-sm
                           text-gray-400
                           hover:text-white
                           transition">

                    Friends

                </a>

            </div>

        </header>



        <!-- ================================= -->
        <!-- CHAT AREA -->
        <!-- ================================= -->

        <main
            class="flex-1
                   w-full
                   max-w-6xl
                   mx-auto
                   px-4 md:px-8
                   py-6">


            <!-- Messages Box -->
            <div
                id="messages-container"
                class="min-h-[calc(100vh-230px)]
                       max-h-[calc(100vh-230px)]
                       overflow-y-auto
                       pr-2
                       space-y-4
                       scroll-smooth">


                @if ($messages->count() == 0)


                    <!-- Empty Chat -->
                    <div
                        id="empty-chat"
                        class="h-full
                               min-h-[calc(100vh-300px)]
                               flex items-center
                               justify-center">


                        <div
                            class="text-center
                                   max-w-md">


                            <div
                                class="w-20 h-20
                                       mx-auto
                                       rounded-3xl
                                       bg-white/5
                                       border border-white/10
                                       flex items-center
                                       justify-center
                                       text-3xl">

                                💬

                            </div>


                            <h2
                                class="text-2xl
                                       font-semibold
                                       mt-6">

                                Start the conversation

                            </h2>


                            <p
                                class="text-gray-500
                                       mt-3">

                                Send a message to
                                {{ $user->name }}
                                and start chatting.

                            </p>


                        </div>

                    </div>


                @else


                    @foreach ($messages as $message)


                        @if ($message->sender_id == auth()->id())


                            <!-- ================================= -->
                            <!-- MY MESSAGE -->
                            <!-- ================================= -->

                            <div
                                id="message-{{ $message->id }}"
                                class="flex justify-end">


                                <div
                                    class="max-w-[80%]
                                           md:max-w-[65%]
                                           flex flex-col
                                           items-end">


                                    <div
                                        class="bg-white
                                               text-black
                                               rounded-2xl
                                               rounded-br-md
                                               px-4 py-3
                                               shadow-lg">


                                        <p
                                            class="text-sm
                                                   leading-relaxed
                                                   break-words">

                                            {{ $message->message }}

                                        </p>


                                    </div>


                                    <div
                                        class="flex items-center
                                               gap-3
                                               mt-1.5
                                               mr-1">


                                        <span
                                            class="text-[11px]
                                                   text-gray-600">

                                            {{ $message->created_at->format('h:i A') }}

                                        </span>


                                        <!-- Delete -->
                                        <form
                                            method="POST"
                                            action="{{ route('messages.destroy', $message) }}"
                                            onsubmit="return confirm('Delete this message?')">

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-[11px]
                                                       text-gray-600
                                                       hover:text-red-400
                                                       transition">

                                                Delete

                                            </button>

                                        </form>


                                    </div>

                                </div>

                            </div>


                        @else


                            <!-- ================================= -->
                            <!-- THEIR MESSAGE -->
                            <!-- ================================= -->

                            <div
                                id="message-{{ $message->id }}"
                                class="flex justify-start">


                                <div
                                    class="max-w-[80%]
                                           md:max-w-[65%]
                                           flex items-start
                                           gap-3">


                                    <!-- Avatar -->
                                    <div
                                        class="hidden sm:flex
                                               w-9 h-9
                                               rounded-full
                                               bg-white/10
                                               border border-white/10
                                               items-center
                                               justify-center
                                               text-xs
                                               font-semibold
                                               flex-shrink-0">

                                        {{ strtoupper(substr($user->name, 0, 1)) }}

                                    </div>


                                    <div>


                                        <div
                                            class="bg-[#17191e]
                                                   border border-white/10
                                                   rounded-2xl
                                                   rounded-bl-md
                                                   px-4 py-3">


                                            <p
                                                class="text-sm
                                                       text-gray-200
                                                       leading-relaxed
                                                       break-words">

                                                {{ $message->message }}

                                            </p>


                                        </div>


                                        <span
                                            class="block
                                                   text-[11px]
                                                   text-gray-600
                                                   mt-1.5
                                                   ml-1">

                                            {{ $message->created_at->format('h:i A') }}

                                        </span>


                                    </div>

                                </div>

                            </div>


                        @endif


                    @endforeach


                @endif


            </div>


        </main>



        <!-- ================================= -->
        <!-- MESSAGE INPUT -->
        <!-- ================================= -->

        <footer
            class="sticky bottom-0
                   border-t border-white/10
                   bg-[#08090b]/95
                   backdrop-blur-xl">


            <div
                class="max-w-6xl mx-auto
                       w-full
                       px-4 md:px-8
                       py-4">


                <form
                    id="message-form"
                    method="POST"
                    action="{{ route('chat.send', $user) }}"
                    class="flex items-end gap-3">


                    @csrf


                    <!-- Input -->
                    <div
                        class="flex-1
                               relative">


                        <textarea
                            id="message-input"
                            name="message"
                            rows="1"
                            required
                            placeholder="Write a message..."
                            class="w-full
                                   resize-none
                                   rounded-2xl
                                   border border-white/10
                                   bg-white/[0.05]
                                   px-5 py-3.5
                                   pr-12
                                   text-sm
                                   text-white
                                   placeholder-gray-600
                                   outline-none
                                   focus:border-white/20
                                   focus:bg-white/[0.07]
                                   transition"></textarea>


                    </div>


                    <!-- Send -->
                    <button
                        type="submit"
                        class="w-12 h-12
                               flex-shrink-0
                               rounded-2xl
                               bg-white
                               text-black
                               flex items-center
                               justify-center
                               font-semibold
                               hover:bg-gray-200
                               active:scale-95
                               transition">

                        ↑

                    </button>


                </form>


                <p
                    class="text-[11px]
                           text-gray-700
                           text-center
                           mt-2">

                    Messages are sent securely through Chatify

                </p>

            </div>

        </footer>


    </div>



    <!-- ================================= -->
    <!-- REALTIME JAVASCRIPT -->
    <!-- ================================= -->

    <script type="module">


        /*
        |--------------------------------------------------------------------------
        | MESSAGE CONTAINER
        |--------------------------------------------------------------------------
        */

        const messagesContainer =
            document.getElementById('messages-container');


        /*
        |--------------------------------------------------------------------------
        | SCROLL TO BOTTOM
        |--------------------------------------------------------------------------
        */

        function scrollToBottom() {

            if (messagesContainer) {

                messagesContainer.scrollTop =
                    messagesContainer.scrollHeight;

            }

        }


        scrollToBottom();



        /*
        |--------------------------------------------------------------------------
        | MESSAGE FORM
        |--------------------------------------------------------------------------
        */

        const messageForm =
            document.getElementById('message-form');

        const messageInput =
            document.getElementById('message-input');


        /*
        |--------------------------------------------------------------------------
        | AUTO RESIZE TEXTAREA
        |--------------------------------------------------------------------------
        */

        messageInput.addEventListener('input', () => {

            messageInput.style.height = 'auto';

            messageInput.style.height =
                Math.min(messageInput.scrollHeight, 140) + 'px';

        });


        /*
        |--------------------------------------------------------------------------
        | ENTER TO SEND
        |--------------------------------------------------------------------------
        */

        messageInput.addEventListener('keydown', (event) => {

            if (
                event.key === 'Enter' &&
                !event.shiftKey
            ) {

                event.preventDefault();

                messageForm.submit();

            }

        });



        /*
        |--------------------------------------------------------------------------
        | REALTIME MESSAGES
        |--------------------------------------------------------------------------
        */

        window.Echo.channel(
            'chat.{{ auth()->id() }}'
        )

        .listen('MessageSent', (event) => {


            const message =
                event.message;


            // Don't display messages that
            // were sent to another conversation
            if (
                message.sender_id != {{ $user->id }} &&
                message.receiver_id != {{ $user->id }}
            ) {

                return;

            }


            // Remove empty state
            const emptyChat =
                document.getElementById('empty-chat');

            if (emptyChat) {

                emptyChat.remove();

            }


            // Create message wrapper
            const wrapper =
                document.createElement('div');


            // Message sent by me
            if (
                message.sender_id ==
                {{ auth()->id() }}
            ) {


                wrapper.className =
                    'flex justify-end';


                wrapper.innerHTML = `

                    <div
                        class="max-w-[80%] md:max-w-[65%]
                               flex flex-col items-end">

                        <div
                            class="bg-white
                                   text-black
                                   rounded-2xl
                                   rounded-br-md
                                   px-4 py-3
                                   shadow-lg">

                            <p class="text-sm leading-relaxed break-words">
                                ${message.message}
                            </p>

                        </div>

                        <span
                            class="text-[11px]
                                   text-gray-600
                                   mt-1.5
                                   mr-1">

                            Just now

                        </span>

                    </div>

                `;


            } else {


                // Message received
                wrapper.className =
                    'flex justify-start';


                wrapper.innerHTML = `

                    <div
                        class="max-w-[80%] md:max-w-[65%]
                               flex items-start gap-3">

                        <div
                            class="hidden sm:flex
                                   w-9 h-9
                                   rounded-full
                                   bg-white/10
                                   border border-white/10
                                   items-center
                                   justify-center
                                   text-xs
                                   font-semibold
                                   flex-shrink-0">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>

                        <div>

                            <div
                                class="bg-[#17191e]
                                       border border-white/10
                                       rounded-2xl
                                       rounded-bl-md
                                       px-4 py-3">

                                <p
                                    class="text-sm
                                           text-gray-200
                                           leading-relaxed
                                           break-words">

                                    ${message.message}

                                </p>

                            </div>

                            <span
                                class="block
                                       text-[11px]
                                       text-gray-600
                                       mt-1.5
                                       ml-1">

                                Just now

                            </span>

                        </div>

                    </div>

                `;

            }


            messagesContainer.appendChild(wrapper);


            scrollToBottom();

        });



        /*
        |--------------------------------------------------------------------------
        | ONLINE / OFFLINE STATUS
        |--------------------------------------------------------------------------
        */

        window.Echo.channel('user-status')

        .listen('.user.online', (event) => {


            if (
                event.userId ==
                {{ $user->id }}
            ) {

                const status =
                    document.getElementById('user-status');


                if (status) {

                    status.innerHTML =
                        '<span class="text-green-400">🟢 Online</span>';

                }

            }

        })


        .listen('.user.offline', (event) => {


            if (
                event.userId ==
                {{ $user->id }}
            ) {

                const status =
                    document.getElementById('user-status');


                if (status) {

                    status.innerHTML =
                        '<span class="text-gray-500">⚫ Last seen just now</span>';

                }

            }

        });



        /*
        |--------------------------------------------------------------------------
        | MARK USER ONLINE
        |--------------------------------------------------------------------------
        */

        fetch('/user/online', {

            method: 'POST',

            headers: {

                'X-CSRF-TOKEN':
                    '{{ csrf_token() }}',

                'Accept':
                    'application/json'

            }

        });



        /*
        |--------------------------------------------------------------------------
        | MARK USER OFFLINE
        |--------------------------------------------------------------------------
        */

        window.addEventListener('beforeunload', () => {


            fetch('/user/offline', {

                method: 'POST',

                keepalive: true,

                headers: {

                    'X-CSRF-TOKEN':
                        '{{ csrf_token() }}',

                    'Accept':
                        'application/json'

                }

            });

        });


    </script>


</body>

</html>