<?php




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Public\IndexController::class, 'index']) ->name('index');


Route::get('/search', [\App\Http\Controllers\Public\SearchController::class, 'indexSearch'])->name('search.index');


Route::get('/order/{id}', [\App\Http\Controllers\User\UserDashboardController::class, 'showOrder'])->name('user.order.show');



Route::get('/show-products' , [\App\Http\Controllers\Public\ProductShowAllcontroller::class , 'ShowAll'])->name('products.showAll');

Route::get('/category/{id}/products' , [App\Http\Controllers\Public\ProductIndexController::class , 'ProductShow'])->name('product.category');
Route::get('/show-product/{slug}' , [App\Http\Controllers\Public\ProductInfoController::class , 'ShowProductInfo'])->name('product.show');

Route::get('/faq' , [\App\Http\Controllers\Public\FaqController::class , 'indexFaq'])->name('faq.show');
Route::get('/contact' , [\App\Http\Controllers\Public\ContactController::class , 'indexContact'])->name('contact.show');
Route::get('/about-us' , [\App\Http\Controllers\Public\AboutUsController::class , 'indexAboutUs'])->name('about.show');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\User\UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/user/address', [\App\Http\Controllers\Public\AddressController::class, 'store'])->name('address.store');
    Route::post('payment' , [\App\Http\Controllers\Payment\PaymentController::class , 'Payment'])->name('cart.payment');
    Route::get('payment/callback' , [\App\Http\Controllers\Payment\PaymentController::class , 'CallBack'])->name('payment.callback');

    Route::post('/products/{product}/reviews', [\App\Http\Controllers\Public\ReviewController::class, 'store'])
        ->name('reviews.store');


    Route::post('/wishlist/toggle', [\App\Http\Controllers\Public\WishlistController::class, 'toggle'])
        ->name('wishlist.toggle');

    Route::get('/wishlist', [\App\Http\Controllers\Public\WishlistController::class, 'index'])
        ->name('wishlist.index');



});


Route::get('/blogs', [\App\Http\Controllers\User\BlogUserController::class, 'index'])->name('blog.index');
Route::get('/blog/search', [\App\Http\Controllers\User\BlogUserController::class, 'search'])->name('blog.search');
Route::get('/blog/{title}', [\App\Http\Controllers\User\BlogUserController::class, 'show'])->name('blog.show');


Route::get('/cart', [\App\Http\Controllers\Cart\CartController::class, 'cart'])->name('cart.index');
Route::post('/cart/add/{product}', [\App\Http\Controllers\Cart\CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update-quantity', [\App\Http\Controllers\Cart\CartController::class, 'updateQuantity'])->name('cart.updateQuantity');
Route::delete('/cart/delete/{product}' , [\App\Http\Controllers\Cart\CartController::class , 'cartDelete'])->name('cart.destroy');



Route::post('/cart/save-address', [\App\Http\Controllers\Cart\CartController::class, 'saveAddress'])->name('cart.saveAddress');


Route::middleware(['auth'])->group(function() {
    Route::get('tickets', [\App\Http\Controllers\Ticket\TicketController::class,'indexTicket'])->name('tickets.index');
    Route::get('tickets/create', [\App\Http\Controllers\Ticket\TicketController::class,'create'])->name('tickets.create');
    Route::post('tickets', [\App\Http\Controllers\Ticket\TicketController::class,'store'])->name('tickets.store');

    Route::get('tickets/{ticket}', [\App\Http\Controllers\Ticket\TicketController::class,'show'])->name('tickets.show');
    Route::post('tickets/{ticket}/reply', [\App\Http\Controllers\Ticket\TicketController::class,'reply'])->name('tickets.reply');
    Route::get('tickets/{ticket}/messages', [\App\Http\Controllers\Ticket\TicketController::class,'fetchMessages'])->name('tickets.fetch');
    Route::post('/tickets/{ticket}/read', [\App\Http\Controllers\Ticket\TicketController::class, 'markAsRead'])->name('tickets.read');

});





Route::post('/wishlist/toggle/{product}', [\App\Http\Controllers\Public\WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::get('/wishlist', [\App\Http\Controllers\Public\WishlistController::class, 'index'])->name('wishlist.index');
