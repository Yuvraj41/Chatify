# 💬 Chatify

**Conversations that feel effortless.**

A real-time, one-to-one chat application built with Laravel, Reverb, Echo and MySQL. Chatify allows users to discover people, establish friendships and exchange messages through a modern dark interface.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-Frontend-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Reverb](https://img.shields.io/badge/Laravel_Reverb-WebSockets-FF2D20?style=for-the-badge)

## ✨ Features

- **Authentication:** Registration, login and logout using Laravel Fortify.
- **People discovery:** Search registered users by name or email.
- **Friend requests:** Send, accept and reject requests with relationship-aware action buttons and application-level duplicate checks.
- **Real-time messaging:** Exchange messages with accepted friends using WebSockets.
- **Notifications:** Live unread-message and incoming friend-request counters on the Friends page.
- **Online presence:** Heartbeat-based activity checks and last-seen timestamps.
- **Message management:** Store chat history, mark messages as read when opening a conversation and delete your own messages.
- **User interface:** Dark-themed landing page, authentication screens, dashboard, friends list, people discovery and chat interface.

## 🛠️ Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Tailwind CSS, JavaScript |
| Database | MySQL / MariaDB |
| Authentication | Laravel Fortify |
| WebSocket server | Laravel Reverb |
| WebSocket client | Laravel Echo, Pusher JS |
| ORM | Eloquent |
| Build tool | Vite |

## 🏗️ How It Works

```mermaid
flowchart TD
    A[Browser / Blade UI] -->|HTTP request| B[Laravel Routes and Controllers]
    B -->|Eloquent ORM| C[(MySQL Database)]
    B -->|Broadcast event| D[Laravel Reverb]
    D -->|WebSocket| E[Laravel Echo]
    E --> F[Update browser UI]
```

When a user sends a message, Laravel checks the friendship, validates the input and stores the message in the database. A `MessageSent` event is broadcast through Reverb. Laravel Echo listens for the event and updates the receiving browser without a manual page refresh.

Friend requests and online-status updates follow a similar event-driven approach.

## 🗄️ Database Design

| Table | Purpose |
| --- | --- |
| `users` | User accounts, online flag and last-seen timestamp |
| `friend_requests` | Sender, receiver and friendship status |
| `messages` | Sender, receiver, message content and read status |

```mermaid
erDiagram
    USERS ||--o{ FRIEND_REQUESTS : sends
    USERS ||--o{ FRIEND_REQUESTS : receives
    USERS ||--o{ MESSAGES : sends
    USERS ||--o{ MESSAGES : receives
```

Friend requests can be `pending`, `accepted` or `rejected`. Messages use an `is_read` flag to track unread messages.

## 📂 Project Structure

```text
app/
├── Actions/Fortify/
├── Events/
│   ├── MessageSent.php
│   ├── FriendRequestSent.php
│   ├── UserOnline.php
│   └── UserOffline.php
├── Http/Controllers/
│   ├── UserController.php
│   ├── FriendRequestController.php
│   ├── MessageController.php
│   └── UserStatusController.php
└── Models/
    ├── User.php
    ├── FriendRequest.php
    └── Message.php
resources/
├── js/
│   ├── app.js
│   ├── bootstrap.js
│   └── echo.js
└── views/
    ├── auth/
    ├── welcome.blade.php
    ├── dashboard.blade.php
    ├── users.blade.php
    ├── friends.blade.php
    ├── friend-requests.blade.php
    └── chat.blade.php
routes/
└── web.php
database/
└── migrations/
```

## 🚀 Local Installation

### Prerequisites

PHP 8.2 or later, Composer, MySQL or MariaDB, Git and Node.js compatible with the project's Vite version (20.19+ or 22.12+).

### 1. Clone and install dependencies

Clone this repository using its GitHub **Code** button, then open the cloned project directory.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

The `cp` command works in Git Bash and Unix shells.

### 2. Configure the database

Create a database named `chat_app` and configure `.env` with your local credentials:

```env
APP_NAME=Chatify
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chat_app
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Configure Reverb

Set the following local environment variables. Replace the example credentials with your own development values.

```env
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=chatify-local
REVERB_APP_KEY=chatify-local-key
REVERB_APP_SECRET=replace-with-your-own-random-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Reverb and Echo are expected to be installed through the repository's Composer and npm dependencies. Never commit your actual `.env` file.

### 4. Run migrations

```bash
php artisan config:clear
php artisan migrate
```

### 5. Start the application

Open three separate terminals in the project directory:

| Terminal | Command |
| --- | --- |
| Laravel | `php artisan serve` |
| Vite | `npm run dev` |
| Reverb | `php artisan reverb:start` |

Visit **http://127.0.0.1:8000**.

## 🧪 Testing the Application

Use two separate browser profiles or a normal and an incognito window. Register two accounts, search for the other user, send and accept a friend request, then exchange messages. Check live notifications, unread counts, presence and message deletion.

## 📚 Key Learning Outcomes

- MVC architecture, routing, middleware and route model binding
- Eloquent relationships, migrations and database queries
- Authentication, validation and authorization checks
- Event-driven programming and WebSocket broadcasting
- Client-side DOM updates and heartbeat-based presence
- Responsive UI development with Blade and Tailwind CSS

## 🔒 Current Scope and Limitations

Chatify is a learning and portfolio project, not a production-hardened messaging service. The current public broadcast channels should be replaced with authorized private channels before public deployment. Realtime message rendering should use safe text insertion rather than interpolating untrusted content into HTML. Friendship authorization and duplicate-request handling should also be hardened and tested for concurrent requests.

Presence is approximate: heartbeat expiry is reflected on page reload, and automatic offline updates on already-open pages may require polling or expiry broadcasts. Message deletion is not synchronized live across both browsers.

## 👨‍💻 Author

**Yuvraj Harsh**

Built as a hands-on Laravel project to explore real-time web application development.
