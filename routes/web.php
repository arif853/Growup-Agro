<?php

use Mpdf\Tag\Pre;
use App\Models\Website\AllCoverImage;
use App\Models\Website\PrivacyPolicy;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CoverImageController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\Website\FaqController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Admin\Website\BlogController;
use App\Http\Controllers\Admin\Career\CareerController;
use App\Http\Controllers\Admin\company\StuffController;
use App\Http\Controllers\Admin\Website\AlbumController;
use App\Http\Controllers\Admin\Website\ClientController;
use App\Http\Controllers\Admin\Website\SliderController;
use App\Http\Controllers\Admin\company\CompanyController;
use App\Http\Controllers\Admin\ManageUser\RoleController;
use App\Http\Controllers\Admin\ManageUser\UserController;
use App\Http\Controllers\Admin\Website\AboutUsController;

use App\Http\Controllers\Admin\Website\ContactController;
use App\Http\Controllers\Admin\Website\CounterController;

use App\Http\Controllers\Admin\Website\GalleryController;
use App\Http\Controllers\Admin\Website\PurposeController;
use App\Http\Controllers\Admin\Website\SettingController;
use App\Http\Controllers\Admin\Website\AchievementController;

use App\Http\Controllers\Admin\Website\NewsArticleController;
use App\Http\Controllers\Admin\Website\TestimonialController;
use App\Http\Controllers\Admin\Website\PlasticAlbumController;
use App\Http\Controllers\Admin\company\GoverningBodyController;
use App\Http\Controllers\Admin\ManageUser\PermissionController;
use App\Http\Controllers\Admin\Website\AboutKeypointController;
use App\Http\Controllers\Admin\Website\AdvertisementController;
use App\Http\Controllers\Admin\Website\AllCoverImageController;
use App\Http\Controllers\Admin\Website\NgoActivitiesController;
use App\Http\Controllers\Admin\Website\PrivacyPolicyController;
use App\Http\Controllers\Admin\Website\CompanyHistoryController;
use App\Http\Controllers\Admin\Website\ContactMessageController;
use App\Http\Controllers\Admin\Website\PlasticGalleryController;
use App\Http\Controllers\Admin\company\BoardOfDirectorController;
use App\Http\Controllers\Auth\Admin\AdminResetPasswordController;
use App\Http\Controllers\Auth\Admin\AdminForgotPasswordController;
use App\Http\Controllers\Admin\company\AdvisoryCommitteeController;
use App\Http\Controllers\Admin\SystemConfiguration\BranchController;
use App\Http\Controllers\Admin\SystemConfiguration\PrefixController;
use App\Http\Controllers\Admin\Website\TermsAndConditionsController;
use App\Http\Controllers\Auth\Investor\InvestorResetPasswordController;
use App\Http\Controllers\Investor\CertificationController;
use App\Http\Controllers\Auth\Investor\InvestorForgotPasswordController;
use App\Http\Controllers\Admin\Investment\GrowUpProject\ProjectController;
use App\Http\Controllers\Admin\SystemConfiguration\AdditionalSetupController;
use App\Http\Controllers\Admin\Investment\GrowUpProject\BusinessTypeController;
use App\Http\Controllers\Admin\Investment\GrowUpProject\InvestmentTypeController;
use App\Http\Controllers\Admin\Investment\GrowUpProject\ProjectCategoryController;
use App\Http\Controllers\Admin\Investment\GrowUpProject\ProjectConfigurationController;
use App\Http\Controllers\Admin\SystemConfiguration\CompanyController as SystemConfigurationCompanyController;

Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'index')->name('home.page');
    Route::get('/about-us', 'aboutUs')->name('about-us.page');
    Route::get('/crretificates', 'cretificates')->name('cretificate.page');
    Route::get('team', 'teamMember')->name('team.page');
    Route::get('/projects', 'projects')->name('projects.page');
    Route::get('/category-wise-projects/{id}', 'categoryWiseProjects')->name('category.projects.page');
    Route::get('/projects/details/{slug}', 'projectDetails')->name('project.details');
    Route::get('/properties/package', 'propertiesPackage')->name('properties-package.page');
    Route::get('/properties/package-details/{slug}', 'propertiesDetails')->name('properties.details');
    Route::get('/properties/packagebyproperty/{slug}','packagebyProperty')->name('properties.category');
    Route::get('/gallery', 'gallaryAlbum')->name('gallary.album.page');
    Route::get('/gallery/{slug}', 'gallary')->name('gallary.page');
    Route::get('/plastic', 'plasticAlbum')->name('plastic-album.page');
    Route::get('/plastic/{slug}', 'plasticGallary')->name('plastic-gallary.page');

    Route::get('/ngo-activities', 'ngoActivities')->name('ngo-activities.page');
    Route::get('/ngo-activities/details/{slug}', 'activityDetails')->name('ngo-activities.details');
    Route::get('/news', 'news')->name('news.page');
    Route::get('/news/details/{slug}', 'newsDetails')->name('news.details');
    Route::get('/blogs', 'blogs')->name('blogs.page');
    Route::get('/blogs/details/{slug}', 'blogDetails')->name('blog.details');
    Route::get('/products', 'product')->name('products.page');
    Route::get('/products/category/{slug}','productsByCategory')->name('products.category');
    Route::get('/products/details/{slug}', 'productDetails')->name('product.details');
    Route::get('/contact-us', 'contactUs')->name('contact-us.page');
    Route::post('/contact-us/submit', 'contactmessage')->name('contactmessage.submit');
    Route::get('/terms-and-conditions', 'termsAndConditions')->name('terms-and-conditions.index');
    Route::get('/privacy-and-policy', 'privacyAndPolicy')->name('privacy-and-policy.index');
    Route::get('/products/{slug}/checkout', 'checkout')->name('checkout');

});

Route::get('/project-certificate/show/{project}/{investor}', [CertificationController::class, 'showProjectCertificate'])
    ->name('project.certificate.show');



Route::middleware(['auth:admin', 'verified'])->group(function () {


    Route::get('/set-module/{module}', function ($module) {
        session(['module' => $module]);
        if ($module === 'ecommerce') {
            return redirect()->route('ecommerce.dashboard');
        }
        elseif ($module === 'investment') {
            return redirect()->route('investment.dashboard');
        }
        elseif ($module === 'accounting') {
            return redirect()->route('dashboard');
        }
        elseif ($module === 'co-op') {
            return redirect()->route('dashboard');
        }
        elseif ($module === 'website') {
            return redirect()->route('dashboard');
        }
        elseif ($module === 'properties') {
            return redirect()->route('properties.dashboard');
        }
        return redirect()->back(); // Or redirect to a default page
    })->name('set.module');

    // Route::view('/investment/chart-of-account/master-coa', 'admin.investment.chart-of-account.master-coa.index')
    // ->name('investment.coa.master-coa.index');
    // Route::view('/investment/chart-of-account/assign-project-coa', 'admin.investment.chart-of-account.assign-project-coa.index')
    //     ->name('investment.coa.assign-project-coa.index');

    Route::view('/investment/accounting/voucher-list', 'admin.investment.accounting.voucher-list.index')
        ->name('investment.accounting.voucher-list.index');
    Route::view('/investment/accounting/income', 'admin.investment.accounting.income.index')
        ->name('investment.accounting.income.index');
    Route::view('/investment/accounting/expense', 'admin.investment.accounting.expense.index')
        ->name('investment.accounting.expense.index');
    Route::view('/investment/accounting/journal-entry', 'admin.investment.accounting.journal-entry.index')
        ->name('investment.accounting.journal-entry.index');
    Route::view('/investment/accounting/receive-voucher', 'admin.investment.accounting.receive-voucher.index')
        ->name('investment.accounting.receive-voucher.index');
    Route::view('/investment/accounting/payment-voucher', 'admin.investment.accounting.payment-voucher.index')
        ->name('investment.accounting.payment-voucher.index');
    Route::view('/investment/accounting/contra-voucher', 'admin.investment.accounting.contra-voucher.index')
        ->name('investment.accounting.contra-voucher.index');
    Route::view('/investment/accounting/journal-voucher', 'admin.investment.accounting.journal-voucher.index')
        ->name('investment.accounting.journal-voucher.index');


    Route::view('/investment/farmer', 'admin.investment.farmer.index')
        ->name('investment.farmer.index');
    Route::view('/investment/farmer/details', 'admin.investment.farmer.view-profile')
        ->name('investment.farmer.details');


    // Route::view('/investment/grow-up-project/project-category', 'admin.investment.growup-projects.project-category.index')
    // ->name('investment.growup.project.category.index');
    // Route::view('/investment/grow-up-project/projects', 'admin.investment.growup-projects.projects.index')
    // ->name('investment.growup.projects.index');
    // Route::view('/investment/grow-up-project/project-category', '
    // ')
    // ->name('investment.growup.project.category.index');
    // Route::view('/investment/grow-up-project/projects', 'admin.investment.growup-projects.projects.index')
    // ->name('investment.growup.projects.index');


    Route::prefix('/dashboard/system-configuration/additional-setup')->controller(AdditionalSetupController::class)->group(function () {
        Route::get('/relation', 'relationindex')->name('system-configuration.additional-setup.relation.index');
        // Relation
        Route::post('/relation/store', 'relationStore')->name('relation.store');
        Route::post('/relation/toggle/{id}','relationToggle')->name('relation.toggle');
        Route::put('/relation/update/{id}', 'relationUpdate')->name('relation.update');
        Route::delete('/relation/destroy/{id}', 'relationDestroy')->name('relation.destroy');

        Route::get('project-security-information/', 'securityindex')->name('system-configuration.additional-setup.security.index');
        Route::post('/project-security-information/store', 'projectSecurityInformationStore')->name('project-security-information.store');
        Route::post('/project-security-information/toggle/{id}','projectSecurityInformationToggle')->name('project-security-information.toggle');
        Route::put('/project-security-information/update/{id}', 'projectSecurityInformationUpdate')->name('project-security-information.update');
        Route::delete('/project-security-information/destroy/{id}', 'projectSecurityInformationDestroy')->name('project-security-information.destroy');

    });

    Route::prefix('/dashboard/system-configuration/prefix')->controller(PrefixController::class)->group(function () {
        Route::get('/', 'index')->name('system-configuration.prefix.index');
        Route::put('/update/{id}', 'update')->name('system-configuration.prefix.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    Route::prefix('/dashboard')->controller(DashboardController::class)->group(function () {
        Route::get('/', 'adminDashboard')->name('dashboard');
    });


    Route::prefix('/dashboard/investment/grow-up-project')->controller(ProjectController::class)->group(function () {
        Route::get('/project', 'index')->name('investment.growup.projects.index');

        Route::get('project/data', 'getProjectsData')->name('project.data');
        Route::get('project/completed/data', 'getCompeletedProjectsData')->name('project.completed.data');
        Route::post('/project/store', 'store')->name('investment.growup.projects.store');
        Route::get('/project/toggle-status/{id}', 'toggleStatus')->name('investment.growup.projects.toggle-status');
        Route::put('/project/update/{id}', 'update')->name('investment.growup.projects.update');
        Route::delete('/project/destroy/{id}', 'destroy')->name('investment.growup.projects.destroy');

        Route::post('/project/media/store', 'storeProjectMedia')->name('investment.growup.project-media.store');
        Route::post('/project/media/update', 'updateProjectMedia')->name('investment.growup.project-media.update');

        Route::post('/project/description/store', 'storeProjectDescription')->name('investment.growup.project-description.store');
        Route::get('/project/details/{projectId}', 'projectDetails')->name('investment.growup.project.details');

        Route::get('/project/investor/list/{projectId}', 'investorList')->name('investment.growup.project.investor.list');
        // Route::post('/project/project-security-information/store', 'projectSecurityInformationQuickAdd')->name('investment.growup.project-description.quick-add-securityinfo');
        Route::get('/projects/{project}/investors/download-pdf', 'downloadInvestorListPDF')->name('projects.investors.pdf');
    });

    Route::prefix('/dashboard/investment/grow-up-project')->controller(ProjectCategoryController::class)->group(function () {
        Route::get('/project-category', 'index')->name('investment.growup.project.category.index');
        Route::post('/project-category/store', 'store')->name('investment.growup.project.category.store');
        Route::get('/project-category/toggle-status/{id}', 'toggleStatus')->name('investment.growup.project.category.toggle-status');
        Route::put('/project-category/update/{id}', 'update')->name('investment.growup.project.category.update');
        Route::delete('/project-category/destroy/{id}', 'destroy')->name('investment.growup.project.category.destroy');
         Route::get('/project-category/project/list/{projeCtcategoryId}', 'projectList')->name('investment.growup.project.list');
    });


    Route::get('/investment/grow-up-project/project-configuration/business-type', [ProjectConfigurationController::class, 'index'])
    ->name('investment.growup.project.config.business-type.index');

    Route::get('/investment/grow-up-project/project-configuration/investment-type', [ProjectConfigurationController::class, 'investmenttypesindex'])
    ->name('investment.growup.project.config.investment-type.index');

    Route::get('/investment/grow-up-project/project-by-business-type', [ProjectConfigurationController::class, 'getBusinessTypeProjects'])
    ->name('investment.growup.project.byBusinessType');

    Route::get('/investment/grow-up-project/project-by/investment-type', [ProjectConfigurationController::class, 'getInvestmentTypeProjects'])
    ->name('investment.growup.project.byInvestmentType');


    Route::prefix('/dashboard/investment/grow-up-project/project-configuration')->controller(BusinessTypeController::class)->group(function () {
        Route::post('/business-types', 'store')->name('investment.growup.business-types.store');
        Route::post('/business-types/quick-add', 'quickAdd')->name('investment.growup.business-types.quick.add');
        Route::post('/business-types/update/{id}', 'update')->name('investment.growup.business-types.update');
        Route::get('/business-types/toggle-status/{id}', 'toggleStatus')->name('investment.growup.business-types.toggle-status');
        Route::delete('/business-types/destroy/type/{id}', 'destroy')->name('investment.growup.business-types.destroy');
    });
    Route::prefix('/dashboard/investment/grow-up-project/project-configuration')->controller(InvestmentTypeController::class)->group(function () {
        Route::post('/investment-types', 'store')->name('investment.growup.investment-types.store');
        Route::post('/investment-types/quick-add', 'quickAdd')->name('investment.growup.investment-types.quick.add');
        Route::post('/investment-types/update/{id}', 'update')->name('investment.growup.investment-types.update');
        Route::get('/investment-types/toggle-status/{id}', 'toggleStatus')->name('investment.growup.investment-types.toggle-status');
        Route::delete('/investment-types/destroy/type/{id}', 'destroy')->name('investment.growup.investment-types.destroy');
    });
    Route::prefix('/dashboard/investment/grow-up-project')->controller(ProjectController::class)->group(function () {
        Route::get('/project', 'index')->name('investment.growup.projects.index');
        Route::post('/project/store', 'store')->name('investment.growup.projects.store');
        Route::get('/project/toggle-status/{id}', 'toggleStatus')->name('investment.growup.projects.toggle-status');
        Route::put('/project/update/{id}', 'update')->name('investment.growup.projects.update');
        Route::delete('/project/destroy/{id}', 'destroy')->name('investment.growup.projects.destroy');

        Route::get('/project/completed', 'CompletedProjects')->name('investment.growup.projects.completed.index');
    });

    Route::prefix('/dashboard/website/album')->controller(AlbumController::class)->group(function () {
        Route::get('/', 'index')->name('album.index');
        Route::post('/store', 'store')->name('album.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('album.toggle-status');
        Route::put('/update/{id}', 'update')->name('album.update');
        Route::delete('/destroy/{id}', 'destroy')->name('album.destroy');
    });

    Route::prefix('/dashboard/website/gallery')->controller(GalleryController::class)->group(function () {
        Route::get('/', 'index')->name('gallery.index');
        Route::post('/store', 'store')->name('gallery.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('gallery.toggle-status');
        Route::put('/update/{id}', 'update')->name('gallery.update');
        Route::delete('/destroy/{id}', 'destroy')->name('gallery.destroy');
    });

    Route::prefix('/dashboard/website/plastic-album')->controller(PlasticAlbumController::class)->group(function () {
        Route::get('/', 'index')->name('plastic-album.index');
        Route::post('/store', 'store')->name('plastic-album.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('plastic-album.toggle-status');
        Route::put('/update/{id}', 'update')->name('plastic-album.update');
        Route::delete('/destroy/{id}', 'destroy')->name('plastic-album.destroy');
    });

    Route::prefix('/dashboard/website/plastic-gallery')->controller(PlasticGalleryController::class)->group(function () {
        Route::get('/', 'index')->name('plastic-gallery.index');
        Route::post('/store', 'store')->name('plastic-gallery.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('plastic-gallery.toggle-status');
        Route::put('/update/{id}', 'update')->name('plastic-gallery.update');
        Route::delete('/destroy/{id}', 'destroy')->name('plastic-gallery.destroy');
    });

    Route::prefix('/dashboard/website/all/cover-photo')->controller(AllCoverImageController::class)->group(function () {
        Route::get('/', 'index')->name('all-cover-photo.index'); // DataTable & View
        Route::get('/edit/{id}', 'edit')->name('all-cover-photo.edit'); // Load modal content
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('all-cover-photo.toggle-status');
        Route::put('/update/{id}', 'update')->name('all-cover-photo.update'); // AJAX update
    });

    Route::prefix('/dashboard')->controller(ContactMessageController::class)->group(function () {
        Route::get('/contact-form', 'contactIndex')->name('contact-form.index');

    });
    // route for advisory committee
    Route::resource('advisory-committee', AdvisoryCommitteeController::class);
    Route::post('/advisory-committee/toggle-status/{id}', [AdvisoryCommitteeController::class, 'toggleStatus'])->name('advisory-committee.toggle-status');

    // route for governing body
    Route::resource('governing-body', GoverningBodyController::class);
    Route::post('/governing-body/toggle-status/{id}', [GoverningBodyController::class, 'toggleStatus'])->name('governing-body.toggle-status');

    // route for board of director
    Route::resource('board-of-director', BoardOfDirectorController::class);
    Route::post('board-of-director/{boardOfDirector}/toggle-status', [BoardOfDirectorController::class, 'toggleStatus'])->name('board-of-director.toggle-status');

    // route for stuff
    Route::resource('stuffs', StuffController::class);
    Route::post('/stuffs/{stuff}/toggle-status', [StuffController::class, 'toggleStatus'])->name('stuffs.toggle-status');

    Route::prefix('/dashboard')->controller(CoverImageController::class)->group(function () {
        Route::post('/cover-image/update/{id}', 'update')->name('cover-image.update');
    });


    Route::prefix('/dashboard/career')->controller(CareerController::class)->group(function () {
        Route::get('/job-category', 'jobCategoryIndex')->name('career-job-category.index');
        Route::get('/all-jobs', 'allJobsIndex')->name('career-all-jobs.index');
        Route::get('/all-applicants', 'allApplicantsIndex')->name('career-all-applicants.index');
    });


    Route::prefix('/dashboard/website')->controller(SliderController::class)->group(function () {
        Route::get('/slider', 'index')->name('slider.index');
        Route::post('/slider/store', 'store')->name('slider.store');
        Route::get('/slider/toggle-status/{id}', 'toggleStatus')->name('slider.toggle-status');
        Route::put('/slider/update/{id}', 'update')->name('slider.update');
        Route::delete('/slider/destroy/{id}', 'destroy')->name('slider.destroy');
    });
    Route::prefix('/dashboard/website')->controller(CounterController::class)->group(function () {
        Route::get('/counter', 'index')->name('counter');
        Route::get('/counter/toggle-status/{id}', 'toggleStatus')->name('counter.toggle-status');
        Route::put('/counter/update/{id}', 'update')->name('counter.update');
    });
    Route::prefix('/dashboard/website')->controller(AboutUsController::class)->group(function () {
        Route::get('/about-us', 'index')->name('about-us');
        Route::get('/about-us/toggle-status/{id}', 'toggleStatus')->name('about-us.toggle-status');
        Route::put('/about-us/update/{id}', 'update')->name('about-us.update');
    });
    Route::prefix('/dashboard/website/about-us')->controller(AboutKeypointController::class)->group(function () {
        Route::get('/keypoint', 'index')->name('keypoint');
        Route::post('/keypoint/store', 'store')->name('keypoint.store');
        Route::get('/keypoint/toggle-status/{id}', 'toggleStatus')->name('keypoint.toggle-status');
        Route::put('/keypoint/update/{id}', 'update')->name('keypoint.update');
        Route::delete('/keypoint/destroy/{id}', 'destroy')->name('keypoint.destroy');
    });
    Route::prefix('/dashboard/website/purpose')->controller(PurposeController::class)->group(function () {
        Route::get('/', 'index')->name('purpose.index');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('purpose.toggle-status');
        Route::put('/update/{id}', 'update')->name('purpose.update');
    });
    Route::prefix('/dashboard/website/company-history')->controller(CompanyHistoryController::class)->group(function () {
        Route::get('/', 'index')->name('company-history.index');
        Route::post('/store', 'store')->name('company-history.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('company-history.toggle-status');
        Route::put('/update/{id}', 'update')->name('company-history.update');
        Route::delete('/destroy/{id}', 'destroy')->name('company-history.destroy');
    });
    Route::prefix('/dashboard/website')->controller(AchievementController::class)->group(function () {
        Route::get('/achievement', 'index')->name('achievement');
        Route::post('/achievement/store', 'store')->name('achievement.store');
        Route::get('/achievement/toggle-status/{id}', 'toggleStatus')->name('achievement.toggle-status');
        Route::put('/achievement/update/{id}', 'update')->name('achievement.update');
        Route::delete('/achievement/destroy/{id}', 'destroy')->name('achievement.destroy');
    });
    Route::prefix('/dashboard/website')->controller(AdvertisementController::class)->group(function () {
        Route::get('/advertisement', 'index')->name('advertisement');
        Route::get('/advertisement/toggle-status/{id}', 'toggleStatus')->name('advertisement.toggle-status');
        Route::put('/advertisement/update/{id}', 'update')->name('advertisement.update');
    });
    Route::prefix('/dashboard/website')->controller(ClientController::class)->group(function () {
        Route::get('/client', 'index')->name('client');
        Route::post('/client/store', 'store')->name('client.store');
        Route::get('/client/toggle-status/{id}', 'toggleStatus')->name('client.toggle-status');
        Route::post('/client/show-url/{id}', 'showURL')->name('client.showUrl');
        Route::put('/client/update/{id}', 'update')->name('client.update');
        Route::delete('/client/destroy/{id}', 'destroy')->name('client.destroy');
    });
    Route::prefix('/dashboard/website')->controller(TestimonialController::class)->group(function () {
        Route::get('/testimonial', 'index')->name('testimonial');
        Route::post('/testimonial/store', 'store')->name('testimonial.store');
        Route::get('/testimonial/toggle-status/{id}', 'toggleStatus')->name('testimonial.toggle-status');
        Route::put('/testimonial/update/{id}', 'update')->name('testimonial.update');
        Route::delete('/testimonial/destroy/{id}', 'destroy')->name('testimonial.destroy');
    });
    Route::prefix('/dashboard/website')->controller(NewsArticleController::class)->group(function () {
        Route::get('/news', 'index')->name('news.index');
        Route::post('/news/category/store', 'storeCategory')->name('news-category.store');
        Route::get('/news/category/toggle-status/{id}', 'toggleCategoryStatus')->name('news-category.toggle-status');
        Route::put('/news/category/update/{id}', 'updateCategory')->name('news-category.update');
        Route::delete('/news/category/destroy/{id}', 'destroyCategory')->name('news-category.destroy');
        Route::post('/news/store', 'store')->name('news.store');
        Route::get('/news/toggle-status/{id}', 'toggleStatus')->name('news.toggle-status');
        Route::put('/news/update/{id}', 'update')->name('news.update');
        Route::delete('/news/destroy/{id}', 'destroy')->name('news.destroy');
    });
    Route::prefix('/dashboard/website')->controller(BlogController::class)->group(function () {
        Route::get('/blog', 'index')->name('blog.index');
        Route::post('/blog/category/store', 'storeCategory')->name('blog-category.store');
        Route::get('/blog/category/toggle-status/{id}', 'toggleCategoryStatus')->name('blog-category.toggle-status');
        Route::put('/blog/category/update/{id}', 'updateCategory')->name('blog-category.update');
        Route::delete('/blog/category/destroy/{id}', 'destroyCategory')->name('blog-category.destroy');
        Route::post('/blog/store', 'store')->name('blog.store');
        Route::get('/blog/toggle-status/{id}', 'toggleStatus')->name('blog.toggle-status');
        Route::put('/blog/update/{id}', 'update')->name('blog.update');
        Route::delete('/blog/destroy/{id}', 'destroy')->name('blog.destroy');
    });
    Route::prefix('/dashboard/website')->controller(FaqController::class)->group(function () {
        Route::get('/faq', 'index')->name('faq');
        Route::post('/faq/store', 'store')->name('faq.store');
        Route::get('/faq/toggle-status/{id}', 'toggleStatus')->name('faq.toggle-status');
        Route::put('/faq/update/{id}', 'update')->name('faq.update');
        Route::delete('/faq/destroy/{id}', 'destroy')->name('faq.destroy');
    });
    Route::prefix('/dashboard/website')->controller(ContactController::class)->group(function () {
        Route::get('/contact', 'index')->name('contact');
        Route::post('/contact/store', 'store')->name('contact.store');
        Route::get('/contact/toggle-status/{id}', 'toggleStatus')->name('contact.toggle-status');
        Route::put('/contact/update/{id}', 'update')->name('contact.update');
        Route::delete('/contact/destroy/{id}', 'destroy')->name('contact.destroy');
    });
    Route::prefix('/dashboard/website')->controller(TermsAndConditionsController::class)->group(function () {
        Route::get('/terms', 'index')->name('terms.index');
        Route::put('/terms/update', 'update')->name('terms.update');
    });
    Route::prefix('/dashboard/website')->controller(PrivacyPolicyController::class)->group(function () {
        Route::get('/privacy', 'index')->name('privacy.index');
        Route::put('/privacy/update', 'update')->name('privacy.update');
    });

    Route::prefix('/dashboard/website/ngo')->controller(NgoActivitiesController::class)->group(function () {
        Route::get('/', 'index')->name('ngo.index');
        Route::post('/store', 'store')->name('ngo.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('ngo.toggle-status');
        Route::put('/update/{id}', 'update')->name('ngo.update');
        Route::delete('/destroy/{id}', 'destroy')->name('ngo.destroy');
    });
    Route::prefix('/dashboard')->controller(SettingController::class)->group(function () {
        Route::get('/setting', 'index')->name('setting.index');
        Route::put('/setting/update/{id}', 'update')->name('setting.update');
    });

    Route::prefix('/dashboard/system-configuration/company')->controller(SystemConfigurationCompanyController::class)->group(function () {
        Route::get('/', 'index')->name('company.index');
        Route::get('/upazilas/{districtId}', 'getUpazilasByDistrict');
        Route::put('/company-information-update/{id}', 'companyInformationUpdate')->name('company.company-information-update');
        Route::put('/contact-information-update/{id}', 'contactInformationUpdate')->name('company.contact-information-update');
        Route::put('/brand-setting-update/{id}', 'brandSettingUpdate')->name('company.brand-setting-update');
        Route::put('/application-setting-update/{id}', 'applicationSettingUpdate')->name('company.application-setting-update');
        Route::put('/company-document-update/{id}', 'companyDocumentUpdate')->name('company.company-document-update');
    });

    Route::prefix('/dashboard/system-configuration')->controller(BranchController::class)->group(function () {
        Route::get('/branch', 'index')->name('branch.index');
        Route::post('/branch/store', 'store')->name('branch.store');
        Route::post('/branch/toggle/{id}','branchToggle')->name('branch.toggle');
        Route::put('/branch/update/{id}', 'branchUpdate')->name('branch.update');
        Route::delete('/branch/destroy/{id}', 'branchDestroy')->name('branch.destroy');
        Route::post('/branch/assignment', 'storeAssignment')->name('branch.assignments.store');
        Route::delete('/branch/assigned-branch/{id}/delete', 'assignedBranchDestroy')->name('assigned-branch.destroy');
    });

    Route::prefix('/dashboard/maintenance')->controller(MaintenanceController::class)->group(function () {
        Route::get('/', 'index')->name('maintenance');
        Route::get('/cache-clear', 'clearCache')->name('cache-clear');
        Route::get('/storage-link', 'storageLink')->name('storage-link');
    });

    Route::resource('/dashboard/manageuser', UserController::class);
    Route::get('/dashboard/manageuser/status/{id}', [UserController::class, 'status'])->name('status.manageuser');
    Route::resource('/dashboard/manageuserrole', RoleController::class);
    Route::get('/dashboard/manageuserrole/role/{roleId}', [RoleController::class, 'addPermissionToRole'])->name('manageuserrole.addPermissionToRole');
    Route::put('/dashboard/manageuserrole/role/{roleId}', [RoleController::class, 'givePermissionToRole'])->name('manageuserrole.givePermissionToRole');
    Route::resource('/dashboard/permission', PermissionController::class);

});
// web.php
Route::get('/investment/farmer', [FarmerController::class, 'index'])->middleware(['auth:admin', 'verified'])->name('investment.farmer.index');
Route::get('/farmers/list', [FarmerController::class, 'list'])->middleware(['auth:admin', 'verified'])->name('farmers.list'); // for DataTables AJAX
Route::post('/farmers/store', [FarmerController::class, 'store'])->middleware(['auth:admin', 'verified'])->name('farmers.store');
Route::post('/farmer/update-status/{id}', [FarmerController::class, 'updateStatus'])->middleware(['auth:admin', 'verified'])->name('farmers.updateStatus');
Route::delete('/farmers/delete/{id}', [FarmerController::class, 'destroy'])->middleware(['auth:admin', 'verified'])->name('farmers.destroy');
Route::get('/farmers/{id}/edit', [FarmerController::class, 'edit'])->middleware(['auth:admin', 'verified'])->name('farmers.edit');
Route::post('/farmers/update/{id}', [FarmerController::class, 'update'])->middleware(['auth:admin', 'verified'])->name('farmers.update');


Route::view('/farmer/dashboard', 'farmer.dashboard')->name('farmer.dashboard');
Route::view('/farmer/profile', 'farmer.profile')->name('farmer.profile');
Route::view('/farmer/project-history', 'farmer.project-history')->name('farmer.project.history');

Route::controller(LoginController::class)->group(function () {

    Route::get('/login/admin', 'loginPage')->name('login');

    Route::post('/admin-login', 'adminLogin')->name('admin-login');
    Route::post('/custom-logout', 'logout')->name('custom-logout');

    Route::post('/login/investor', 'investorLogin')->name('investor-login');
    Route::get('/logout/investor', 'investorLogout')->name('investor-logout');

    Route::post('/login/customer', 'customerLogin')->name('customer-login');
    Route::get('/logout/customer', 'customerLogout')->name('customer-logout');
});
Route::controller(RegistrationController::class)->group(function () {
    Route::post('/register', 'registrationPage')->name('register');
    Route::post('/register/investor', 'investorRegistration')->name('register.investor');
    Route::post('/register/customer', 'customerRegistration')->name('register.customer');
});

// Admin
Route::get('/admin/forgot-password', [AdminForgotPasswordController::class, 'showLinkRequestForm'])->name('admin.password.request');
Route::post('/admin/forgot-password', [AdminForgotPasswordController::class, 'sendResetLinkEmail'])->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [AdminResetPasswordController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/admin/reset-password', [AdminResetPasswordController::class, 'reset'])->name('admin.password.update');

// Investor
Route::get('/investor/forgot-password', [InvestorForgotPasswordController::class, 'showLinkRequestForm'])->name('investor.password.request');
Route::post('/investor/forgot-password', [InvestorForgotPasswordController::class, 'sendResetLinkEmail'])->name('investor.password.email');
Route::get('/investor/reset-password/{token}', [InvestorResetPasswordController::class, 'showResetForm'])->name('investor.password.reset');
Route::post('/investor/reset-password', [InvestorResetPasswordController::class, 'reset'])->name('investor.password.update');

Route::get('/admin/grow-up/certificates', [CertificateController::class, 'index'])->middleware(['auth:admin', 'verified'])->name('admin.certificate.index');
Route::post('/admin/grow-up/certificates', [CertificateController::class, 'store'])->middleware(['auth:admin', 'verified'])->name('admin.certificate.store');

Route::get('/admin/certificates/{certificate}', [CertificateController::class, 'show'])->middleware(['auth:admin', 'verified'])->name('admin.certificate.show');

// This route will handle the update submission
Route::put('/admin/certificates/{certificate}', [CertificateController::class, 'update'])->middleware(['auth:admin', 'verified'])->name('admin.certificate.update');
Route::delete('/admin/certificates/delete/{certificate}', [CertificateController::class, 'destroy'])->middleware(['auth:admin', 'verified'])->name('admin.certificate.destroy');

require __DIR__ . '/auth.php';
require __DIR__ . '/accounting.php';
require __DIR__ . '/ecommerce.php';
require __DIR__ . '/investment.php';
require __DIR__ . '/properties.php';
