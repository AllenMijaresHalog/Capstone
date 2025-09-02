<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomPassword;
use App\Http\Controllers\PageController;
use App\Http\Controllers\NotifController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\FlowersController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\settingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeceasedController;
use App\Http\Controllers\BurialCostController;
use App\Http\Controllers\RCCDetailsController;
use App\Http\Controllers\BurialSpaceController;
use App\Http\Controllers\CasketsUrnsController;
use App\Http\Controllers\FuneralRentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\TombCleaningController;
use App\Http\Controllers\AvailableTombController;
use App\Http\Controllers\FlowerDetailsController;
use App\Http\Controllers\TombNicheCareController;
use App\Http\Controllers\FlowerDeliveryController;
use App\Http\Controllers\FuneralDetailsController;
use App\Http\Controllers\RemainsRemovedController;
use App\Http\Controllers\FuneralPurchaseController;
use App\Http\Controllers\BasicSubscriptionController;
use App\Http\Controllers\Auth\CreateAccountController;

// Routes for layouts/header folder
Route::get('/rcc-map', [RCCDetailsController::class, 'show'])->name('rcc-map.show');

// Routes for layouts/include folder
Route::get('/', [AnnouncementController::class, 'showHome'])->name('home');

// Routes for layouts/navigation folder
Route::get('/burial/cost', [BurialCostController::class, 'showCost'])->name('cost');
Route::post('/burial/cost/show', [BurialCostController::class, 'BurialCost'])->name('cost.show');

// Routes for layouts/navigation/cemetery-info folder
Route::get('/about-rcc', [RCCDetailsController::class, 'showAbout'])->name('about-rcc');
Route::get('/available-services', [ServiceController::class, 'availableServices'])->name('available-services');
Route::get('/available-tomb', [AvailableTombController::class, 'ShowAvailableTomb'])->name('available-tomb');
Route::get('/burial-space', [BurialSpaceController::class, 'showBurialSpaces'])->name('burial-space');
Route::get('/tomb-niche-care', [TombNicheCareController::class, 'showTombNicheCare'])->name('tomb-niche-care');

// Routes for layouts/navigation/services folder
Route::get('/list/funeral', [BasicSubscriptionController::class, 'availableServices'])->name('list.funeral');
Route::get('/funeral-homes', [FuneralDetailsController::class, 'show'])->name('funeral_homes');
Route::get('/products-services/one', [FuneralDetailsController::class, 'showFirst'])->name('products_services.one');
Route::get('/products-services/two', [FuneralDetailsController::class, 'showSecond'])->name('products_services.two');
Route::get('/flower-shop', [FlowerDetailsController::class, 'show'])->name('flower_shop');
Route::get('/flowers', [FlowerDetailsController::class, 'showFlower'])->name('flowers');
Route::post('/flowers', [FlowerDetailsController::class, 'store'])->name('flowers.store');
Route::get('/tomb-cleaning', [TombCleaningController::class, 'show'])->name('tomb_cleaning');
Route::post('/tomb-cleaning', [TombCleaningController::class, 'store'])->name('tomb_cleaning.store');

// Partner with us
Route::get('/partner-with-us', [PageController::class, 'partner'])->name('partner');

// Routes for visitors folder
Route::get('/CreateAccount', [DeceasedController::class, 'FindDeceasedforAcc'])->name('CreateAccount');

// Routes for footer
Route::get('/help-support', [PageController::class, 'HS'])->name('help-support');
Route::get('/term-service', [PageController::class, 'TS'])->name('term-service');
Route::get('/privacy-policy', [PageController::class, 'PPolicy'])->name('privacy-policy');

// Custom Password Routes
Route::post('/password/send-verification', [CustomPassword::class, 'sendVerification']);
Route::post('/password/validate-code', [CustomPassword::class, 'validateCode']);
Route::post('/password/update-password', [CustomPassword::class, 'changePassword']);

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Setting Routes
    Route::get('/setting', [settingController::class, 'Adminsview'])->name('setting');
    Route::post('/setting/details', [settingController::class, 'update'])->name('setting.details');
    Route::post('/setting/password', [settingController::class, 'changePassword'])->name('setting.password');

    //Dashboard Route
    Route::get('/dashboard', [PageController::class, 'showAdmin'])->name('dashboard');
    
    // RCC Details Routes
    Route::get('/rcc-details', [RCCDetailsController::class, 'edit'])->name('rcc.details.edit');
    Route::post('/rcc-details', [RCCDetailsController::class, 'update'])->name('rcc.details.update');
    
    // Announcements Routes
    Route::resource('announcements', AnnouncementController::class)->except(['create', 'show']);

    // Available Tombs Routes
    Route::get('/available-tomb', [AvailableTombController::class, 'index'])->name('available.tomb');
    Route::post('/available-tomb/store', [AvailableTombController::class, 'store'])->name('available.tomb.store');
    Route::post('/available-tomb/show', [AvailableTombController::class, 'show'])->name('available.tomb.space');

    // Burial Cost Routes
    Route::get('/burial-cost', [BurialCostController::class, 'showBurialCost'])->name('burial.cost');
    Route::post('/burial-cost', [BurialCostController::class, 'store'])->name('burial.cost.store');
    Route::put('/burial-cost-info', [BurialCostController::class, 'updateCostInfo'])->name('cost.info.update');
    Route::post('/burial-cost/show', [BurialCostController::class, 'show'])->name('burial.cost.show');
    Route::put('/burial-cost/{id}', [BurialCostController::class, 'update'])->name('burial.cost.update');
    Route::delete('/burial-cost/{id}', [BurialCostController::class, 'destroy'])->name('burial.cost.destroy');

    // Burial Space Routes
    Route::resource('burial-spaces', BurialSpaceController::class)->except(['create', 'show']);

    // Services Routes
    Route::resource('services', ServiceController::class)->except(['create', 'show']);
    
    // Tomb & Niche Care Routes
    Route::post('/tomb-care', [TombNicheCareController::class, 'update'])->name('tomb.care.update');
    Route::post('/niche-care', [TombNicheCareController::class, 'update'])->name('niche.care.update');
    Route::get('/tomb-care', [TombNicheCareController::class, 'indextomb'])->name('tomb.care.index');
    Route::get('/niche-care', [TombNicheCareController::class, 'indexniche'])->name('niche.care.index');

    // Subscription Routes
    Route::get('/basic/subscription', [BasicSubscriptionController::class, 'index'])->name('basic.index');
    Route::post('/basic/subscription', [BasicSubscriptionController::class, 'store'])->name('basic.store');
    Route::put('/basic/subscription/{id}', [BasicSubscriptionController::class, 'update'])->name('basic.update');
    Route::put('/basic/subscription/renew/{id}', [BasicSubscriptionController::class, 'basicrenew'])->name('basic.renew');
    Route::get('/premium/subscription', [CreateAccountController::class, 'index'])->name('premium.index');
    Route::post('/premium/subscription', [CreateAccountController::class, 'subscriberAccount'])->name('premium.store');
    Route::put('/premium/subscription/renew/{id}', [BasicSubscriptionController::class, 'premiumrenew'])->name('premium.renew');
});

// Caretaker Routes
Route::middleware(['auth', \App\Http\Middleware\CaretakerMiddleware::class])->prefix('caretaker')->name('caretaker.')->group(function () {
    // Setting Routes
    Route::get('/setting', [settingController::class, 'Caretakersview'])->name('setting');
    Route::post('/setting/details', [settingController::class, 'update'])->name('setting.details');
    Route::post('/setting/password', [settingController::class, 'changePassword'])->name('setting.password');

    // Dashboard Routes
    Route::get('/dashboard', [PageController::class, 'showCaretaker'])->name('dashboard');

    // Deceased Record Routes
    Route::resource('deceased', DeceasedController::class)->except(['create', 'show', 'edit']);

    // Remains Removed Routes
    Route::get('/remains-removed', [RemainsRemovedController::class, 'index'])->name('remains-removed.index');
    Route::post('/remains-removed', [RemainsRemovedController::class, 'store'])->name('remains-removed.store');
    Route::put('/remains-removed/{id}', [RemainsRemovedController::class, 'update'])->name('remains-removed.update');
    Route::delete('/remains-removed/{id}', [RemainsRemovedController::class, 'destroy'])->name('remains-removed.destroy');  

    // Payment Routes
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
    Route::post('/payment', [PaymentController::class, 'store'])->name('payment.store');
    Route::put('/payment/{paymentMethod}', [PaymentController::class, 'update'])->name('payment.update');
    Route::delete('/payment/{paymentMethod}', [PaymentController::class, 'destroy'])->name('payment.destroy');

    // Caretaker Orders Routes
    Route::get('/order', [OrderController::class, 'indexTomb'])->name('order');
    Route::get('/order/{id}', [OrderController::class, 'showTomb'])->name('orders.show');
    Route::get('/order/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::post('/order/{id}/update', action: [OrderController::class, 'update'])->name('order.update');

    // Tomb Cleaning Routes
    Route::get('/tomb-cleaning', [TombCleaningController::class, 'index'])->name('tombcleaning.index');
    Route::post('/update-basic', [TombCleaningController::class, 'updateBasicDetails'])->name('tombcleaning.update-basic');
    Route::post('/update-advanced', [TombCleaningController::class, 'updateAdvancedDetails'])->name('tombcleaning.update-advanced');

});

// Funeral Routes
Route::middleware(['auth', \App\Http\Middleware\FuneralMiddleware::class])->prefix('funeral')->name('funeral.')->group(function () {
    // Setting Routes
    Route::get('/setting', [settingController::class, 'Funeralview'])->name('setting');
    Route::post('/setting/details', [settingController::class, 'update'])->name('setting.details');
    Route::post('/setting/password', [settingController::class, 'changePassword'])->name('setting.password');

    //Dashboard Route
    Route::get('/dashboard', [PageController::class, 'showFuneral'])->name('dashboard');

    //Funeral Details Routes
    Route::get('/details', [FuneralDetailsController::class, 'index'])->name('details');
    Route::post('/details/update-basic', [FuneralDetailsController::class, 'updateBasicDetails'])->name('details.update-basic');
    Route::post('/details/update-additional', [FuneralDetailsController::class, 'updateAdditionalDetails'])->name('details.update-additional');

    // Caskets & Urns Routes
    Route::get('/caskets-urns', [CasketsUrnsController::class, 'index'])->name('caskets.urns.index');
    Route::post('/caskets-urns', [CasketsUrnsController::class, 'store'])->name('caskets.urns.store');
    Route::put('/caskets-urns/{id}', [CasketsUrnsController::class, 'update'])->name('caskets.urns.update');
    Route::delete('/caskets-urns/{id}', [CasketsUrnsController::class, 'destroy'])->name('caskets.urns.destroy');

    // For Purchanse Products & Services Routes
    Route::get('/purchase', [FuneralPurchaseController::class, 'index'])->name('purchase.index');
    Route::post('/purchase', [FuneralPurchaseController::class, 'store'])->name('purchase.store');
    Route::put('/purchase/{id}', [FuneralPurchaseController::class, 'update'])->name('purchase.update');
    Route::delete('/purchase/{id}', [FuneralPurchaseController::class, 'destroy'])->name('purchase.destroy');

    // For Rent Products & Services Routes
    Route::get('/rent', [FuneralRentController::class, 'index'])->name('rent.index');
    Route::post('/rent', [FuneralRentController::class, 'store'])->name('rent.store');
    Route::put('/rent/{id}', [FuneralRentController::class, 'update'])->name('rent.update');
    Route::delete('/rent/{id}', [FuneralRentController::class, 'destroy'])->name('rent.destroy');
});

// Flowershop Routes
Route::middleware(['auth', \App\Http\Middleware\FlowerMiddleware::class])->prefix('flowershop')->name('flowershop.')->group(function () {
    // Setting Routes
    Route::get('/setting', [settingController::class, 'Flowerview'])->name('setting');
    Route::post('/setting/details', [settingController::class, 'update'])->name('setting.details');
    Route::post('/setting/password', [settingController::class, 'changePassword'])->name('setting.password');
    
    Route::get('/dashboard', [PageController::class, 'showFlower'])->name('dashboard');

    // Flowershop Details Routes
    Route::get('/details', [FlowerDetailsController::class, 'index'])->name('details');
    Route::post('/details/update-basic', [FlowerDetailsController::class, 'updateBasicDetails'])->name('details.update-basic');
    Route::post('/details/update-additional', [FlowerDetailsController::class, 'updateAdditionalDetails'])->name('details.update-additional');

    // Payment Routes
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
    Route::post('/payment', [PaymentController::class, 'store'])->name('payment.store');
    Route::put('/payment/{paymentMethod}', [PaymentController::class, 'update'])->name('payment.update');
    Route::delete('/payment/{paymentMethod}', [PaymentController::class, 'destroy'])->name('payment.destroy');

    // Flowers Routes
    Route::get('/flowers', [FlowersController::class, 'index'])->name('flowers.index');
    Route::post('/flowers', [FlowersController::class, 'store'])->name('flowers.store');
    Route::put('/flowers/{id}', [FlowersController::class, 'update'])->name('flowers.update');
    Route::delete('/flowers/{id}', [FlowersController::class, 'destroy'])->name('flowers.destroy');

    // Flower Orders Routes
    Route::get('/order', [OrderController::class, 'indexFlower'])->name('order');
    Route::get('/order/{id}', [OrderController::class, 'showFlower'])->name('orders.show');
    Route::get('/order/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::post('/order/{id}/update', action: [OrderController::class, 'update'])->name('order.update');

});

// Customer Routes
Route::middleware('auth')->group(function () {
    Route::get('/remains-removal', [RemainsRemovedController::class, 'publicIndex'])->name('remains-removal');
});

// Customer Routes
Route::middleware(['auth', \App\Http\Middleware\CustomerMiddleware::class])->group(function () {
    //Notification Routes
    Route::post('/account/settings', [NotifController::class, 'store'])->name('rent.store');
    Route::put('/account/settings/{id}', [NotifController::class, 'update'])->name('rent.update');
    Route::delete('/account/settings/{id}', [NotifController::class, 'destroy'])->name('rent.destroy');

    //Orders & Services Status Routes
    Route::get('/flower-order', [StatusController::class, 'indexFlower'])->name('flower.order');
    Route::get('/tomb-order', [StatusController::class, 'indexTomb'])->name('tomb.order');

    //Setting Routes
    Route::get('/customer/settings', [CustomerController::class, 'settings'])->name('customer.settings');
    Route::post('/account/update', [CustomerController::class, 'update'])->name('account.update');
    Route::post('/account/change-password', [CustomerController::class, 'changePassword'])->name('change.password');
    Route::delete('/account/delete', [CustomerController::class, 'deleteAccount'])->name('account.delete');
    Route::post('/account/deceased', [CustomerController::class, 'updateLoc'])->name('location.update');
    Route::get('/find/deceased', [CustomerController::class, 'FindDeceasedforAcc'])->name('find.deceased');
    Route::post('/customer/settings', [CustomerController::class, 'storeDeceased'])->name('deceased.store');
    Route::post('/add-deceased-family-member', [CustomerController::class, 'addDeceasedFamilyMember'])->name('addDeceasedFamilyMember');
    Route::delete('/deceased/destroy', [CustomerController::class, 'destroy'])->name('deceased.destroy');
});

// Authentication Routes
require __DIR__ . '/auth.php';