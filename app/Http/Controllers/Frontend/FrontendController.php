<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use App\Models\Property;
use App\Models\Certificate;
use App\Models\Website\Faq;
use App\Models\Website\Ngo;
use App\Models\Website\Blog;
use App\Models\Website\News;
use Illuminate\Http\Request;
use App\Models\Gallery\Album;
use App\Models\Website\About;
use App\Models\ContactMessage;
use App\Models\Website\Client;
use App\Models\Website\Slider;
use App\Models\Gallery\Gallery;
use App\Models\PropertyPackage;
use App\Models\Website\Contact;
use App\Models\Website\Counter;
use App\Models\Website\Purpose;
use App\Models\Website\Achievement;
use App\Models\Website\StuffMember;
use App\Models\Website\Testimonial;
use App\Http\Controllers\Controller;
use App\Models\Website\BlogCategory;
use App\Models\Website\NewsCategory;
use App\Models\Website\PlasticAlbum;
use Illuminate\Support\Facades\Auth;
use App\Models\Website\AboutKeypoint;
use App\Models\Website\Advertisement;
use App\Models\Website\GoverningBody;
use App\Models\Website\PrivacyPolicy;
use App\Models\Website\CompanyHistory;
use App\Models\Website\PlasticGallery;
use App\Models\Ecommerce\Product\Brand;
use App\Models\Website\BoardOfDirector;
use App\Models\Website\TermAndCondition;
use App\Models\Ecommerce\Product\Product;
use App\Models\Investment\GrowUp\Project;
use App\Models\Website\AdvisoryCommittee;
use App\Models\Ecommerce\Product\Category;
use App\Models\Investment\GrowUp\InvestmentType;
use App\Models\Investment\GrowUp\ProjectCategory;

class FrontendController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', true)->get();

        $counter = Counter::where('status', true)->first();
        $about = About::first();
        $aboutCounters = AboutKeypoint::where('status', true)
            ->latest()
            ->take(4)
            ->get();
        $purpouses = Purpose::where('status', true)->get();
        $historys = CompanyHistory::where('status', true)->get();
        $achivements = Achievement::where('status', true)
            ->latest()
            ->take(4)
            ->get();
        $advertisment = Advertisement::where('status', true)->first();
        $clients = Client::where('status', true)->get();

        $testimonials = Testimonial::where('status', true)->get();
        $activities = Ngo::where('status', true)->latest()->take(3)->get();
        $allnews = News::with('newsCategory')
            ->where('status', true)
            ->latest()
            ->take(6)
            ->get();
        $blogs = Blog::with('blogCategory')
            ->where('status', true)
            ->latest()
            ->take(6)
            ->get();
        $faqs = Faq::where('status', true)->get();
        $contacts = Contact::where('status', true)->orderBy('id', 'asc')
            ->take(3)
            ->get();

        $investmentTypes = InvestmentType::where('status', true)->where('parent_type', null)->get();


        // $projects = Project::where('status', 1)->inRandomOrder()->take(3)->get();

        $categories = Category::where('status', 1)
            ->whereNotNull('category_id')
            ->whereHas('subCategoryProducts', function ($query) {
                $query->where('status', true);
            })
            ->get();

        $products = Product::with(['images', 'subCategory'])
            ->where('status', true)
            ->whereHas('subCategory', function ($query) {
                $query->where('status', 1);
            })
            ->inRandomOrder()
            ->take(6)
            ->get();


        $properties = Property::where('status', 1)
            ->whereHas('package', function ($query) {
                $query->where('status', true);
            })
            ->get();

        $propertypackages = PropertyPackage::with('property')
            ->where('status', true)
            ->whereHas('property', function ($query) {
                $query->where('status', 1);
            })
            ->inRandomOrder()
            ->take(6)
            ->get();


        // Get upcoming projects (not started yet)
        $upcomingProjects = Project::with(['businessType','projectInvestment','projectCategory'])->where('project_start_date', '>', now())
            ->where('status', 1)->orderBy('project_start_date')->take(3)->get();

        // Define the threshold for short/long term (5 months = 150 days)
        $durationThreshold = 150;

        // 1. Get truly LIVE/Running projects (started but not ended, and active)
        $liveProjects = Project::with(['businessType','projectInvestment','projectCategory'])
            // Project started in the past or today
            ->where('project_start_date', '>', now())
            // ->where('project_end_date', '>=', now())
            ->where('status', 1)
            ->latest()
            ->orderBy('project_start_date', 'desc')
            ->take(6)
            ->get();

        // 2. Get Short Term projects (less than 150 days duration, and active)
        $shortTermProjects = Project::with(['businessType','projectInvestment','projectCategory'])
            ->where('project_duration_actual', '<', $durationThreshold)
            // ->where('status', 1)
            ->latest()
            ->orderBy('project_start_date', 'desc')
            ->take(3)
            ->get();

        // 3. Get Long Term projects (150 days or more duration, and active)
        $longTermProjects = Project::with(['businessType','projectInvestment','projectCategory'])
            ->where('project_duration_actual', '>=', $durationThreshold)
            // ->where('status', 1)
            ->latest()
            ->orderBy('project_start_date', 'desc')
            ->take(3)
            ->get();

        // 4. Get COMPLETED/Matured projects (ended, inactive)
        $completedProjects = Project::with([
                'businessType',
                'projectInvestment',
                'projectCategory'
            ])
            ->where('project_end_date', '<', now()) // Ended in the past
            ->where('status', 0) // Status is inactive/completed
            ->latest()
            ->take(3)
            ->get();

        // 5. Combine and Limit for the 'All Projects' tab
        $allProjects = $liveProjects
            ->merge($longTermProjects)
            ->merge($shortTermProjects)
            ->merge($completedProjects)
            // IMPORTANT: If you want the 6 overall newest projects, you must sort the merged collection
            ->sortByDesc(function ($p) {
                $d = data_get($p, 'project_start_date');
                return $d instanceof Carbon ? $d : ($d ? Carbon::parse($d) : Carbon::createFromTimestamp(0));
            });

        // The collection used for the default 'All Projects' view
        $limitedProjects = $allProjects->take(6);

        return view('frontend.index', [
            'sliders' => $sliders,
            'counter' => $counter,
            'about' => $about,
            'aboutCounters' => $aboutCounters,
            'historys' => $historys,
            'purpouses' => $purpouses,
            'achivements' => $achivements,
            'advertisment' => $advertisment,
            'clients' => $clients,
            'testimonials' => $testimonials,
            'activities' => $activities,
            'faqs' => $faqs,
            'allnews' => $allnews,
            'blogs' => $blogs,
            'contacts' => $contacts,
            'investmentTypes' => $investmentTypes,
            'liveProjects' => $liveProjects,
            'upcomingProjects' => $upcomingProjects,
            'completedProjects' => $completedProjects,
            'categories' => $categories,
            'products' => $products,
            'properties' => $properties,
            'propertypackages' => $propertypackages,
            'shortTermProjects' => $shortTermProjects,
            'longTermProjects' => $longTermProjects,
            'limitedProjects' => $limitedProjects,
            'allProjects' => $allProjects,
        ]);
    }
    public function aboutUs()
    {
        $about = About::where('status', true)->first();

        $aboutCounters = AboutKeypoint::where('status', true)
            ->latest()
            ->take(5)
            ->get();
        $clients = Client::where('status', true)->get();
        $purposes = Purpose::where('status', true)
            ->whereNotNull('description')
            ->where('description', '!=', '')
            ->get();

        $historys = CompanyHistory::where('status', true)->get();
        $governingBodys= GoverningBody::where('status',true)->get();
        $directors = BoardOfDirector::where('status',true)->get();
        $commiteMembers = AdvisoryCommittee::where('status',true)->get();
        $stuffs = StuffMember::where('status',true)->get();

        return view('frontend.about-us', [

            'about' => $about,
            'aboutCounters' => $aboutCounters,
            'purposes' => $purposes,
            'historys' => $historys,
            'clients' => $clients,
            'directors' => $directors,
            'governingBodys' => $governingBodys,
            'commiteMembers' => $commiteMembers,
            'stuffs' => $stuffs,
        ]);
    }
    public function cretificates()
    {
        $certificates = Certificate::where('status', true)->orderBy('order', 'asc')->get();
        return view('frontend.cretificates',compact('certificates'));
    }
    public function projects()
    {
        $investmentTypes = InvestmentType::where('status', true)->where('parent_type', null)->get();
        $upcomingProjects = Project::with(['businessType','projectInvestment','projectCategory'])->where('project_start_date', '>', now())
            ->where('status', 1)->orderBy('project_start_date')->take(3)->get();

        // Define the threshold for short/long term (5 months = 150 days)
        $durationThreshold = 150;

        // 1. Get truly LIVE/Running projects (started but not ended, and active)
        $liveProjects = Project::with(['businessType','projectInvestment','projectCategory'])
            // Project started in the past or today
            ->where('project_start_date', '>', now())
            // ->where('project_end_date', '>=', now())
            ->where('status', 1)
            ->latest()
            ->get();

        // 2. Get Short Term projects (less than 150 days duration, and active)
        $shortTermProjects = Project::with(['businessType','projectInvestment','projectCategory'])
            ->where('project_duration_actual', '<', $durationThreshold)
            // ->where('status', 1)
            ->latest()
            ->get();

        // 3. Get Long Term projects (150 days or more duration, and active)
        $longTermProjects = Project::with(['businessType','projectInvestment','projectCategory'])
            ->where('project_duration_actual', '>=', $durationThreshold)
            // ->where('status', 1)
            ->latest()
            ->get();

        // 4. Get COMPLETED/Matured projects (ended, inactive)
        $completedProjects = Project::with([
                'businessType',
                'projectInvestment',
                'projectCategory'
            ])
            ->where('project_end_date', '<', now()) // Ended in the past
            ->where('status', 0) // Status is inactive/completed
            ->latest()
            ->get();

        // 5. Combine and Limit for the 'All Projects' tab
        $allProjects = $liveProjects
            ->merge($longTermProjects)
            ->merge($shortTermProjects)
            ->merge($completedProjects)
            // IMPORTANT: If you want the 6 overall newest projects, you must sort the merged collection
            ->sortByDesc(function ($p) {
                $d = data_get($p, 'project_start_date');
                return $d instanceof Carbon ? $d : ($d ? Carbon::parse($d) : Carbon::createFromTimestamp(0));
            });


        return view('frontend.projects', compact(
            // 'projects',
            'investmentTypes',
            'liveProjects',
            'shortTermProjects',
            'longTermProjects',
            'completedProjects',
            'allProjects'
        ));
    }

    public function categoryWiseProjects($id)
    {
        $category = ProjectCategory::where('id', $id)->firstOrFail();
        // $projects = Project::where('status', 1)->where('project_category_id', $category->id)->get();

        $durationThreshold = 150;

        // 1. Get truly LIVE/Running projects (started but not ended, and active)
        $liveProjects = Project::with(['businessType','projectInvestment','projectCategory'])
        ->where('project_category_id', $category->id)
            ->where('project_start_date', '>', now())
            ->where('status', 1)
            ->latest()
            ->get();

        // 2. Get Short Term projects (less than 150 days duration, and active)
        $shortTermProjects = Project::with(['businessType','projectInvestment','projectCategory'])
        ->where('project_category_id', $category->id)
            ->where('project_duration_actual', '<', $durationThreshold)
            // ->where('status', 1)
            ->latest()
            ->get();

        // 3. Get Long Term projects (150 days or more duration, and active)
        $longTermProjects = Project::with(['businessType','projectInvestment','projectCategory'])
        ->where('project_category_id', $category->id)
            ->where('project_duration_actual', '>=', $durationThreshold)
            // ->where('status', 1)
            ->latest()
            ->get();

        // 4. Get COMPLETED/Matured projects (ended, inactive)
        $completedProjects = Project::with([
                'businessType',
                'projectInvestment',
                'projectCategory'
            ])
            ->where('project_category_id', $category->id)
            ->where('project_end_date', '<', now()) // Ended in the past
            ->where('status', 0) // Status is inactive/completed
            ->latest()
            ->get();

        // 5. Combine and Limit for the 'All Projects' tab
        $allProjects = $liveProjects
            ->merge($longTermProjects)
            ->merge($shortTermProjects)
            ->merge($completedProjects)
            ->sortByDesc('created_at');

        // The collection used for the default 'All Projects' view
        $limitedProjects = $allProjects;

        return view('frontend.category-wise-projects', compact(
            'liveProjects',
            'shortTermProjects',
            'longTermProjects',
            'completedProjects',
            'allProjects',
            'limitedProjects',
            'category'
        ));
    }

    public function projectDetails($slug)
    {
        // dd($slug);
        $project = Project::where('slug', $slug)
                    ->firstOrFail();

            $investor = Auth::guard('investor')->user();

        $investmentbtn = 0;

        $amountStatus = 0;

        $startDate = \Carbon\Carbon::parse($project->project_start_date);
        $endDate = $startDate->copy()->addDays($project->investment_opportunity_days);
        if ($investor) {
            if (
                $project->min_investment_amount <= $investor?->wallet?->balance &&
                $project->can_invest == 1 && $investor?->wallet?->balance > 0 &&
                now()->lte($endDate) &&  (($project->investment_goal ?? 0) - ($project->projectInvestment?->sum('amount') ?? 0) >= ($project->min_investment_amount ?? 0))
            ) {
                $investmentbtn = 1;
            }

            if ($project->min_investment_amount > $investor?->wallet?->balance) {
                $amountStatus = 1;
            }
        } elseif (now()->lte($endDate) &&  (($project->investment_goal ?? 0) - ($project->projectInvestment?->sum('amount') ?? 0) >= ($project->min_investment_amount ?? 0))) {
            $investmentbtn = 1;
        }

        $investors = $project->projectInvestment()->distinct('investor_id')->count('investor_id');



        return view('frontend.project-details', compact(
            'project',
            'investmentbtn',
            'amountStatus',
            'investors'
        ));
    }
    public function propertiesPackage()
    {
        $properties = Property::where('status', 1)
            ->whereHas('package', function ($query) {
                $query->where('status', true);
            })
            ->get();

        $propertypackages = PropertyPackage::with('property')
            ->where('status', true)
            ->whereHas('property', function ($query) {
                $query->where('status', 1);
            })
            ->get();

        return view('frontend.properties', compact(
            'properties',
            'propertypackages'
        ));
    }
    public function propertiesDetails($slug)
    {
        $properties = Property::where('status', 1)->get();

        $propertypackage = PropertyPackage::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $otherPackages = PropertyPackage::where('property_id', $propertypackage->property_id)
            ->where('id', '!=', $propertypackage->id)
            ->where('status', true)
            ->get();

        return view('frontend.property-details', [

            'properties' => $properties,
            'propertypackage' => $propertypackage,
            'otherPackages' => $otherPackages,
        ]);
    }
    public function packagebyProperty($slug)
    {
        // Find property by slug
        $property = Property::where('slug', $slug)->firstOrFail();
        $propertypackages = PropertyPackage::where('status', true)
            ->where('property_id', $property->id)
            ->get();

        return view('frontend.properties-package', [
            'propertypackages' => $propertypackages,
            'property' => $property,
        ]);
    }

    public function ngoActivities()
    {
        $activities = Ngo::where('status', true)->get();
        return view('frontend.ngo-activities', [
            'activities' => $activities,
        ]);
    }
    public function activityDetails($slug)
    {
        $ngos = Ngo::where('status', true)->get();
        $activity = Ngo::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('frontend.ngo-activity-details', [

            'activity' => $activity,
            'ngos' => $ngos,
        ]);
    }
    public function news()
    {
        $allnews = News::with('newsCategory')
            ->where('status', true)
            ->get();

        return view('frontend.news', [

            'allnews' => $allnews,
        ]);
    }
    public function newsDetails($slug)
    {
        $categories = NewsCategory::where('status', true)
            ->get();
        $allnewses = News::with('newsCategory')
            ->where('status', true)

            ->get();
        $news = News::with('newsCategory')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.news-details', [

            'allnewses' => $allnewses,
            'news' => $news,
            'categories' => $categories,
        ]);
    }
    public function blogs()
    {

        $blogs = Blog::with('blogCategory')
            ->where('status', true)
            ->latest()
            ->get();
        return view('frontend.blog', [
            'blogs' => $blogs,
        ]);
    }
    public function blogDetails($slug)
    {
        $categories = BlogCategory::where('status', true)
            ->get();
        $allblogs = Blog::with('blogCategory')
            ->where('status', true)
            ->get();

        $blog = Blog::with('blogCategory')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.blog-details', [
            'allblogs' => $allblogs,
            'blog' => $blog,
            'categories' => $categories,
        ]);
    }
    public function contactUs()
    {
        $contacts = Contact::where('status', true)->get();

        return view('frontend.contact-us', [

            'contacts' => $contacts,

        ]);
    }
    public function contactmessage(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'mail' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'support_topic' => 'nullable|string',
            'message' => 'nullable|string',
        ]);

        ContactMessage::create($request->all());

        return back()->with('success', 'Your message has been sent successfully!');
    }

    public function product()
    {
        $products = Product::with(['images', 'subCategory'])
            ->where('status', true)
            ->whereHas('subCategory', function ($query) {
                $query->where('status', 1);
            })
            ->get();
        return view('frontend.product', [

            'products' => $products,
        ]);
    }

    public function productsByCategory($slug)
    {
        // Find category by slug
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::with(['images', 'subCategory'])
            ->where('status', true)
            ->where('sub_category_id', $category->id)
            ->get();

        return view('frontend.product', [
            'products' => $products,
            'category' => $category,
        ]);
    }

    public function productDetails($slug)
    {

        $product = Product::with(['images', 'subCategory'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.product-details', [

            'product' => $product,
        ]);
    }

    public function teamMember()
    {
        $governingBodys= GoverningBody::where('status',true)->get();
        $directors = BoardOfDirector::where('status',true)->get();
        $commiteMembers = AdvisoryCommittee::where('status',true)->get();
        $stuffs = StuffMember::where('status',true)->get();

        return view('frontend.members', [

            'directors' => $directors,
            'governingBodys' => $governingBodys,
            'commiteMembers' => $commiteMembers,
            'stuffs' => $stuffs,
        ]);
    }

    public function gallaryAlbum()
    {
        $albums = Album::where('status', true)->get();
        return view('frontend.gallary-album', [
            'albums' => $albums,
        ]);
    }

    public function gallary($slug)
    {
        $album = Album::where('slug', $slug)->firstOrFail();
        $gallaries = Gallery::where('status', true)->where('album_id',$album->id)->get();
        return view('frontend.gallary', [
            'gallaries' => $gallaries,
            'album' => $album,
        ]);
    }

    public function plasticAlbum()
    {
        $albums = PlasticAlbum::where('status', true)->get();
        return view('frontend.plastic-album', [
            'albums' => $albums,
        ]);
    }

    public function plasticGallary($slug)
    {
        $album = PlasticAlbum::where('slug', $slug)->firstOrFail();
        $gallaries = PlasticGallery::where('status', true)->where('plastic_album_id',$album->id)->get();
        return view('frontend.plastic-gallary', [
            'gallaries' => $gallaries,
            'album' => $album,
        ]);
    }

    public function termsAndConditions()
    {
        $term = TermAndCondition::first();
        return view('frontend.terms-and-conditions',compact(
            'term'
        ));
    }

    public function privacyAndPolicy()
    {
        $privacy = PrivacyPolicy::first();
        return view('frontend.privacy-and-policy',compact(
            'privacy'
        ));
    }

    public function checkout($slug)
    {
        $product = Product::with('images')->where('slug', $slug)->firstOrFail();
        // return $product;
        return view('frontend.checkout',compact(
            'product'
        ));
    }

}
