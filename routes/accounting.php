<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Investment\ChartOfAccount\ExpenseController;
use App\Http\Controllers\Admin\Investment\ChartOfAccount\CurrencyTypeController;
use App\Http\Controllers\Admin\Investment\ChartOfAccount\ChartOfAccountController;
use App\Http\Controllers\Admin\Investment\ChartOfAccount\ExpenseCategoryController;
use App\Http\Controllers\Admin\Investment\ChartOfAccount\CashAndBankAccountsController;


Route::middleware(['auth:admin', 'verified'])->group(function () {
     Route::view('/accounting/dashboard', 'admin.accounting.dashboard')->name('accounting.dashboard');

     Route::prefix('/dashboard/investment/chart-of-account')->controller(ChartOfAccountController::class)->group(function () {
        Route::get('/', 'index')->name('investment.coa.master-coa.index');
        Route::get('/tree', 'ajaxTree')->name('investment.coa.master-coa.tree');

        Route::post('/store', 'store')->name('investment.coa.master-coa.store');
        Route::get('/{id}/edit', 'edit')->name('investment.coa.master-coa.edit');
        Route::post('/toggle/{id}','chartofAccountToggle')->name('investment.coa.master-coa.toggle');
        Route::get('/show/{id}','show')->name('investment.coa.master-coa.show');
        Route::put('/update/{id}', 'update')->name('investment.coa.master-coa.update');
        Route::post('/destroy/{id}', 'destroy')->name('investment.coa.master-coa.destroy');

        Route::get('/get-coas-by-type/{typeId}', 'getCoasByType')->name('get-coas-by-type');
    });

    Route::prefix('/dashboard/accounting')->controller(CashAndBankAccountsController::class)->group(function () {
        Route::get('/cash-and-bank-accounts', 'index')->name('cash-and-bank-accounts.index');
        Route::post('/cash-accounts/store', 'cashAccountStore')->name('cash-accounts.store');
        Route::put('/cash-accounts/update/{id}', 'cashAccountUpdate')->name('cash-accounts.update');
        Route::post('/bank-accounts/store', 'bankAccountStore')->name('bank-accounts.store');
        Route::put('/bank-accounts/update/{id}', 'bankAccountUpdate')->name('bank-accounts.update');
        Route::delete('/cash-and-bank-accounts/destroy/{id}', 'destroy')->name('cash-and-bank-accounts.destroy');
        Route::post('/cash-and-bank-accounts/toggle/{id}','cashAndBankStatusToggle')->name('cash_and_bank_account.toggle');
    });

    Route::get('/dashboard/cash-banks/{accountId}/edit', [CashAndBankAccountsController::class, 'editCashAndBankAccounts']);
    Route::get('/cash-bank-accounts/fetch', [CashAndBankAccountsController::class, 'fetchCashAndBankAccounts']);
    Route::get('/cash-bank-accounts/boxview', [CashAndBankAccountsController::class, 'getBoxViewHtml']);
    Route::get('/dashboard/cash-banks/counters', [CashAndBankAccountsController::class, 'counter']);
    Route::post('/dashboard/cash-banks/update-status/{id}', [CashAndBankAccountsController::class,'updateStatus'])->name('accounting-setup');
    Route::delete('/dashboard/cash-banks/delete/{id}', [CashAndBankAccountsController::class,'destroy'])->name('account.bank.delete');
    Route::post('/dashboard/cash-banks/update/{id}', [CashAndBankAccountsController::class,'update'])->name('account.update');

    Route::get('/expenses/{id}/voucher', [ExpenseController::class, 'voucher']);

    Route::prefix('/dashboard/accounting')->controller(ExpenseController::class)->group(function () {
        Route::get('/expenses', 'index')->name('expenses.index');
        Route::get('expenses/data', 'getExpensesData')->name('expenses.data');
        Route::get('/expenses/other-expenses/create', 'otherExpensesCreate')->name('other-expenses.create');
        Route::post('/expenses/store', 'store')->name('expenses.store');
        Route::get('/expenses/{id}/edit','edit')->name('expenses.edit');
        Route::put('/expenses/update/{id}', 'update')->name('expenses.update');
        Route::delete('/expenses/destroy/{id}', 'destroy')->name('expenses.destroy');

        Route::get('/expens/voucher/{id}','expenseVoucher')->name('expense.voucher');
        Route::get('/expenses/export-pdf-filtered', 'exportPdfFiltered')->name('expenses.exportPdfFiltered');
    });

    Route::get('/dashboard/expenses/counters', [ExpenseController::class, 'counter'])->name('expenses.counters-data');

    Route::post('/dashboard/ep-categories/update-status/{id}', [ExpenseCategoryController::class,'updateStatus']);
    Route::get('/dashboard/ep-categories/counters', [ExpenseCategoryController::class,'ep_counters']);
    Route::get('/dashboard/account-setup', [ExpenseCategoryController::class,'accountingSetup'])->name('accounting-setup');
    Route::get('/get-child-nodes', [ExpenseCategoryController::class,'get_child_nodes'])->name('accounting-setups');
    Route::post('/ep-category-store', [ExpenseCategoryController::class,'ep_category_store'])->name('ep-category.store');
    Route::get('/ep-categories', [ExpenseCategoryController::class, 'fetchAll'])->name('ep.categories.fetch');
    Route::delete('/ep-category-delete/{id}', [ExpenseCategoryController::class, 'destroy'])->name('ep-category.destroy');
    Route::get('/ep/categories/{id}', [ExpenseCategoryController::class, 'edit'])->name('ep.categories.edit');
    Route::put('/ep/categories/{id}', [ExpenseCategoryController::class, 'update'])->name('ep.categories.update');

    Route::prefix('/dashboard/investment/chart-of-account/assign-project-coa')->controller(ChartOfAccountController::class)->group(function () {
        //Assign COA to Project
        Route::get('/projects/{id}/assigned-coas', 'getAssignedCoas')->name('investment.coa.assign-project-coa.getAssignedCoas');
        Route::get('/show','assignCOA')->name('investment.coa.assign-project-coa.assign.coa.show');
        Route::post('/store/{id}','assignCoasToProject')->name('investment.coa.assign-project-coa.assign.coa.store');
    });

    Route::resource('/dashboard/currency_type', CurrencyTypeController::class);
    Route::get('/dashboard/currency_type/activeordeactive/{Id}', [CurrencyTypeController::class,'activeordeactive'])->name('currency_type.activeordeactive');

});
