<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DepositController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\ShurjoPayAPiController;
use App\Http\Controllers\Api\CardPopUpController;
use App\Http\Controllers\Api\InovoiceApiContoller;
use App\Http\Controllers\Api\InvestmentController;
use App\Http\Controllers\Api\ApiInvestorController;
use App\Http\Controllers\Api\CertificateApiController;
use App\Http\Controllers\Investor\InvestorSectionController;




Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/forgot-password', [AuthController::class, 'forgot_password']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/user-registration', [AuthController::class, 'user_registration']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/investor/profile', [InvestorSectionController::class, 'profile_api']);
    Route::get('/all-projects', [ProjectController::class, 'allprojects']);
    Route::get('/upcoming-projects', [CardPopUpController::class, 'upcomingProjects']);
    Route::get('/completed-projects', [CardPopUpController::class, 'completedProjects']);
});

Route::get('/investor/sliders', [CardPopUpController::class, 'sliders']);

Route::post('/investor/login', [AuthController::class, 'investorLogin']);
Route::get('/invoice/pdf/{invoice_no}', [InvestmentController::class, 'invoicePdf']);
Route::get('/shurjopay/payment/callback', [ShurjoPayAPiController::class, 'handleCallback'])->name('shurjopayapi.callback');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/investor/nominee/info/create', [ApiInvestorController::class, 'storeOrNomineeInformation']);
    Route::post('/deposit-request', [DepositController::class, 'depositRequest']);
    Route::post('/investor/invest-now', [InvestmentController::class, 'invest_now']);
    Route::get('/investor/project-list', [ApiInvestorController::class, 'projectList']);
    Route::post('/investor/logout', [AuthController::class, 'investorLogout']);
    Route::get('/investor/deposit-history', [InvestmentController::class, 'investor_deposit_history']);
    Route::post('/investor/information/update', [ApiInvestorController::class, 'storeOrUpdateInformation']);
    Route::post('/investor/banking/update', [ApiInvestorController::class, 'storeOrUpdateBankingInformation']);
    Route::get('/investor/upazilas/{districtId}', [ApiInvestorController::class, 'getUpazilasByDistrict']);
    Route::post('/investor/update-password', [ApiInvestorController::class, 'apiUpdatePassword']);
    Route::get('/peoject/investment/detail', [InvestmentController::class, 'getProjectInvestments']);

    Route::get('/investment-history', [InvestmentController::class, 'investmentHistory']);
    Route::get('/wallet-history', [InvestmentController::class, 'wallet_history']);

    Route::post('/investor/withdraw', [InvestmentController::class, 'apiStore']);
    Route::post('/change-password', [AuthController::class, 'updatePassword']);


    Route::post('/investor/profile/bank-info/update', [ProfileController::class, 'updateProfileBank']);
    Route::post('/investor/profile/nominee-info/update', [ProfileController::class, 'updateNomineeInformationApi']);
    Route::post('/investor/profile/nominee-bank-info/update', [ProfileController::class, 'updateNomineeBankApi']);
    Route::post('/investor/profile/mobile-banking-info/update', [ProfileController::class, 'updateInvestorMobileBanking']);
    Route::post('/investor/profile/investor-info/update', [ProfileController::class, 'updateInvestorProfile']);

    Route::get('/widraw-history', [ApiInvestorController::class, 'widraw_history']);
    Route::get('/roi-list', [ApiInvestorController::class, 'projectRoiList']);
    Route::get('/investor/project-details', [ApiInvestorController::class, 'projectDetails']);

    Route::get('/investor/pop-up/todays-income', [CardPopUpController::class, 'todaysIncome']);
    Route::get('/investor/pop-up/total-income', [CardPopUpController::class, 'totalIncome']);

    Route::get('/investor/pop-up/my-projects', [CardPopUpController::class, 'myprojects']);
    Route::get('/my-orders', [CardPopUpController::class, 'myOrders']);
    Route::get('/project-certificates', [CertificateApiController::class, 'projectCertificates']);
    Route::get('/tax-certificates', [CertificateApiController::class, 'taxCertificatesApi']);
    Route::get('/invoices', [InovoiceApiContoller::class, 'investmentsApi']);
    Route::get('/recharges', [InovoiceApiContoller::class, 'rechargeApi']);
    Route::get('/rois', [InovoiceApiContoller::class, 'roi']);
    Route::get('/roi-invoice-download/{invoice_no}', [InovoiceApiContoller::class, 'roiPDF']);
    Route::get('/capital-return-invoice-download/{invoice_no}', [InovoiceApiContoller::class, 'investmentreturnPDF']);

    Route::get('/capital-returns', [InovoiceApiContoller::class, 'investmentreturn']);
    Route::post('/place-order', [InovoiceApiContoller::class, 'place_order']);
    Route::get('/tax-certificate/download/{fiscal_year_start}', [InovoiceApiContoller::class, 'downloadTaxCertificate']);
});
    Route::get('/properties', [CardPopUpController::class, 'properties']);
    Route::get('/property-details/{slug}', [CardPopUpController::class, 'propertyDetails']);
    Route::get('/products', [CardPopUpController::class, 'products']);
    Route::get('/product-details/{slug}', [CardPopUpController::class, 'productDetails']);

    Route::get('/blogs', [CardPopUpController::class, 'blogs']);
    Route::get('/blog-details/{slug}', [CardPopUpController::class, 'blogDetails']);

    Route::get('/news', [CardPopUpController::class, 'news']);
    Route::get('/news-details/{slug}', [CardPopUpController::class, 'newsDetails']);

    Route::get('/about-us', [CardPopUpController::class, 'aboutUs']);



Route::post('/run-mature-project', function (Request $request) {
    $projectId = $request->input('project_id');
    $force = $request->boolean('force', false);
    $debug = $request->boolean('debug', false);

    // Prevent duplicate calls (run only once at a time)
    $lockKey = "process_mature_project_{$projectId}";
    $lock = Cache::lock($lockKey, 300);

    if (! $lock->get()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Command already running. Try again later.'
        ], 429);
    }

    try {
        $options = [];
        if ($debug) $options['--debug'] = true;
        if ($force) $options['--force'] = true;
        if ($projectId) $options['--project-id'] = $projectId;

        Artisan::call('projects:process-mature', $options);

        $output = Artisan::output();

        return response()->json([
            'status' => 'success',
            'message' => 'Command executed successfully.',
            'output' => $output,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    } finally {
        $lock->release();
    }
});
