<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;
use App\Models\Car;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/colors', function () {
    $colorsArray = ['red', 'blue', 'green', 'yellow'];

    if (view()->exists('colors')) {
        return view('colors', ['colors' => $colorsArray]);
    }

    return "Fails resources/views/colors.blade.php netika atrasts!";
});

Route::get('posts', [PostController::class, 'index'])->name('posts.index');
Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('posts', [PostController::class, 'store'])->name('posts.store');
Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('posts/{post}', [PostController::class, 'update'])->name('posts.update');
Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
Route::view('/about', 'about.index')->name('about.index');
Route::patch('/posts/{post}/status', [PostController::class, 'updateStatus'])->name('posts.updateStatus');
Route::patch('/contacts/{contact}/status', [ContactController::class, 'updateStatus'])->name('contacts.updateStatus');

Route::get('/display-car', function () {

    $car = Car::create(
        'Ford',
        'Mustang',
        1969,
        'Melna'
    );

    return view('cars.show', [
        'car' => [
            'brand' => $car->brand,
            'model' => $car->model,
            'year' => $car->year,
            'color' => $car->color,
        ]
    ]);
});



Route::get('/display-cars', function () {

    $cars = [];

    $cars[] = Car::create('Toyota', 'Corolla', 2022, 'Sarkana');
    $cars[] = Car::create('BMW', '320i', 2021, 'Melna');
    $cars[] = Car::create('Audi', 'A4', 2023, 'Balta');


    $carsArray = array_map(function ($car) {
        return [
            'brand' => $car->brand,
            'model' => $car->model,
            'year' => $car->year,
            'color' => $car->color,
        ];
    }, $cars);

    return view('cars.index', [
        'cars' => $carsArray
    ]);
});





