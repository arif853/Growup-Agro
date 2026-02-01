<?php

namespace App\Providers;

use App\Models\Property;
use App\Models\Website\News;
use App\Models\Website\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\Website\AllCoverImage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\Ecommerce\Product\Category;
use App\Models\Investment\GrowUp\ProjectCategory;
use App\Models\Admin\SystemConfiguration\CompanyInformation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        if (Schema::hasTable('all_cover_images')) {
            $allCoverImages = AllCoverImage::all();
            view()->share('allCoverImages', $allCoverImages);
        } else {
            view()->share('allCoverImages', collect());
        }
        
        if (Schema::hasTable('settings')) {
            $setting = Setting::first();
            view()->share('setting', $setting);
        } else {
            view()->share('setting', null);
        }

        if (Schema::hasTable('news')) {
            $newses = News::with('newsCategory')
                ->latest()
                ->take(2)
                ->get();
            view()->share('newses', $newses ?? null);
        } else {
            view()->share('newses', null);
        }

        if(Schema::hasTable('project_categories') && Schema::hasTable('products')) {
            $projectCategories = ProjectCategory::with('projects')->get();
            view()->share('projectCategories', $projectCategories ?? null);
        }

        if (Schema::hasTable('categories') && Schema::hasTable('products')) {
            $categories = Category::where('status', 1)
                ->whereNotNull('category_id')
                ->whereNotNull('slug')
                ->whereHas('subCategoryProducts', function ($query) {
                    $query->where('status', true);
                })
                ->get();
            view()->share('categories', $categories ?? null);
        } else {
            view()->share('categories', null);
        }
        if (Schema::hasTable('properties') && Schema::hasTable('products')) {
            $properties = Property::where('status', 1)
                ->whereNotNull('slug')
                ->get();
            view()->share('properties', $properties ?? null);
        } else {
            view()->share('properties', null);
        }

        if (Schema::hasTable('company_information')) {
            $companyInformation = CompanyInformation::with(
                'contactInformation',
                'brandSetting',
                'applicationSetting',
                'companyDocument'
            )->first();
            view()->share('companyInformation', $companyInformation);
        } else {
            view()->share('companyInformation', null);
        }

        Paginator::useBootstrap();
    }
}
