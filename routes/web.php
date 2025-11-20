<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\TicketController;

Route::get('/movies', [MovieController::class, 'homeAllMovies'])->name('movies.all');

Route::get('/schedule/{movie_id}', [MovieController::class, 'movieSchedules'])
->name('schedules.detail');

Route::get('/', [MovieController::class, 'home'])->name('home');

//name : memberi identitas ruote untuk dipanggil

// menu bioskop cinema pada navbar user
Route::get('/cinema/list', [CinemaController::class, 'cinemaList'])->name('cinema.list');
Route::get('/cinema/{id}/schedules', [CinemaController::class, 'cinemaSchedule'])->name('cinema.schedule');


//path :kebab name: snack

Route::middleware('isUser')->group(function() {
    //pilihan halaman kursi
    Route::get('schedules/{scheduleId}/hours/{hourId}/show-seats', [TicketController::class, 'showSeats'])
    ->name('schedule.seats');

    Route::prefix('/tickets')->name('ticket.')->group(function() {

        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::post('/', [TicketController::class, 'store'])->name('store');

        Route::get('/{ticketId}/order', [TicketController::class, 'ticketOrder'])->name('ticket.order');

        Route::post('/payment', [TicketController::class, 'ticketPayment'])->name('payment');
        Route::get('/{ticketId}/payment', [TicketController::class, 'ticketPaymentPage'])->name('payment.page');
        Route::patch('/{ticketId}/payment/proof', [TicketController::class, 'paymentProof'])->name('payment.proof');

        Route::get('/{ticketId}/receipt', [TicketController::class, 'ticketReceipt'])->name('receipt');

        Route::get('/{ticketId}/pdf', [TicketController::class, 'exportPDF'])->name('export_pdf');
    });
});

Route::middleware('isGuest')->group(function() {
    // Authincation
    Route::get('/log-in', function () {
        return view('login');
    })->name('login');
    Route::post('/log-in',[userController::class, 'loginAuth'])->name('login.auth');


    Route::get('/sign-up', function () {
        return view('signup');
    })->name('sign_up');
    Route::post('sign-up',[userController::class, 'signUp'])->name('sign_up.add');
});


// http method route
// 1. get -> menampilkan halaman
// 2. post -> mengambil data/ menambahkan data
// 3. patch/put -> mengubah data
// 4. delete -> menghapus data

Route::post('/log-in',[userController::class, 'loginAuth'])->name('login.auth');

Route::get('/logout', [userController::class, 'logout'])->name('logout');

//prefix() : awalan, menulis /admin satu kali unutk 16 route CRUD (bbrp route)
// name('admin) : biar diawali dengan admin. untuk name nya. pake titik karena nanti akan digabungkan (admin,dashboard / admin.cinemas)


Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/tickets/chart', [TicketController::class, 'chartData'])->name('tickets.chart');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');// admin dashboard

    // bioskop
    Route::prefix('/cinema')->name('cinema.')->group(function () {
        Route::get('/', [CinemaController::class, 'index'])->name('index');

        Route::get('create', function () {
            return view('admin.cinema.create');
        })->name('create');

        Route::get('edit', function () {
            return view('admin.cinema.edit');
        });

        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        Route::get('/store/{id}', [CinemaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [CinemaController::class, 'destroy'])->name('delete');
        Route::get('/export', [CinemaController::class, 'export'])->name('export');

        // Recycle
        Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/permanent-delete/{id}', [CinemaController::class, 'permaDelete'])->name('permanent_delete');

        // datatable
        Route::get('/datatables', [CinemaController::class, 'datatables'])->name('datatables');

    });

    // user

    Route::prefix('/user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');

        Route::get('create', function () {
            return view('admin.user.create_user');
        })->name('create');

        Route::get('edit', function () {
            return view('admin.user.edit');
        });

        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/store/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'exportUser'])->name('export');

        // recycle
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/permanent-delete/{id}', [UserController::class, 'permaDelete'])->name('permanent_delete');

        // datatable
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');

    });

    Route::prefix('/movies')->name('movies.')->group(function () {
        Route::get('/tickets/chart', [MovieController::class, 'chartData'])->name('chart');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('create', [MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [MovieController::class, 'destroy'])->name('delete');
        Route::put('{id}/toggle', [MovieController::class, 'toggle'])->name('toggle');
        //Excel
        Route::get('/export', [MovieController::class, 'exportExcel'])->name('export');
        // datatable
        Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');

        // recycle
        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::delete('/permanent-delete/{id}', [MovieController::class, 'permaDelete'])->name('permanent_delete');
    });
});

Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function () {
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');

    Route::prefix('promo')->name('promo.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('store', [PromoController::class, 'store'])->name('store');
        Route::get('/{promo}/edit', [PromoController::class, 'edit'])->name('edit');
        Route::put('/{promo}', [PromoController::class, 'update'])->name('update');
        Route::delete('/{promo}', [PromoController::class, 'destroy'])->name('delete');

        // toggle utk aktif/nonaktif promo
        Route::put('/{promo}/toggle-active', [PromoController::class, 'toggle'])->name('toggleActive');

        Route::get('/export', [PromoController::class, 'exportPromo'])->name('export');

        // recycle
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/permanent-delete/{id}', [PromoController::class, 'permaDelete'])->name('permanent_delete');

        // datatable
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');

    });

    Route::prefix('/schedule')->name('schedule.')->group(function() {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');

        // Recycle
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/permanent-delete/{id}', [ScheduleController::class, 'permaDelete'])->name('permanent_delete');

         // datatable
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');

    });
});
