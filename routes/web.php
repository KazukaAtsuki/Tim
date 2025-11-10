<?php

   use App\Http\Controllers\client\AboutClientController;
   use App\Http\Controllers\Admin\DashboardAdminController;
   use App\Http\Controllers\Admin\GetStartedAdminController;
   use App\Http\Controllers\Admin\ServiceAdminController;
   use App\Http\Controllers\client\HomeClientController;
   use App\Http\Controllers\client\ProductClientController;
   use App\Http\Controllers\client\ProjectClientController;
   use App\Http\Controllers\client\ServiceClientController;
   use Illuminate\Support\Facades\Route;
   use App\Http\Controllers\Admin\AboutAdminController;
   use App\Http\Controllers\Admin\ProjectAdminController;
   use App\Http\Controllers\Admin\ProductAdminController;



   // Public About Page
   Route::get('/', [HomeClientController::class, 'index'])->name('client.home.index');
   Route::get('/about', [AboutClientController::class, 'index'])->name('client.about.index');
   Route::get('/service', [ServiceClientController::class, 'index'])->name('client.service.index');
   Route::get('/projects', [ProjectClientController::class, 'index'])->name('client.project.index');

   //product
   Route::get('/products', [ProductClientController::class, 'index'])->name('client.product.index');
   Route::get('/products/{slug}', [ProductClientController::class, 'show'])->name('client.product.show');


   // Admin management
   Route::prefix('admin')->name('admin.')->group(function () {
       Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');
       Route::get('/service', [ServiceAdminController::class, 'service'])->name('service');
       Route::get('/project', [ProjectAdminController::class, 'project'])->name('project');
       Route::get('/getstarted', [GetStartedAdminController::class, 'index'])->name('getstarted');
       Route::post('/getstarted/submit', [GetStartedAdminController::class, 'submit'])->name('getstarted.submit');
       Route::get('/abouts', [AboutAdminController::class, 'edit'])->name('about.edit');
       Route::get('/abouts', [AboutAdminController::class, 'index'])->name('about');
       Route::put('/abouts', [AboutAdminController::class, 'update'])->name('about.update');

       //Route admin Product
       Route::get('/products', [ProductAdminController::class, 'index'])->name('products.index');
       Route::get('/products/create', [ProductAdminController::class, 'create'])->name('products.create');
       Route::post('/products', [ProductAdminController::class, 'store'])->name('products.store');
       Route::get('/products/{product}/edit', [ProductAdminController::class, 'edit'])->name('products.edit');
       Route::put('/products/{product}', [ProductAdminController::class, 'update'])->name('products.update');
       Route::delete('/products/{product}', [ProductAdminController::class, 'destroy'])->name('products.destroy');
   });