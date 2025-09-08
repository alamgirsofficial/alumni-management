<?php

use App\Models\Event;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserContactController;
use App\Http\Controllers\EventRegistrationController;

// Route::get('/', function () {
//     return view('welcome');
// });


// All Frontend Route include page and other functions whcih is publicly accessible

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-page', [AboutUsController::class, 'index'])->name('about-page');
Route::get('/event-page', [PageController::class, 'events'])->name('event-page');
Route::get('/event/{id}/details', [PageController::class, 'viewEvent'])->name('viewEvent');
Route::get('/blog-page', [PageController::class, 'blogs'])->name('blog-page');
// Route::get('/blog{id}', [PageController::class, 'blogDetails'])->name('blog-details');
Route::get('/blog/{id}', [PageController::class, 'viewPost'])->name('viewPost');

Route::get('/galleries', [PageController::class, 'gallery'])->name('gallery');



Route::get('/contact-page', [ContactController::class, 'contact'])->name('contact-page');
Route::post('/contact/store', [ContactController::class, 'store']);

Route::get('/contact/messages', [ContactController::class, 'index'])->name('contact.messages');
Route::get('/contact/messages/list', [ContactController::class, 'getMessages'])->name('messages.list');





//Event Registration Route
// web.php
Route::get('/event/{id}/register', [EventRegistrationController::class, 'registration'])
                                    ->name('event.registration');
Route::post('/event/{id}/register', [EventRegistrationController::class, 'store'])
                                    ->name('event.register.store')->middleware('auth');















// Backend Route Here sort by Middleware, Module and Prefix


Route::middleware('auth')->group(function () {
    // Profile Completion Routes
    Route::get('/profile/complete', [ProfileController::class, 'showCompleteForm'])->name('profile.complete.form');
    Route::post('/profile/complete/update', [ProfileController::class, 'storeCompleteInfo'])->name('profile.complete.store');


    // Dashboard protected by profile.complete middleware
    Route::middleware('profile.complete')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
    });
});

require __DIR__ . '/auth.php';




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'userProfile'])
                ->name('profile.index')->middleware('profile.complete');
    Route::get('/profile/show', [ProfileController::class, 'show']);
    Route::get('/profile/data', [ProfileController::class, 'getProfileData'])->name('profile.data');  // call data
    Route::put("/profile/update/personal", [ProfileController::class, "updatePersonal"])->name("profile.update.personal");
    Route::get('/profile/edit', [ProfileController::class, 'editProfile'])->name('profile.edit');  //view blade 
    Route::put("/profile/update/education", [ProfileController::class, "updateEducation"])->name("profile.update.education");
    Route::put("/profile/update/professional", [ProfileController::class, "updateProfessional"])->name("profile.update.professional");
    Route::post("/profile/update/interests", [ProfileController::class, "updateInterests"])->name("profile.update.interests");
    Route::put("/profile/update/skills", [ProfileController::class, "updateSkills"])->name("profile.update.skills");



    Route::prefix("profile")->group(function () {});
});


// User Route
Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('profile.complete');
Route::get('/users/list', [UserController::class, 'userList'])->name('users.list')->middleware('profile.complete');
Route::get('/users/{id}/view', [UserController::class, 'userView'])->name('users.view')->middleware('profile.complete');
Route::get('/users/profile-edit', [UserController::class, 'userProfileEdit'])->name('users.editProfile');








// All Page Route 

//Blog Route
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/list', [BlogController::class, 'blogShow'])->name('blogs.list');
Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
Route::post('/blogs/create-post', [BlogController::class, 'createPost'])->name('blogs.store');
Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
Route::put('/blogs/{id}/update', [BlogController::class, 'update'])->name('blogs.update');
Route::delete('/blogs/{id}', [BlogController::class, 'destroy']);

// Event Route Here

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/list', [EventController::class, 'eventShow'])->name('events.list');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events/store', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/events/{id}/update', [EventController::class, 'update'])->name('events.update');
Route::delete('/events/{id}', [EventController::class, 'destroy']);


// about us backend route

 Route::get('/about-us/edit', [AboutUsController::class, 'edit'])->name('about.edit');
 Route::put('/about-us/update', [AboutUsController::class, 'update'])->name('about.update');
// Contact Us Route Here





