<?php 
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CityController;

use App\Http\Controllers\LandmarkController;

use App\Http\Controllers\CityRouteController;

// ADMIN ROUTES (city-routes CRUD)

// ADMIN ROUTES
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('city-routes', CityRouteController::class);
});

// PUBLIC ROUTES
Route::get('/routes', [CityRouteController::class, 'publicIndex'])->name('public.routes.index');
Route::get('/routes/{cityRoute}', [CityRouteController::class, 'publicShow'])->name('public.routes.show');

// კალათა (მარტივი გვერდი)
Route::get('/cart', function () {
    return view('city_routes.cart');
})->name('cart.show');






// კალათის გვერდი
Route::get('/cart', function () {
    return view('cart');
})->name('cart.show');




Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('landmarks', LandmarkController::class);
});


// ---------------------
// მხოლოდ admin-ს აქვს წვდომა ქალაქებზე
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('cities', CityController::class);
});
// ---------------------


// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// მთავარი გვერდი
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard (Jetstream/Breeze auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Our Team
Route::get('/ourteam', function () {
    return view('ourteam');
})->name('ourteam');

// Blogs public
Route::get('/blogs', [BlogPageController::class, 'index'])->name('public.blogs.index');
Route::get('/blogs/{blog}', [BlogPageController::class, 'show'])->name('public.blogs.show');

// Drivers (მხოლოდ ავტორიზებულისთვის)
Route::get('/drivers', function () {
    $drivers = User::where('role', 'driver')->get();
    return view('drivers.index', compact('drivers'));
})->middleware(['auth']);

// Admin panel (blogs, drivers…)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', function() {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('blogs', App\Http\Controllers\Admin\BlogController::class);
    Route::resource('drivers', DriverController::class)->except(['show', 'create', 'store']);
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





