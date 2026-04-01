# Personal AI Assistant with Laravel

A personal AI assistant built with [Laravel](https://laravel.com) and the [Laravel AI SDK](https://laravel.com/docs/ai). This is the companion repo for the YouTube video: **[Video link coming soon]**

> **Note:** This is an MVP built for the video — a starting point to show what's possible, not a production-ready application.

## What It Does

An AI-powered personal assistant that can:

- 🔍 **Search the web** for real-time information
- 🕐 **Tell the local time**
- 📅 **Read your calendar** (ICS format)
- 📝 **Read and write files** (including its own soul/personality)
- ⏰ **Schedule recurring tasks**
- 💬 **Send Telegram messages**
- 🐚 **Run shell commands** (with safety restrictions)
- 🐙 **Create GitHub repos** and push code
- 🚀 **Deploy to Laravel Cloud**
- 🧠 **Remember conversations** across sessions

## Quick Start

```bash
git clone https://github.com/christophrumpel/laravel-ai-assistant.git
cd laravel-ai-assistant
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

Add your API key to `.env`:

```
ANTHROPIC_API_KEY=your-key-here
```

Start chatting:

```bash
php artisan chat
```

## Telegram Bot (Optional)

To connect the assistant to Telegram:

1. Create a bot via [@BotFather](https://t.me/BotFather)
2. Add to `.env`:
   ```
   TELEGRAM_BOT_TOKEN=your-bot-token
   TELEGRAM_CHAT_ID=your-chat-id
   ```
3. Deploy to a public server (e.g. [Laravel Forge](https://forge.laravel.com) or [Laravel Cloud](https://cloud.laravel.com))
4. Register the webhook:
   ```bash
   php artisan telegram:set-webhook https://your-domain.com
   ```

## Scheduled Tasks

The assistant can schedule daily tasks. To run them, add this to your server's crontab:

```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

And register the task runner in `routes/console.php` or your scheduler.

## Customization

On first chat, the assistant will ask about your preferences and save them to `storage/app/soul.md`. You can edit this file anytime to change its personality and instructions.

## License

MIT
