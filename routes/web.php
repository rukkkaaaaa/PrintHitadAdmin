<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\TeamAccessController;
use App\Support\TeamAreaPermissions;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Base Path
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Session::has('user')) {
        return redirect('/dashboard');
    }

    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// ✅ SECURE LOGOUT (POST)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth.session.custom');

// Users management
Route::match(['get', 'post'], '/users', [AuthController::class, 'manageUsers'])
    ->middleware(['auth.session.custom', 'log.activity']);
Route::post('/users/{id}/update', [AuthController::class, 'updateUser'])
    ->middleware(['auth.session.custom', 'log.activity']);
Route::post('/users/{id}/delete', [AuthController::class, 'deleteUser'])
    ->middleware(['auth.session.custom', 'log.activity']);

// Team work-area permissions are managed only by Super Admin and Administrative Level.
Route::get('/team-access', [TeamAccessController::class, 'index'])
    ->middleware(['auth.session.custom', 'log.activity']);
Route::post('/team-access', [TeamAccessController::class, 'update'])
    ->middleware(['auth.session.custom', 'log.activity']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.session.custom', 'prevent.back', 'log.activity', 'log.team.area.actions'])->group(function () {

    Route::get('/team-home', function () {
        $role = strtolower(trim((string) data_get(session('user'), 'role', '')));
        abort_unless(TeamAreaPermissions::isTeamRole($role), 403);

        return view('team-home');
    });

    Route::get('/advertisements/lahipita/translate', [TranslationController::class, 'index'])
        ->name('translation.queue');
    Route::get('/advertisements/lahipita/translate/history', [TranslationController::class, 'completedByCurrentUser'])
        ->name('translation.queue.history');
    Route::get('/advertisements/lahipita/translate/history/pdf', [TranslationController::class, 'downloadCompletedByCurrentUser'])
        ->name('translation.queue.history.pdf');
    Route::get('/advertisements/lahipita/translate/{id}', [TranslationController::class, 'show'])
        ->name('translation.queue.show');
    Route::post('/advertisements/lahipita/translate/{id}/complete', [TranslationController::class, 'complete'])
        ->name('translation.queue.complete');

    Route::get('/dashboard', function () {
        $user = session('user');

        $customerCount = DB::table('customers')->count();
        $adminCount = DB::table('admins')->count();
        $adCount = DB::table('advertisements')->count();

        return view('dashboard', compact('user', 'customerCount', 'adminCount', 'adCount'));
    });

    Route::get('/activity-logs', [ActivityLogController::class, 'index']);

    Route::get('/reports', [GeneralController::class, 'reports']);
    Route::get('/reports/web-combined/{type}/pdf', [GeneralController::class, 'downloadWebCombinedReport']);
    Route::get('/reports/{type}/pdf', [GeneralController::class, 'downloadMonthlyReport']);

    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */
    Route::get('/categories', [GeneralController::class, 'getCategories']);
    Route::post('/add-category', [GeneralController::class, 'addCategory']);
    Route::post('/update-category/{id}', [GeneralController::class, 'updateCategory']);

    /*
    |--------------------------------------------------------------------------
    | Promo Codes
    |--------------------------------------------------------------------------
    */
    Route::get('/promo-codes', [GeneralController::class, 'getPromoCodes']);
    Route::post('/promo-codes', [GeneralController::class, 'addPromoCode']);
    Route::post('/promo-codes/{id}/update', [GeneralController::class, 'updatePromoCode']);

    /*
    |--------------------------------------------------------------------------
    | Ad Types
    |--------------------------------------------------------------------------
    */
    Route::get('/adtypes', [GeneralController::class, 'getAdTypes']);
    Route::post('/add-adtype', [GeneralController::class, 'addAdType']);
    Route::post('/update-adtype/{id}', [GeneralController::class, 'updateAdType']);

    /*
    |--------------------------------------------------------------------------
    | Tints
    |--------------------------------------------------------------------------
    */
    Route::get('/tints', [GeneralController::class, 'getTints']);
    Route::post('/add-tint', [GeneralController::class, 'addTint']);
    Route::post('/update-tint/{id}', [GeneralController::class, 'updateTint']);

    /*
    |--------------------------------------------------------------------------
    | Ad Sizes
    |--------------------------------------------------------------------------
    */
    Route::get('/adsizes', [GeneralController::class, 'getAdSizes']);
    Route::post('/add-adsize', [GeneralController::class, 'addAdSize']);
    Route::post('/update-adsize/{id}', [GeneralController::class, 'updateAdSize']);

    // AJAX: get ad types for a category
    Route::get('/adtypes/by-category/{id}', [GeneralController::class, 'getAdTypesByCategory']);
    // AJAX: get tints for a category
    Route::get('/tints/by-category/{id}', [GeneralController::class, 'getTintsByCategory']);
    // AJAX: get ad sizes for a type
    Route::get('/adsizes/by-type/{id}', [GeneralController::class, 'getAdSizesByType']);
    // AJAX: get criterias for a category
    Route::get('/adcriterias/by-category/{id}', [GeneralController::class, 'getCriteriasByCategory']);
    // AJAX: calculate advertisement price
    Route::post('/calculate-ad-price', [GeneralController::class, 'calculateAdvertisementPrice']);

    /*
    |--------------------------------------------------------------------------
    | Ad Criterias
    |--------------------------------------------------------------------------
    */
    Route::get('/adcriterias', [GeneralController::class, 'getAdCriterias']);
    Route::post('/add-adcriteria', [GeneralController::class, 'addAdCriteria']);
    Route::post('/update-adcriteria/{id}', [GeneralController::class, 'updateAdCriteria']);

    /*
    |--------------------------------------------------------------------------
    | Ad Criteria Options
    |--------------------------------------------------------------------------
    */
    Route::get('/adcriteria-options', [GeneralController::class, 'getAdCriteriaOptions']);
    Route::post('/add-adcriteria-option', [GeneralController::class, 'addAdCriteriaOption']);
    Route::post('/update-adcriteria-option/{id}', [GeneralController::class, 'updateAdCriteriaOption']);

    /*
    |--------------------------------------------------------------------------
    | Districts
    |--------------------------------------------------------------------------
    */
    Route::get('/districts', [GeneralController::class, 'getDistricts']);
    Route::post('/add-district', [GeneralController::class, 'addDistrict']);
    Route::post('/update-district/{id}', [GeneralController::class, 'updateDistrict']);

    /*
    |--------------------------------------------------------------------------
    | Cities
    |--------------------------------------------------------------------------
    */
    Route::get('/cities', [GeneralController::class, 'getCities']);
    Route::post('/add-city', [GeneralController::class, 'addCity']);
    Route::post('/update-city/{id}', [GeneralController::class, 'updateCity']);

    /*
    |--------------------------------------------------------------------------
    | Members
    |--------------------------------------------------------------------------
    */
    Route::get('/members', [GeneralController::class, 'getMembers']);

Route::get('/advertisements', [GeneralController::class, 'getAdvertisements']);


/*
|--------------------------------------------------------------------------
| Approved Advertisements
|--------------------------------------------------------------------------
*/

// Hitad approved ads
Route::get(
    '/advertisements/hitad/approved',
    [GeneralController::class, 'getHitadApprovedAdvertisements']
);

// Lahipita approved ads
Route::get(
    '/advertisements/lahipita/approved',
    [GeneralController::class, 'getLahipitaApprovedAdvertisements']
);

// Hitad - View approved advertisement once
Route::post(
    '/advertisements/hitad/approved/{id}/view',
    [GeneralController::class, 'viewHitadApprovedAdvertisementOnce']
);

// Lahipita - View approved advertisement once
Route::post(
    '/advertisements/lahipita/approved/{id}/view',
    [GeneralController::class, 'viewLahipitaApprovedAdvertisementOnce']
);


// Existing normal view
Route::get(
    '/advertisements/{id}/view',
    [GeneralController::class, 'viewAdvertisement']
);

/*
|--------------------------------------------------------------------------
| Print on Hitad Paper Advertisements
|--------------------------------------------------------------------------
*/

// Hitad list
Route::get(
    '/advertisements/hitad/print-on-paper',
    [GeneralController::class, 'getHitadPrintOnPaperAdvertisements']
);

// Lahipita list
Route::get(
    '/advertisements/lahipita/print-on-paper',
    [GeneralController::class, 'getLahipitaPrintOnPaperAdvertisements']
);

// Hitad - View once
Route::post(
    '/advertisements/hitad/print-on-paper/{id}/view',
    [GeneralController::class, 'viewHitadPrintOnPaperOnce']
);

// Lahipita - View once
Route::post(
    '/advertisements/lahipita/print-on-paper/{id}/view',
    [GeneralController::class, 'viewLahipitaPrintOnPaperOnce']
);

    /*
    |--------------------------------------------------------------------------
    | Advertisements
    |--------------------------------------------------------------------------
    */
    Route::get('/all-print-ads', [GeneralController::class, 'getAllPrintAdvertisements']);
    Route::get('/web-combined-ads', [GeneralController::class, 'getWebCombinedAdvertisements']);
    Route::get('/advertisements/lahipita/web-combined-ads', [GeneralController::class, 'getLahipitaWebCombinedAdvertisements']);
    Route::post('/advertisements/hitad/web-combined-ads/{id}/view', [GeneralController::class, 'viewHitadWebCombinedAdvertisementOnce']);
    Route::post('/advertisements/lahipita/web-combined-ads/{id}/view', [GeneralController::class, 'viewLahipitaWebCombinedAdvertisementOnce']);

    Route::get('/publication-deadlines', [GeneralController::class, 'getPublicationDeadlines']);
    Route::post('/publication-deadlines', [GeneralController::class, 'updatePublicationDeadlines']);
    Route::get('/general-settings', [GeneralController::class, 'getGeneralSettings']);
    Route::post('/general-settings', [GeneralController::class, 'updateGeneralSettings']);

    Route::get('/advertisements/create', [GeneralController::class, 'createAdvertisement']);
    Route::post('/advertisements/store', [GeneralController::class, 'storeAdvertisement']);

    Route::get('/advertisements', [GeneralController::class, 'getAdvertisements']);

    Route::get('/advertisements/{id}/view', [GeneralController::class, 'viewAdvertisement']);

    Route::get('/advertisements/{id}/edit', [GeneralController::class, 'editAdvertisement']);
    Route::post('/advertisements/{id}/update', [GeneralController::class, 'updateAdvertisement']);
    Route::post('/advertisements/{id}/send-to-translation', [TranslationController::class, 'sendToTranslation']);

    Route::get('/advertisements/{id}/download', [GeneralController::class, 'downloadAdvertisement']);
    Route::post('/advertisements/{id}/send-link-email', [GeneralController::class, 'sendLinkEmail']);

    //  Hitad
    Route::get('/advertisements/paid', [GeneralController::class, 'getPaidAdvertisements']);
    Route::get('/advertisements/unpaid', [GeneralController::class, 'getHitadPrintUnpaidAdvertisements']);

    // Lahipita
    Route::get('/advertisements/lahipita', [GeneralController::class, 'getLahipitaAdvertisements']);
    Route::get('/advertisements/lahipita/paid', [GeneralController::class, 'getLahipitaPaidAdvertisements']);
    Route::get('/advertisements/lahipita/unpaid', [GeneralController::class, 'getLahipitaUnpaidAdvertisements']);
});

