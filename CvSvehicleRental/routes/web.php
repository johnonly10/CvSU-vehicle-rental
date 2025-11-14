<?php

use App\Models\Car;
use App\Models\User;
use App\Models\Payment;
use App\Models\Reservation;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\usersController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\carSearchController;
use App\Http\Controllers\clientCarController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\addNewAdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\adminDashboardController;
use App\Http\Controllers\AdminAuth\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AddNewUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Encryption_DecryptionController;



Auth::routes();

// ------------------- guest routes --------------------------------------- //
// Route::get('/', function () {
 
//     $cars = Car::where('vehicle_type', 'cars')
//                 ->where('status', 'available')
//                 ->take(6)
//                 ->get();

   
//     $motors = Car::where('vehicle_type', 'motor')
//                  ->where('status', 'available')
//                  ->take(6)
//                  ->get();

 
//     $vans = Car::where('vehicle_type', 'van')
//                ->where('status', 'available')
//                ->take(6)
//                ->get();

//     return view('home', compact('cars', 'motors', 'vans'));
// })->name('home');


Route::get('/cars', [clientCarController::class, 'index'])->name('cars');
Route::get('/cars/search', [carSearchController::class, 'search'])->name('carSearch');

Route::get('/vehicles/all/{type?}', [ClientCarController::class, 'allVehicles'])->name('vehicles.all');



// Route::get('location', function () {
//     return view('location');
// })->name('location');




Route::get('/contact_us', [ContactController::class, 'showForm'])->name('home.contact');
Route::post('/contact_us', [ContactController::class, 'store'])->name('home.contact.store');

Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [LoginController::class, 'login'])->name('admin.login.submit');

Route::redirect('/admin', 'admin/login');

// Route::get('/privacy_policy',
// function () {
//     return view('Privacy_Policy');
// })->name('privacy_policy');

// Route::get('/terms_conditions',
// function () {
//     return view('Terms_Conditions');
// })->name('terms_conditions');

Route::get('/', [GuestController::class, 'home'])->name('home');
Route::get('/location', [GuestController::class, 'location'])->name('location');
Route::get('/privacy_policy', [GuestController::class, 'privacyPolicy'])->name('privacy_policy');
Route::get('/terms_conditions', [GuestController::class, 'termsConditions'])->name('terms_conditions');
Route::get('/about-us', [GuestController::class, 'about'])->name('about');









// -------------------------------------------------------------------------//




// ------------------- admin routes --------------------------------------- //

Route::prefix('admin')->middleware('admin')->group(function () {

    Route::get('/dashboard', adminDashboardController::class)->name('adminDashboard');
    Route::get('/admin/sensitive-data/{user_id}', [adminDashboardController::class, 'sensitiveData'])->name('admin.sensitiveData');

    Route::resource('cars', CarController::class);
    // Route::apiResource('cars', CarController::class);

    

    

    // Route::resource('reservations', ReservationController::class);

    // Route::resource('insurances', InsuranceController::class);

    // Route::get('/users', function () {

    //     $admins = User::where('role', 'admin')->get();
    //     $clients = User::where('role', 'client')->paginate(5);

    //     return view('admin.users', compact('admins', 'clients'));
    // })->name('users');

    Route::get('/users', [AdminController::class, 'users'])->name('users');

    Route::get('/updatePayment/{reservation}', [ReservationController::class, 'editPayment'])->name('editPayment');
    Route::put('/updatePayment/{reservation}', [ReservationController::class, 'updatePayment'])->name('updatePayment');

    Route::get('/updateReservation/{reservation}', [ReservationController::class, 'editStatus'])->name('editStatus');
    Route::put('/updateReservation/{reservation}', [ReservationController::class, 'updateStatus'])->name('updateStatus');

    Route::get('/addAdmin', [usersController::class, 'create'])->name('addAdmin');
    Route::post('/addAdmin', [addNewAdminController::class, 'register'])->name('addNewAdmin');

    Route::get('/add-user', [AddNewUserController::class, 'create'])->name('addUser');
    Route::post('/add-user', [AddNewUserController::class, 'store'])->name('storeUser');

    // Route::delete('/deleteUser/{user}', [usersController::class, 'destroy'])->name('deleteUser');

    Route::get('/userDetails/{user}', [usersController::class, 'show'])->name('userDetails');


    // Route::get('/payment-reports', [ReportController::class, 'paymentReportIndex'])->name('payment-reports.index');
    // Route::post('/payment-reports/download', [ReportController::class, 'downloadPDF'])->name('payment-reports.download');


    // Route::get('/payment-reports', [ReportController::class, 'paymentReportIndex'])->name('payment-reports.index');
    // Route::post('/payment-reports/download', [ReportController::class, 'downloadPaymentReports'])->name('payment-reports.download');

    Route::get('/report-user', [ReportController::class, 'index'])->name('report-user');
    // Route::get('/report-user/pdf', [ReportController::class, 'generatePDF'])->name('report-user.pdf');
    Route::get('/report-payment', [ReportController::class, 'paymentIndex'])->name('report-payment');

    // Route::get('/report-user', [ReportController::class, 'index'])->name('report-user');



    
    Route::post('/report-user/pdf', [InvoiceController::class, 'generatePDF'])->name('report-user.pdf');
    Route::post('/report-payment/pdf', [InvoiceController::class, 'generatePaymentPDF'])->name('report-payment.pdf');
    Route::post('/report-user/table-pdf', [InvoiceController::class, 'generateTablePDF'])->name('report-user.table-pdf');

    Route::get('/contact', [AdminController::class, 'contacts'])->name('admin.contacts');
    Route::delete('/contact/{id}/delete', [AdminController::class, 'contact_delete'])->name('admin.contact.delete');



    Route::get('/report-billing', [ReportController::class, 'billing'])->name('report-billing');
    Route::get('/report-billing/download', [InvoiceController::class, 'generateBilling'])->name('report-billing.download');
  
});




// --------------------------------------------------------------------------//




// ------------------- client routes --------------------------------------- //

Route::get('/reservations/{car}', [ReservationController::class, 'create'])->name('car.reservation')->middleware('auth', 'restrictAdminAccess');
Route::post('/reservations/{car}', [ReservationController::class, 'store'])->name('car.reservationStore')->middleware('auth', 'restrictAdminAccess');



// Route::get('/reservations', function () {
//     $reservations = Reservation::where('user_id', Auth::user()->id)
//         ->with('payment') 
//         ->orderBy('created_at', 'desc')
//         ->get();

//     return view('clientReservations', compact('reservations'));
// })->name('clientReservation')->middleware('auth', 'restrictAdminAccess');

Route::get('/reservations', [usersController::class, 'clientReservations'])->name('clientReservation')->middleware('auth', 'restrictAdminAccess');

Route::get('/profile/edit', [UsersController::class, 'editProfile'])->name('profile.edit')->middleware('auth', 'restrictAdminAccess');;
Route::post('/profile/update', [UsersController::class, 'updateProfile'])->name('profile.update')->middleware('auth', 'restrictAdminAccess');;

route::get('invoice/{reservation}', [InvoiceController::class, 'invoice'])->name('invoice')->middleware('auth', 'restrictAdminAccess');

Route::get('/profile/password', [usersController::class, 'showChangePasswordForm'])->name('profile.password')->middleware('auth', 'restrictAdminAccess');;
Route::post('/profile/password', [usersController::class, 'changePassword'])->name('profile.password.update')->middleware('auth', 'restrictAdminAccess');;

//---------------------------------------------------------------------------//



Route::get('/test', function () {
    return view('test');
})->name('test');



Auth::routes();
