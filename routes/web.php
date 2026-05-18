<?php

use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortofoliosController;
use App\Http\Controllers\SaranasController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TextLinkController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use App\Models\Page;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are ldazmioaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AppController::class, 'index'])->name('home');

Route::get('/home-slider', [SliderController::class, 'index'])->name('home-slider')->middleware('auth');
Route::get('add-slider', [SliderController::class, 'create']);
Route::post('store-slider', [SliderController::class, 'store']);
Route::get('edit-slider/{id}', [SliderController::class, 'edit']);
Route::put('update-slider/{id}', [SliderController::class, 'update']);
Route::delete('/slider/destroy/{id}', [SliderController::class, 'destroy'])->name('slider.destroy')->middleware('auth');

Route::get('/berita', [AppController::class, 'berita']);

Route::get('/detail/{slug}', [AppController::class, 'detail']);

Route::get('/blog', [BlogController::class, 'index'])->name('blog');

Route::get('/about', function () {
    return view('about.about');
});

Route::get('/visi', function () {
    return view('visi.visi');
});


Route::get('/kontak', function () {
    return view('kontak.kontak');
});
Route::get('/portofolio', [AppController::class, 'portofolio'])->name('portofolio');
Route::get('/search', 'App\Http\Controllers\ArtikelController@search')->name('search');
Route::get('/detail/{slug}', [ArtikelController::class, 'detail']);
Route::get('/searchyt', 'App\Http\Controllers\YoutubeController@searchyt')->name('searchyt');

Route::get('/youtube', [AppController::class, 'youtube']);


Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('pages', AdminPageController::class);
    });

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pages', AdminPageController::class);
        Route::resource('menus', AdminMenuController::class)
            ->only(['index', 'create', 'edit', 'store', 'update', 'destroy']);
    });

Route::get('admin/pages/toggle/{id}', [AdminPageController::class, 'toggle'])
    ->name('admin.pages.toggle');

Route::middleware(['auth', 'session.timeout'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog');
    Route::get('/portofolios', [PortofoliosController::class, 'index'])->name('portofolios');
    Route::get('/video', [VideoController::class, 'index'])->name('video');
});

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::get('/blog', [BlogController::class, 'index'])->name('blog')->middleware('auth');
Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create')->middleware('auth');
Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.store')->middleware('auth');
Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit')->middleware('auth');
Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('blog.update')->middleware('auth');
Route::delete('/blog/destroy/{id}', [BlogController::class, 'destroy'])->name('blog.destroy')->middleware('auth');

Route::get('/portofolios', [PortofoliosController::class, 'index'])->name('portofolios')->middleware('auth');
Route::post('/portofolios/store', [PortofoliosController::class, 'store'])->name('portofolios.store')->middleware('auth');
Route::post('/portofolios/update/{id}', [PortofoliosController::class, 'update'])->name('portofolios.update')->middleware('auth');
Route::delete('/portofolios/destroy/{id}', [PortofoliosController::class, 'destroy'])->name('portofolios.destroy')->middleware('auth');

Route::get('/video', [VideoController::class, 'index'])->name('video')->middleware('auth');
Route::post('/video/store', [videoController::class, 'store'])->name('video.store')->middleware('auth');
Route::post('/video/update/{id}', [videoController::class, 'update'])->name('video.update')->middleware('auth');
Route::delete('/video/destroy/{id}', [videoController::class, 'destroy'])->name('video.destroy')->middleware('auth');

Route::get('/saranas', [SaranasController::class, 'index'])->name('saranas')->middleware('auth');
Route::post('/saranas/store', [SaranasController::class, 'store'])->name('saranas.store')->middleware('auth');
Route::post('/saranas/update/{id}', [SaranasController::class, 'update'])->name('saranas.update')->middleware('auth');
Route::delete('/saranas/destroy{id}', [SaranasController::class, 'destroy'])->name('saranas.destroy')->middleware('auth');

Route::get('/form', [TextLinkController::class, 'index'])->name('form')->middleware('auth');
Route::post('/form/store', [TextLinkController::class, 'store'])->name('text-link.store')->middleware('auth');
Route::delete('/form/{id}', [TextLinkController::class, 'destroy'])->name('text-link.destroy')->middleware('auth');
Route::put('/form/{id}', [TextLinkController::class, 'update'])->name('text-link.update')->middleware('auth');

Route::get('/page', [AdminPageController::class, 'index'])->name('page.index')->middleware('auth');
Route::post('/form/store', [AdminPageController::class, 'store'])->name('text-link.store')->middleware('auth');
Route::delete('/form/{id}', [AdminPageController::class, 'destroy'])->name('text-link.destroy')->middleware('auth');
Route::put('/form/{id}', [AdminPageController::class, 'update'])->name('text-link.update')->middleware('auth');


Route::get('/admin/produk', [ProductController::class, 'index'])->name('produk.index')->middleware('auth');
Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create')->middleware('auth');
Route::post('/produk/store', [ProductController::class, 'store'])->name('produk.store')->middleware('auth');
Route::get('/admin/produk/edit/{id}', [ProductController::class, 'edit'])->name('produk.edit');
Route::post('/admin/produk/update/{id}', [ProductController::class, 'update'])->name('produk.update');
Route::get('/admin/produk/delete/{id}', [ProductController::class, 'destroy'])->name('produk.delete')->middleware('auth');
Route::get('/produk', [ProductController::class, 'allProducts'])->name('produk.all');
Route::get('/produk/{slug}', [ProductController::class, 'detail'])->name('produk.detail');

Route::resource('testimonials', TestimonialController::class);

Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();
    return view('page.show', compact('page'));
})->where('slug', '^(?!produk|admin|login|blog|portofolios|video|dashboard).*$');

Route::post('/kirim-pesan', [PesanController::class, 'kirim'])->name('pesan.kirim');
