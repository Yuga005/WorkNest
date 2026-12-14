<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/customers',[CustomerController::class,'index'])->name('customers.index');

Route::get('/customers/create',[CustomerController::class,'create'])->name('customers.create');

Route::post('/customers',[CustomerController::class,'store'])->name('customers.store');

Route::get('customers/{customer}/edit',[CustomerController::class,'edit'])->name('customers.edit');

Route::put('/customers/{customer}', [CustomerController::class, 'update'])
    ->name('customers.update');

Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
    ->name('customers.destroy');
    
Route::get('/about', function () {
    return 'Welcome to WorkNest!';
});
Route::get('/services',function(){
    return 'WorkNest Services!';
})->name('services.index');
Route::get('/customers/{id}',function($id){
   return 'Customer Id = '.$id;
})->name('customers.show');
Route::get('/welcome/{name?}',function($name='Guest'){
    return 'Welcome '.$name. '!';
});
Route::prefix('admin')->name('admin.')->group(function(){
   Route::get('/dashboard', function () {
       return 'Welcome to Admin Dashboard!';
   })->name('dashboard');
    Route::get('/reports', function () {
       return 'Welcome to Admin Report!';
   })->name('reports');
});