# Realtime Notifier – Laravel 11 + Queue + Pusher

This project is a simple real-time notification / message board system built with:

- PHP 8.2
- Laravel 11
- MySQL (messages storage)
- Queue (database driver)
- Pusher Channels (WebSockets)
- Simple HTML + JS frontend

Flow:

1. Client calls `POST /api/messages` with `sender_id` and `message`
2. Laravel stores the message in MySQL
3. A queued job processes the message in the background
4. After processing, an event is broadcast over Pusher
5. All connected clients receive the message in real time

---

## Requirements

- PHP 8.2+
- Composer
- MySQL
- Node.js (optional, only if you want to build assets with Vite)
- Git
- Pusher account (free)

---

## 1. Clone the Repository

```bash
git clone https://github.com/<your-username>/realtime-notifier.git
cd realtime-notifier
