# Laravel Post Management System

A complete, beginner-friendly Laravel application built with standard Laravel practices, Eloquent ORM, Blade templates, and TailwindCSS.

This system includes authentication, full CRUD capabilities for posts, image uploads, search, filtering, and a clean, responsive UI with form validations.

---

## Step-by-Step Implementation Guide

Follow this guide to rebuild the project from scratch.

### Step 1: Create the Laravel Project

Open your terminal and run the following command to create a new Laravel project:
```bash
composer create-project laravel/laravel laravel-mine
cd laravel-mine
```

### Step 2: Configure the Database (.env)

Open the `.env` file and configure your database settings. (Example for MySQL):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravelmine
DB_USERNAME=root
DB_PASSWORD=your_password_here
```
*(Note: You can run `php artisan migrate` later, and if the database doesn't exist, Laravel will prompt you to create it.)*

### Step 3: Install & Configure TailwindCSS

Since Laravel uses Vite, we will install **TailwindCSS v4**:

1. **Install dependencies:**
```bash
npm install -D tailwindcss @tailwindcss/vite postcss autoprefixer
```

2. **Configure Vite (`vite.config.js`):**
Ensure the `@tailwindcss/vite` plugin is imported and added to the plugins array.
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

3. **Update CSS (`resources/css/app.css`):**
Replace the contents with the new Tailwind v4 import:
```css
@import "tailwindcss";
```

### Step 4: Create the Post Model & Migration

Run the artisan command to generate the `Post` model alongside its database migration:
```bash
php artisan make:model Post -m
```

**1. Update the Migration:**
Go to `database/migrations/xxxx_xx_xx_xxxxxx_create_posts_table.php` and add columns:
```php
public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('body');
        $table->string('image')->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}
```

**2. Run the Migrations:**
```bash
php artisan migrate
```

### Step 5: Define Eloquent Relationships & Fillables

**1. Update `app/Models/Post.php`:**
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'body', 'image', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

**2. Update `app/Models/User.php`:**
Add the `posts` relationship:
```php
public function posts()
{
    return $this->hasMany(Post::class);
}
```

### Step 6: Create Controllers

Generate the controllers for Users and Posts:
```bash
php artisan make:controller UserController
php artisan make:controller PostController
```

**1. `app/Http/Controllers/UserController.php`**
Add the `register`, `login`, and `logout` logic:
```php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request) {
        $incomingFields = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed']
        ]);

        $incomingFields['password'] = Hash::make($incomingFields['password']);
        $user = User::create($incomingFields);
        Auth::login($user);

        return redirect('/')->with('success', 'Registered successfully.');
    }

    public function login(Request $request) {
        $incomingFields = $request->validate([
            'loginname' => 'required',
            'loginpassword' => 'required'
        ]);

        if (Auth::attempt(['name' => $incomingFields['loginname'], 'password' => $incomingFields['loginpassword']])) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Logged in.');
        }
        return redirect('/')->with('error', 'Invalid login.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out.');
    }
}
```

**2. `app/Http/Controllers/PostController.php`**
Implement CRUD, filtering, searching, and image logic:
```php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request) {
        $query = Post::query();

        if ($request->has('filter') && $request->filter === 'mine' && Auth::check()) {
            $query->where('user_id', Auth::id());
        }

        $request->sort === 'oldest' ? $query->oldest() : $query->latest();

        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)->orWhere('body', 'like', $searchTerm);
            });
        }

        $posts = $query->paginate(10)->withQueryString();
        return view('home', compact('posts'));
    }

    public function store(Request $request) {
        $incomingFields = $request->validate([
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $incomingFields['image'] = $request->file('image')->store('posts', 'public');
        }

        $incomingFields['user_id'] = Auth::id();
        Post::create($incomingFields);

        return redirect('/')->with('success', 'Post created.');
    }

    public function edit(Post $post) {
        if (Auth::id() !== $post->user_id) abort(403);
        return view('edit-post', compact('post'));
    }

    public function update(Post $post, Request $request) {
        if (Auth::id() !== $post->user_id) abort(403);

        $incomingFields = $request->validate([
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) Storage::disk('public')->delete($post->image);
            $incomingFields['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($incomingFields);
        return redirect('/')->with('success', 'Post updated.');
    }

    public function destroy(Post $post) {
        if (Auth::id() !== $post->user_id) abort(403);
        if ($post->image) Storage::disk('public')->delete($post->image);
        $post->delete();
        return redirect('/')->with('success', 'Post deleted.');
    }
}
```

### Step 7: Define Routes

Open `routes/web.php` and map your controller methods:
```php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::post('/create-post', [PostController::class, 'store']);
    Route::get('/edit-post/{post}', [PostController::class, 'edit']);
    Route::put('/edit-post/{post}', [PostController::class, 'update']);
    Route::delete('/delete-post/{post}', [PostController::class, 'destroy']);
});
```

### Step 8: Setup Storage Link for Images

To allow public access to uploaded images, generate a storage link:
```bash
php artisan storage:link
```

### Step 9: Create Blade Views

Create a `layouts` folder inside `resources/views/` and construct your blades.

**1. `resources/views/layouts/app.blade.php`**
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <!-- Navigation Bar & Flash Messages (Success/Error) -->
    @yield('content')
</body>
</html>
```

**2. `resources/views/home.blade.php`**
This page acts as the dashboard. It contains:
- `@guest` directives wrapping Registration and Login forms.
- `@auth` directives wrapping the Create Post form.
- A search and filter bar using simple HTML `<form>` targeting `GET /`.
- A `@foreach($posts as $post)` loop rendering standard responsive Tailwind cards with the user's data, formatted dates, text excerpt, and conditional Edit/Delete buttons if the authenticated user owns the post (`Auth::id() === $post->user_id`).

**3. `resources/views/edit-post.blade.php`**
An authorized view populated with existing data using the `old()` helper.
Example Form Input:
```html
<input type="text" name="title" value="{{ old('title', $post->title) }}">
```
Remember to use `@method('PUT')` inside the form to properly hit the route.

### Step 10: Build Assets and Serve

Finally, compile the Tailwind CSS using Vite and start the Laravel development server:
```bash
npm run dev
php artisan serve
```

---

### Key Requirements Satisfied:
* **Tailwind Highlights:** Used Blade `@error` directives to append `border-red-500` classes to inputs upon validation failure.
* **Security:** CSRF `@csrf` tokens placed on every mutating form, authentication middleware locking down routes, controller-level `user_id` gate checks.
* **Image Management:** Safe replacement/deletion of local storage files when an entity is deleted or updated.
