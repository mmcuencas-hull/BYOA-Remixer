# Remixer - Blog to Tweet Generator

A Laravel web application that helps you convert blog posts into engaging tweets using ChatGPT. Paste your blog post content, generate multiple tweet variations, and manage them all in one place.

## Features

- ✅ **User Authentication** - Secure login and registration system
- ✅ **Blog Post Management** - Create, edit, view, search, and archive blog posts
- ✅ **AI-Powered Tweet Generation** - Generate 10 unique tweets from blog content using ChatGPT
- ✅ **Tweet Management** - Edit, mark as posted/discarded, copy to clipboard, and regenerate tweets
- ✅ **Character Limit Enforcement** - Automatic 280-character limit with validation
- ✅ **No Hashtags/Mentions** - Automatically removes hashtags and mentions from tweets
- ✅ **Search Functionality** - Search through your blog posts by title or content
- ✅ **Modern UI** - Beautiful, responsive design optimized for mobile and desktop
- ✅ **Archive System** - Archive posts you no longer need without deleting them

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (or MySQL/PostgreSQL)
- OpenAI API key

## Installation

1. **Clone the repository and install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure your OpenAI API key:**
   Add to your `.env` file:
   ```
   OPENAI_API_KEY=your_openai_api_key_here
   ```

4. **Run migrations:**
   ```bash
   php artisan migrate
   ```

5. **Build assets:**
   ```bash
   npm run build
   ```
   Or for development:
   ```bash
   npm run dev
   ```

6. **Start the server:**
   ```bash
   php artisan serve
   ```

7. **Visit the application:**
   Open http://localhost:8000 in your browser and register a new account.

## Usage

1. **Create a Blog Post:**
   - Click "New Post" in the navigation
   - Paste your blog post content (title is optional)
   - Click "Save Post"

2. **Generate Tweets:**
   - View your post
   - Click "Generate 10 Tweets" button
   - Wait for ChatGPT to generate tweets (may take a few seconds)

3. **Manage Tweets:**
   - Edit tweets directly in the textarea (auto-saves)
   - Click "Copy" to copy tweet to clipboard
   - Click "Mark Posted" when you've posted it
   - Click "Discard" for tweets you don't want
   - Click "Generate Another Tweet" for more variations

4. **Search Posts:**
   - Use the search bar on the posts index page
   - Search by title or content

5. **Archive Posts:**
   - Click "Archive" on any post
   - Archived posts won't appear in your main list

## Technical Stack

- **Backend:** Laravel 12
- **Frontend:** Blade templates with Tailwind CSS 4
- **Database:** SQLite (configurable)
- **AI Integration:** OpenAI API (gpt-4o-mini model)
- **Asset Bundling:** Vite

## Project Structure

- `app/Http/Controllers/` - Application controllers
- `app/Models/` - Eloquent models
- `app/Services/` - Business logic (ChatGPTService)
- `app/Policies/` - Authorization policies
- `database/migrations/` - Database migrations
- `resources/views/` - Blade templates
- `routes/web.php` - Application routes

## Configuration

Key environment variables:
- `OPENAI_API_KEY` - Your OpenAI API key (required)
- `APP_URL` - Application URL
- `DB_CONNECTION` - Database connection (default: sqlite)

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
