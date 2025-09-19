<?php

use App\Http\Controllers\mainCatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\purchasingController;
use App\Models\main_category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/', function () {
    //     return view('fish_pie');
    // });
    // Route::get('/Fish_pie', function () {
        //        $title = "Fish Pie";
        //        return view('fish_pie',["title" => $title]);
        //     })->name("fish_pie");   
        //     Route::get('/Fried_fish', function () {
            //     $title = "Fried Fish";
//     return view('fried',["title" => $title]);
// })->name('fried_fish');
// Route::get('/Finger_fish', function () {
//     $title = "Finger Fish";
//     return view('finger_fish',["title" => $title]);
// })->name('finger_fish');
// Route::get('/Sushi', function () {
//     $title = "Sushi";
//     return view('sushi',["title" => $title]);
// })->name('sushi');




Route::get('/mainCategory', function () {
    return view('add_main_cat');
})->name('mainCategory');

Route::get('/category_manage', function () {
    return view('category_manage');
})->name('category_manage');

Route::get('/Product', function () {
    return view('product');
})->name('product');

Route::get('/vendor', function () {
    return view('vendor');
})->name('vendor');

Route::get('/Parchasing', function () {
    return view('purchase');
})->name('purchase');

Route::get('/invoice', function () {
    return view('invoice');
})->name('invoice');

Route::get('/invoice_history', function () {
    return view('invoice_history');
})->name('invoice_history');

Route::get('/PurchasingHistory', function () {
    return view('PurchasingHistory');
})->name('PurchasingHistory');





Route::controller(mainCatController::class)->group(function(){
    Route::post('/mainCat' , 'addMainCat')->name('mainCat');
    Route::get('/showCat' , 'showCat')->name('showCat');
    Route::post('/subCat' , 'addSubCat')->name('subCat');
    Route::get('/subShow', 'SubCatShow')->name('ShowSubCat');
    Route::get('/subcategory-details/{id}', 'showSubcategory')->name('showSubcategory');
    Route::get('/CategoryManage', 'CategoryManage')->name('CategoryManage');
    Route::post('/Add_product', 'Add_product')->name('Add_product');
    Route::get('/showProduct', 'showProduct')->name('showProduct');
    Route::post('/my_vendor', 'AddVendor')->name('my_vendor');
    Route::get('/showvendor', 'showVendor')->name('showvendor');
    Route::get('/showvendor/{id}', 'singleVendor')->name('singleVendor');
    Route::get('/itemName/{id}', 'itemName')->name('itemName');
    Route::post('/Finalpurchasing' , 'purchasing')->name('Finalpurchasing');
    Route::get('/purchasingHistory' , 'viewPurchaseHistory')->name('purchasingHistory');
});

// Route::controller(purchasingController::class)->group(function(){


// });


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
