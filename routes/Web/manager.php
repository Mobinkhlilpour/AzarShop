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

Route::get('/', [\App\Http\Controllers\Admin\AdminIndexController::class , 'index'])->name('admin');


Route::get('/Show', [\App\Http\Controllers\Public\ProductIndexController::class , 'ProductShow']);
Route::get('/ShowAll', [\App\Http\Controllers\Admin\Product\ProductShowAllController::class , 'indexProduct'])->name('admin.products.showall');



Route::get('/Settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.Settings');
Route::post('/Settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.Settings.update');

Route::get('/categories', [\App\Http\Controllers\Admin\Category\CategoryIndexController::class , 'indexCategory'])->name('categories');


Route::get('/add-category', [\App\Http\Controllers\Admin\Category\CategoryStoreController::class , 'CraetCategoryShow']);
Route::post('/add-category', [\App\Http\Controllers\Admin\Category\CategoryStoreController::class , 'CraetCategory'])->name('category.creat');


Route::get('/edit-category/{slug}', [\App\Http\Controllers\Admin\Category\CategoryUpdateController::class , 'EditCategoryShow'])->name('categoryShow.edit');
Route::put('/edit-category/{slug}', [\App\Http\Controllers\Admin\Category\CategoryUpdateController::class , 'EditCategory'])->name('category.edit');

Route::get('/category/{slug}/products', [App\Http\Controllers\Admin\Category\CategoryProductController::class, 'show'])
    ->name('category.products');

Route::delete('/delete-category/{slug}', [\App\Http\Controllers\Admin\Category\CategoryDestoryController::class , 'DeleteCategory'])->name('category.delete');



Route::get('/add-product', [\App\Http\Controllers\Admin\Product\ProductStoreController::class , 'CraetProductShow']) ->name('products.create.show');
Route::post('/add-product', [\App\Http\Controllers\Admin\Product\ProductStoreController::class , 'CraetProduct'])->name('product.creat');


Route::get('/edit-product/{slug}', [\App\Http\Controllers\Admin\Product\ProductUpdateController::class , 'EditProductShow'])->name('productShow.edit');
Route::put('/edit-product/{slug}', [\App\Http\Controllers\Admin\Product\ProductUpdateController::class , 'EditProduct'])->name('product.update');
Route::delete('product/main-image/{product}', [\App\Http\Controllers\Admin\Product\ProductUpdateController::class, 'deleteMainImage'])->name('product.mainImage.delete');
Route::delete('product/image/{image}', [\App\Http\Controllers\Admin\Product\ProductUpdateController::class, 'deleteImage'])->name('product.image.delete');

Route::name('admin.')->group(function () {
    Route::get('reviews', [\App\Http\Controllers\Admin\Product\AdminReviewController::class, 'indexReview'])->name('reviews.index');
    Route::patch('reviews/{review}/approve', [\App\Http\Controllers\Admin\Product\AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('reviews/{review}', [\App\Http\Controllers\Admin\Product\AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});


Route::delete('/delete-product/{product}', [\App\Http\Controllers\Admin\Product\ProductDestoryController::class , 'DeleteProduct'])->name('product.delete');

Route::get('/colors-sizes', [\App\Http\Controllers\Admin\ColorAndSize\ColorController::class, 'index'])->name('admin.colors-sizes');
Route::post('/colors', [\App\Http\Controllers\Admin\ColorAndSize\ColorController::class, 'store'])->name('admin.colors.store');
Route::delete('/colors/{color}', [\App\Http\Controllers\Admin\ColorAndSize\ColorController::class, 'destroy'])->name('admin.colors.destroy');
Route::post('/admin/colors/seed', [\App\Http\Controllers\Admin\ColorAndSize\ColorController::class, 'seed'])->name('admin.colors.seed');
Route::post('/sizes', [\App\Http\Controllers\Admin\ColorAndSize\SizeController::class, 'store'])->name('admin.sizes.store');
Route::delete('/sizes/{size}', [\App\Http\Controllers\Admin\ColorAndSize\SizeController::class, 'destroy'])->name('admin.sizes.destroy');
Route::post('/admin/sizes/seed', [\App\Http\Controllers\Admin\ColorAndSize\SizeController::class, 'seed'])->name('admin.sizes.seed');

Route::get('/panel/chart', [\App\Http\Controllers\Admin\Panel\ChartController::class , 'ShowChart'])->name('chartShow');
Route::get('/panel/forms', [\App\Http\Controllers\Admin\Panel\FormController::class , 'ShowForms'])->name('formShow');





Route::name('admin.')->group(function() {
    Route::get('tickets', [\App\Http\Controllers\Admin\Panel\AdminTicketController::class,'index'])->name('tickets.index');
    Route::get('tickets/{ticket}', [\App\Http\Controllers\Admin\Panel\AdminTicketController::class,'show'])->name('tickets.show');
    Route::post('tickets/{ticket}/reply', [\App\Http\Controllers\Admin\Panel\AdminTicketController::class,'reply'])->name('tickets.reply');
    Route::post('tickets/{ticket}/change-status', [\App\Http\Controllers\Admin\Panel\AdminTicketController::class,'changeStatus'])->name('tickets.changeStatus');
    Route::get('tickets/{ticket}/messages', [\App\Http\Controllers\Admin\Panel\AdminTicketController::class,'fetchMessages'])->name('tickets.messages');
});


Route::get('/orders', [\App\Http\Controllers\Admin\Order\OrderController::class, 'orderindex'])->name('admin.orders.index');
Route::get('/orders/{order}', [\App\Http\Controllers\Admin\Order\OrderController::class, 'show'])->name('admin.orders.show');
Route::post('/orders/{order}/tracking', [\App\Http\Controllers\Admin\Order\OrderController::class, 'updateTracking'])->name('admin.orders.updateTracking');
Route::post('/orders/{order}/ready', [\App\Http\Controllers\Admin\Order\OrderController::class, 'toggleReady'])->name('admin.orders.toggleReady');

Route::get('/orders/export/pdf', [\App\Http\Controllers\Admin\Order\OrderController::class, 'exportPdf'])->name('admin.orders.export.pdf');




Route::name('admin.')->group(function () {
    Route::get('/blog', [\App\Http\Controllers\Admin\Blog\BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [\App\Http\Controllers\Admin\Blog\BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog/store', [\App\Http\Controllers\Admin\Blog\BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/edit/{id}', [\App\Http\Controllers\Admin\Blog\BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/update/{id}', [\App\Http\Controllers\Admin\Blog\BlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog/delete/{id}', [\App\Http\Controllers\Admin\Blog\BlogController::class, 'destroy'])->name('blog.destroy');
});





Route::get('/users', [\App\Http\Controllers\Admin\Panel\UserAdminController::class, 'index'])->name('admin.users');
Route::get('/users/{user}/info', [\App\Http\Controllers\Admin\Panel\UserAdminController::class, 'userinfo'])->name('admin.users.info');
Route::get('/users/{id}/edit', [\App\Http\Controllers\Admin\Panel\UserAdminController::class, 'edit'])->name('admin.users.edit');
Route::post('/users/{id}/update', [\App\Http\Controllers\Admin\Panel\UserAdminController::class, 'update'])->name('admin.users.update');
Route::delete('/users/{id}', [\App\Http\Controllers\Admin\Panel\UserAdminController::class, 'destroy'])->name('admin.users.delete');
