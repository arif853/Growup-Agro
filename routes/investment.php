<?php

use App\Http\Controllers\Admin\Investment\InvestmentDashboardController;
use App\Http\Controllers\Admin\Investment\InvestorController;
use App\Http\Controllers\Admin\Investment\InvestorPasswordController;
use App\Http\Controllers\Admin\Investment\ProjectInvestController;
use App\Http\Controllers\Admin\Investment\ReportController;
use App\Http\Controllers\Admin\Investment\WalletController;
use App\Http\Controllers\Investor\CertificationController;
use App\Http\Controllers\Investor\DepositRequestController;
use App\Http\Controllers\Investor\InvestmentHistoryController;
use App\Http\Controllers\Investor\InvestorCertificateController;
use App\Http\Controllers\Investor\InvestorDashboardController;
use App\Http\Controllers\Investor\InvestorInvoiceController;
use App\Http\Controllers\Investor\InvestorSectionController;
use App\Http\Controllers\Investor\InvestorWalletController;
use App\Http\Controllers\Investor\InvoiceGenerateController;
use App\Http\Controllers\Investor\ProjectInvestmentController;
use App\Http\Controllers\Investor\WithdrawRequestController;
use App\Http\Controllers\ShurjopayController;
use Illuminate\Support\Facades\Route;



Route::middleware(['auth:admin', 'verified'])->group(function () {
    Route::prefix('/investment/dashboard')->controller(InvestmentDashboardController::class)->group(function () {
       Route::get('/', 'dashboard')->name('investment.dashboard');
    });
    Route::prefix('/investment/dashboard')->controller(InvestorController::class)->group(function () {
        Route::get('/upazilas/{districtId}', 'getUpazilasByDistrict');
        Route::get('/investor', 'index')->name('investor.index');
        Route::get('investors/data','getInvestorsData')->name('investor.data');
        Route::post('/investor/store', 'store')->name('investor.store');
        Route::get('/investor/{id}', 'details')->name('investor.details');
        Route::get('/investor/{investor}/edit', 'edit')->name('investor.edit');
        Route::put('/investor/{investor}', 'update')->name('investor.update');
        Route::post('/investor/{id}/toggle-status','toggleStatus')->name('investor.toggleStatus');
        Route::post('/investor/bank-information/{investor}', 'bankInformationUpdate')->name('investor.bank-information.update');
        Route::get('/investment/investment-list', 'projectList')->name('investment.investment.index');
        Route::get('/investment/project-investors/{projectSlug}', 'investorList')->name('investment.project-invetors');
    });
    Route::prefix('/investment/dashboard')->controller(WalletController::class)->group(function () {
        Route::post('/wallet/recharge', 'recharge')->name('wallet.recharge');
        Route::get('/wallet/wallet-deposit', 'walletDeposit')->name('investment.transaction.wallet-deposit.index');
        Route::get('/wallet/wallet-history', 'walletHistory')->name('investment.transaction.wallet-history.index');
        Route::post('/deposit-requests/{depositRequest}/process', 'process')->name('deposit-requests.process');

        Route::get('/transaction/withdraw', 'withdraw')->name('investment.transaction.withdraw.index');
        Route::post('/withdraw/requests/{withdrawRequest}/process', 'withdrawProcess')->name('withdraw-requests.process');


        Route::get('/wallet/all-invoices', 'allInvoices')->name('investment.transaction.all-invoices.index');
        Route::get('/wallet/all-invoices/investment-wise/project', 'investmentWiseProjects')->name('investment.wise.projects');

        Route::get('/wallet/all-invoices/investment-wise/project/invoixes', 'investmentWiseProjectsInvoices')->name('investment.wise.projects.invoices');
    });
    Route::prefix('/investment/dashboard')->controller(ProjectInvestController::class)->group(function () {
        Route::get('/transaction/project-invest', 'projectInvest')->name('investment.transaction.project-invest.index');
        Route::get('/transaction/project-invest/{project}/details', 'projectInvestDetails')->name('investment.transaction.project-invest.details');
        Route::get('/transaction/project-invest/roi/{project}/details', 'projectRoiDetails')->name('investment.transaction.project-roi.details');
        Route::get('/transaction/project-invest/capital-return/{project}/details', 'projectCapitalReturnDetails')->name('investment.transaction.project-capital-return.details');

        Route::get('/investor/project-roi/{projectId}/{investorId}', 'projectRoiList')->name('investment.transaction.project-roi-list');
    });

    Route::prefix('/investment/dashboard')->controller(ReportController::class)->group(function () {
        Route::get('/project-report', 'projectReport')->name('project-report.index');
        Route::get('/investment-report', 'investmentReport')->name('investment-report.index');
        Route::get('/withdraw-report', 'withdrawReport')->name('withdraw-report.index');
    });
});
Route::get('/investor/set-password/{investor}', [InvestorPasswordController::class, 'showSetPasswordForm'])->middleware('signed')->name('investor.set-password.form');
Route::post('/investor/set-password/{investor}', [InvestorPasswordController::class, 'setPassword'])->name('investor.set-password.submit');

Route::prefix('/dashboard')->controller(InvoiceGenerateController::class)->group(function () {
        Route::get('/invoice/pdf/{invoice_no}', 'invoicePdf')->name('invoice.pdf');
    });

Route::middleware(['auth:investor'])->group(function () {
    Route::prefix('/investor')->controller(InvestorDashboardController::class)->group(function () {
         Route::get('/dashboard', 'dashboard')->name('investor.dashboard');
    });
    Route::prefix('investor')->controller(InvestorSectionController::class)->group(function () {
        Route::get('/profile', 'profile')->name('investor.profile');
        Route::get('/profile/edit', 'editProfile')->name('investor.edit-profile');
        Route::put('/profile/update', 'updateProfile')->name('investor.update-profile');
        Route::put('/profile/password', 'updatePassword')->name('investor.password-update');
        Route::post('/bankinginformation/store', 'storeBankingInformation')->name('investor.bankinginformation.store');
        Route::put('/bankinginformation/update/{id}', 'updateBankingInformation')->name('investor.bankinginformation.update');
        Route::post('/nominee/information/store', 'storeNomineeInformation')->name('investor.nomineeformation.store');
        Route::put('/nominee/information/update/{id}', 'updateNomineeInformation')->name('investor.nomineeinformation.update');
        Route::get('/upazilas/{districtId}', 'getUpazilasByDistrict');
        Route::post('/contact/information/store', 'storeInformation')->name('investor.information.store');
        Route::put('/contact/information/update/{id}', 'updateInformation')->name('investor.information.update');
        Route::get('/project-list', 'projectList')->name('investor.project-list');
        Route::get('/invested-project', 'investedProject')->name('investor.invested-project');

        Route::get('/invested-project/loyalty-points', 'investorProjectShareLoyaltyPoints')->name('investor.project.share.loyalty-points');
        Route::get('/project-details/{slug}', 'projectDetails')->name('investor.project-details');

        Route::get('/product/list', 'productList')->name('investor.product-list');
        Route::get('/product/details/{slug}', 'productDetails')->name('investor.product-details');
        Route::get('/product/place-order', 'storeOrder')->name('investor.product-details.place-order');
        Route::get('/product-orders', 'productOrders')->name('investor.product-orders');

        Route::get('/properties/list', 'propertiesList')->name('investor.properties-list');
        Route::get('/properties/details/{slug}', 'propertiesDetails')->name('investor.properties-details');
        Route::get('/property/order/list', 'propertyOrderList')->name('investor.property.order.list');
    });
    Route::prefix('investor')->controller(InvestmentHistoryController::class)->group(function () {
        Route::get('/investment-history', 'investmentHistory')->name('investor.investment-history');
        Route::get('investment-history/data','getInvestmentHistoryData')->name('investment.history.data');
        Route::get('/investment-history/project/{project}', 'projectWise')->name('projectwise-investment-history');
        Route::get('/investor/project-roi/{projectId}', 'projectRoiList')->name('project-roi-list');
    });

    Route::prefix('investor')->controller(InvestorInvoiceController::class)->group(function () {
        Route::get('/invoice/investment/history', 'investment')->name('investor.invoice.investment');
        Route::get('/invoice/roi/history', 'roi')->name('investor.invoice.roi');
        Route::get('/invoice/pdf/{invoice_no}', 'roiPDF')->name('roi.pdf');

        Route::get('/invoice/investment/return/history', 'investmentreturn')->name('investor.invoice.investmentreturn');
        Route::get('/invoice/return/pdf/{invoice_no}', 'investmentreturnPDF')->name('investmentreturn.pdf');

        Route::get('/invoice/recharge/history', 'recharge')->name('investor.invoice.recharge');
    });

    Route::prefix('/investor')->controller(ProjectInvestmentController::class)->group(function () {
        // Route::post('/project/invest', 'projectInvest')->name('project.invest');
        Route::post('/project/invest-from-wallet', 'investFromWallet')
         ->name('project.invest.wallet');
        Route::post('/project/invest-via-shurjopay', 'initiateShurjopayInvestment')
         ->name('project.invest.shurjopay.initiate');
    });

    Route::prefix('/dashboard')->controller(DepositRequestController::class)->group(function () {
        Route::get('/wallet/deposit', 'deposit')->name('wallet-deposit');
        Route::post('/wallet/deposit',  'store')->name('investor.deposit.store');

        Route::post('/wallet/deposit/shurjopay/initiate', 'initiate')->name('shurjopay.initiate');
    });
    Route::prefix('/dashboard/investor/wallet')->controller(WithdrawRequestController::class)->group(function () {
        Route::get('/wallet-withdraw', 'walletWithdraw')->name('wallet-withdraw');
        Route::post('/withdraw',  'store')->name('investor.withdraw.store');
    });
    Route::prefix('/dashboard')->controller(InvestorWalletController::class)->group(function () {
        Route::get('/wallet/history', 'walletHistory')->name('wallet.history');
    });
    Route::prefix('/dashboard/investor/certifications')->controller(CertificationController::class)->group(function () {
            Route::get('/project-certificates', 'projectCertificates')->name('project.certificates');
            Route::get('/project-certificates/loyalty-points', 'projectCertificateLoyaltyPoints')->name('project.certificate.loyalty-points');


            Route::get('/tax-certificates', 'taxCertificates')->name('tax.certificates');
            Route::get('/tax-certificate/download/{fiscal_year_start}', 'downloadTaxCertificate')->name('tax.certificate.download');
            Route::post('/project-certificates-data','data')->name('project.certificates.data');
        });

            Route::get('/investor/certificates/{project}/{investor_id}', [InvestorCertificateController::class, 'show'])->middleware('guest')
            ->name('investor.certificates.show');
});
Route::get('/shurjopay/payment/callback', [ShurjopayController::class, 'handleCallback'])->name('shurjopay.callback');
// Route::get('/investor/certificates', [InvestorCertificateController::class, 'index'])
//         ->name('investor.certificates.index');
