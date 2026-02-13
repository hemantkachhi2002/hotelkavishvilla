<?php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\InventoryController;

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

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/rooms', [PageController::class, 'list_rooms'])->name('rooms.index');
Route::post('/rooms', [PageController::class, 'search'])->name('search');
Route::get('/profile', [PageController::class, 'showProfile'])->name('profile');
Route::put('/profile', [PageController::class, 'updateProfile']);
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}/receipt', [OrderController::class, 'downloadReceipt'])->name('orders.receipt');
/************************************
 *              Auth
 * 
 ************************************/
Route::controller(AuthController::class)->group(function () {
    Route::get('register', 'showRegistrationForm')->name('register');
    Route::post('register', 'register');
    Route::get('login', 'showLoginForm')->name('login');
    Route::post('login', 'login');
    Route::post('logout', 'logout')->name('logout');
});

/************************************
 *              Admin
 * 
 ************************************/

Route::get('/customers', [AdminController::class, 'customers'])->name('admin.customers');
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::resource('orders', AdminOrderController::class);
    Route::resource('roomtypes', RoomTypeController::class)
    ->except('show');
    Route::resource('rooms', AdminRoomController::class)
    ->except('show');
});

//----------------------------------------------------------- Display all team members----------------------------------------------//

Route::get('/view-team', [AdminController::class, 'viewteam'])->name('admin.team.viewteam');
Route::match(['get', 'post'], '/addteam', [AdminController::class, 'addteam'])->name('admin.team.addteam');
Route::get('/editteam/{id}', [AdminController::class, 'editteam'])->name('admin.team.editteam');
Route::put('/updateteam/{id}', [AdminController::class, 'updateteam'])->name('admin.team.updateteam');
Route::delete('/delete-team/{id}', [AdminController::class, 'deleteteam'])->name('admin.team.deleteteam');

//------------------------------------------------------------Invventrory Managment-----------------------------------------------//
Route::get('/inventory', [AdminController::class, 'inventoryIndex'])->name('admin.inventory.index');
Route::match(['get', 'post'], '/inventory/add', [AdminController::class, 'addInventory'])->name('admin.inventory.add');
Route::get('/inventory/edit/{id}', [AdminController::class, 'editInventory'])->name('admin.inventory.edit');
Route::put('/inventory/update/{id}', [AdminController::class, 'updateInventory'])->name('admin.inventory.update');
Route::delete('/inventory/delete/{id}', [AdminController::class, 'deleteInventory'])->name('admin.inventory.delete');

Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory.index');
Route::post('/inventory', [InventoryController::class, 'store'])->name('admin.inventory.store');
Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('admin.inventory.destroy');
Route::get('/inventory/bill', [InventoryController::class, 'generateBill'])->name('admin.inventory.bill');