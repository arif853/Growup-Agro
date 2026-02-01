<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Models\Website\About;
use App\Models\PropertyPackage;
use App\Models\Website\Purpose;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Ecommerce\ProductOrder;
use App\Models\Website\CompanyHistory;
use App\Models\Admin\Investment\Investor;
use App\Models\Ecommerce\Product\Product;
use App\Models\Investment\GrowUp\Project;
use App\Models\Ecommerce\Product\Category;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Models\Website\Blog;
use App\Models\Website\News;

class CardPopUpController extends Controller
{
    public function todaysIncome(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        $todaysRoi = ProjectInvestorRoiShowing::select('project_id', DB::raw('SUM(roi_amount) as total_roi'))
            ->where('investor_id', $investor->id)
            ->whereDate('counting_date', now())
            ->groupBy('project_id')
            ->with('project') // eager load the project relation
            ->get();

        $totalRoi = $todaysRoi->sum('total_roi');

        return response()->json([
            'status' => 'success',
            'message' => 'Todays income fetched successfully',
            'data' => [
                'total_roi' => $totalRoi,
                'roi_details' => $todaysRoi
            ]
        ]);
    }


    public function TotalIncome(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found',
                'data' => null
            ], 404);
        }

        $todaysRoi = ProjectInvestorRoiShowing::select('project_id', DB::raw('SUM(roi_amount) as total_roi'))
            ->where('investor_id', $investor->id)
            ->groupBy('project_id')
            ->with('project') // load the full project relation
            ->get();

        $totalRoi = $todaysRoi->sum('total_roi');

        // Extract only the project name and total_roi
        $roiDetails = $todaysRoi->map(function ($item) {
            return [
                'project_name' => $item->project->project_name ?? 'N/A',
                'total_roi' => $item->total_roi
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Total income fetched successfully',
            'data' => [
                'total_roi' => $totalRoi,
                'roi_details' => $roiDetails
            ]
        ]);
    }



    public function myprojects(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found',
                'data' => null
            ], 404);
        }

        // Fetch total investment per project with only project name
        $projects = ProjectInvestment::select('project_id', DB::raw('SUM(amount) as total_investment'))
            ->where('investor_id', $investor->id)
            ->groupBy('project_id')
            ->with(['project:id,project_name'])
            ->get()
            ->map(function ($item) {
                return [
                    'project_name' => $item->project->project_name ?? 'N/A',
                    'total_investment' => (float) $item->total_investment,
                ];
            });

        // Calculate overall investment total
        $overallTotal = $projects->sum('total_investment');

        return response()->json([
            'status' => 'success',
            'message' => 'Projects fetched successfully',
            'data' => [
                'projects' => $projects,
                'overall_total_investment' => $overallTotal
            ]
        ]);
    }

    public function properties(Request $request)
    {
        $properties = Property::where('status', 1)
            ->whereHas('package', function ($query) {
                $query->where('status', true);
            })
            ->select('id', 'property_name') // limit fields
            ->get();

        $propertyPackages = PropertyPackage::with(['property:id,property_name']) // eager load only name
            ->where('status', true)
            ->whereHas('property', function ($query) {
                $query->where('status', 1);
            })
            ->inRandomOrder()
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'package_name' => $package->package_name,
                    'slug' => $package->slug,
                    'image_url' => asset('storage/' . $package->image),
                    'property_id' => $package->property_id,
                    'property_name' => $package->property->property_name,
                ];
            });

        return response()->json([
            'status' => 'success',
            'properties' => $properties,
            'property_packages' => $propertyPackages,
        ]);
    }


    public function propertyDetails($slug)
    {
        $properties = Property::where('status', 1)
            ->select('id', 'property_name')
            ->get();

        $propertyPackage = PropertyPackage::with('property:id,property_name')
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $otherPackages = PropertyPackage::where('property_id', $propertyPackage->property_id)
            ->where('id', '!=', $propertyPackage->id)
            ->where('status', true)
            ->get()
            ->map(function ($pkg) {
                return [
                    'id' => $pkg->id,
                    'package_name' => $pkg->package_name,
                    'slug' => $pkg->slug,
                    'image_url' => asset('storage/' . $pkg->image),
                ];
            });

        return response()->json([
            'status' => 'success',
            'properties' => $properties,
            'selected_package' => [
                'id' => $propertyPackage->id,
                'package_name' => $propertyPackage->package_name,
                'slug' => $propertyPackage->slug,
                'image_url' => asset('storage/' . $propertyPackage->image),
                'property_name' => $propertyPackage->property->property_name,
                'description' => $propertyPackage->description,
            ],
            'other_packages' => $otherPackages,
        ]);
    }


    public function products(Request $request)
    {
        $categories = Category::where('status', 1)
            ->whereNotNull('category_id')
            ->whereHas('subCategoryProducts', function ($query) {
                $query->where('status', true);
            })
            ->select('id', 'category_name')
            ->get();

        $products = Product::with(['images', 'productCategory:id,category_name', 'subCategory:id,category_name'])
            ->where('status', true)
            ->whereHas('subCategory', function ($query) {
                $query->where('status', 1);
            })
            ->inRandomOrder()
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'product_name' => $product->product_name,
                    'slug' => $product->slug,
                    'category_name' => $product->productCategory->category_name ?? null,
                    'sub_category_id' => $product->sub_category_id,
                    'image_url' => $product->images->first()?->image
                        ? asset('storage/' . $product->images->first()->image)
                        : asset('frontend/assets/images/default.jpg'),
                    'selling_price' => $product->selling_price ? number_format($product->selling_price, 2) : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Products fetched successfully',
            'data' => [
                'categories' => $categories,
                'products' => $products
            ]
        ]);
    }
    public function productDetails($slug)
    {
        $product = Product::with(['images', 'subCategory', 'productCategory:id,category_name'])
            ->where('slug', $slug)
            ->firstOrFail();

        $categories = Category::where('status', 1)
            ->whereNotNull('category_id')
            ->whereHas('subCategoryProducts', function ($query) {
                $query->where('status', true);
            })
            ->select('id', 'category_name')
            ->get();

        // Convert comma-separated tags into array
        $tags = !empty($product->tags)
            ? array_map('trim', explode(',', $product->tags))
            : [];

        return response()->json([
            'status' => 'success',
            'message' => 'Product details fetched successfully',
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'product_name' => $product->product_name,
                    'slug' => $product->slug,
                    'sub_category_id' => $product->sub_category_id,
                    'sub_category_name' => $product->subCategory->category_name ?? null,
                    'category_name' => $product->productCategory->category_name ?? null,
                    'image_urls' => $product->images->count()
                        ? $product->images->map(fn($img) => asset('storage/' . $img->image))->all()
                        : [asset('frontend/assets/images/default.jpg')],
                    'selling_price' => $product->selling_price
                        ? number_format($product->selling_price, 2)
                        : null,
                    'video_embed_html' => $product->video_url,
                    'meta_description' => $product->meta_description,
                    'in_stock' => $product->stock_quantity,
                    'stock_unit' => $product->unit,
                    'tags' => $tags,
                ]
            ]
        ]);
    }
    public function myOrders(Request $request)
    {
        $investor = Investor::where('investor_code', $request->investor_code)->first();

        if (!$investor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Investor not found',
                'data' => null
            ], 404);
        }

        $orders = ProductOrder::with('product') // eager load product
            ->where('investor_id', $investor->id)
            ->orderByDesc('id')
            ->get();

        $orderData = $orders->map(function ($order, $index) {
            return [
                'serial' => $index + 1,
                'invoice_no' => $order->invoice_no ?? '',
                'order_date' => $order->order_completed_at
                    ? Carbon::parse($order->order_completed_at)->format('d F Y, h.iA')
                    : '',
                'product_name' => $order->product->product_name ?? '',
                'quantity' => 1, // adjust if quantity field exists
                'total_payable' => $order->total_payable ?? 0,
                'paid_amount' => 0.00, // update this if you have the real value
                'status' => 'Confirmed', // or use $order->status

            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Orders fetched successfully',
            'data' => $orderData
        ]);
    }

    public function upcomingProjects()
    {
        $projects = Project::with(['businessType', 'projectInvestment', 'projectCategory'])
            ->where('project_start_date', '>', now())
            ->where('status', 1)
            ->orderBy('project_start_date')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Upcoming projects retrieved successfully',
            'projects' => $this->transformProjects($projects),
        ]);
    }
    public function completedProjects()
    {
        $projects = Project::with(['businessType', 'projectInvestment', 'projectCategory'])
            ->whereNotNull('project_duration_actual')
            ->whereRaw('DATE_ADD(project_start_date, INTERVAL project_duration_actual DAY) < ?', [now()])
            ->orderByDesc('project_start_date')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Completed projects retrieved successfully',
            'projects' => $this->transformProjects($projects),
        ]);
    }
    private function transformProjects($projects)
    {
        $baseUrl = url('/');

        return $projects->map(function ($project) use ($baseUrl) {
            // Fix image path
            if ($project->image) {
                $relativePath = str_replace('/public', '/storage/public', $project->image);
                $project->image_url = $baseUrl . '/storage/' . $relativePath;
            } else {
                $project->image_url = null;
            }

            // Calculate remaining opportunity days
            if ($project->project_start_date && $project->investment_opportunity_days) {
                $endDate = Carbon::parse($project->project_start_date)
                    ->addDays($project->investment_opportunity_days);
                $remaining = Carbon::now()->diffInDays($endDate, false);
                $project->remaining_opportunity_days = $remaining > 0 ? $remaining : 0;
            } else {
                $project->remaining_opportunity_days = 0;
            }

            // Raised & remaining goal
            $project->raised = (float) $project->projectInvestment->sum('amount');
            $investmentGoal = (float) $project->investment_goal;
            $project->remaining_goal = max(0, $investmentGoal - $project->raised);

            return $project;
        });
    }
    public function sliders()
    {
        $sliders = DB::table('sliders')
            ->where('status', 1)
            ->select('id', 'title', 'sub_title', 'image', 'button_url')
            ->get()
            ->map(function ($slider) {
                return [
                    'id' => $slider->id,
                    'title' => $slider->title,
                    'subtitle' => $slider->sub_title,
                    'button_url' => $slider->button_url,
                    'image_url' => $slider->image ? asset('storage/' . str_replace('/public', '/storage/public', $slider->image)) : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Sliders fetched successfully',
            'data' => $sliders
        ]);
    }

    public function aboutUs()
    {
        $about = About::where('status', 1)
            ->select('id', 'title', 'sub_title', 'quotes', 'description', 'image')
            ->first();

        $purposes = Purpose::where('status', true)
            ->whereNotNull('description')
            ->where('description', '!=', '')
            ->get();

        $historys = CompanyHistory::where('status', true)->get();

        if (!$about) {
            return response()->json([
                'status' => 'error',
                'message' => 'No About Us data found',
                'data' => null,
            ], 404);
        }

        $aboutData = [
            'id'          => $about->id,
            'title'       => $about->title,
            'sub_title'   => $about->sub_title,
            'quotes'      => $about->quotes,
            'description' => $about->description,
            'image_url'   => $about->image
                ? asset(str_replace('public', 'storage', $about->image))
                : null,
            'purposes'    => $purposes->map(function ($purpose) {
                return [
                    'id'          => $purpose->id,
                    'title'       => $purpose->title,
                    'description' => $purpose->description,
                ];
            }),
            'historys'    => $historys->map(function ($history) {
                return [
                    'id'          => $history->id,
                    'title'       => $history->title,
                    'description' => $history->description,
                ];
            }),
        ];

        return response()->json([
            'status'  => 'success',
            'message' => 'About Us fetched successfully',
            'data'    => $aboutData,
        ]);
    }

    public function blogs()
    {
        $blogs = Blog::where('status', 1)
            ->select('id', 'blog_category_id', 'title', 'slug', 'image', 'description', 'date', 'tags','blog_url','author')
            ->with('blogCategory:id,name')
            ->orderByDesc('id')
            ->get()
            ->map(function ($blog) {
                return [
                    'id' => $blog->id,
                    'category' => $blog->blogCategory ? $blog->blogCategory->name : null,
                    'title' => $blog->title,
                    'slug' => $blog->slug,
                    'description' => $blog->description,
                    'tags' => $blog->tags,
                    'blog_url' => $blog->blog_url,
                    'author' => $blog->author,
                    'date' => Carbon::parse($blog->date)->format('d F Y'),
                    'image_url' => $blog->image ? asset('storage/' . str_replace('/public', '/storage/public', $blog->image)) : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Blogs fetched successfully',
            'data' => $blogs
        ]);
    }

    public function blogDetails($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 1)
            ->select('id', 'blog_category_id', 'title', 'slug', 'image', 'description', 'date', 'tags','blog_url','author')
            ->with('blogCategory:id,name')
            ->first();

        if (!$blog) {
            return response()->json([
                'status' => 'error',
                'message' => 'Blog not found',
                'data' => null,
            ], 404);
        }

        $blogData = [
            'id' => $blog->id,
            'category' => $blog->blogCategory ? $blog->blogCategory->name : null,
            'title' => $blog->title,
            'slug' => $blog->slug,
            'description' => $blog->description,
            'tags' => $blog->tags,
            'blog_url' => $blog->blog_url,
            'author' => $blog->author,
            'date' => Carbon::parse($blog->date)->format('d F Y'),
            'image_url' => $blog->image ? asset('storage/' . str_replace('/public', '/storage/public', $blog->image)) : null,
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Blog details fetched successfully',
            'data' => $blogData
        ]);
    }

    public function news()
    {
        // Assuming News model exists similar to Blog
        $newsItems = News::where('status', 1)
            ->select('id', 'news_category_id', 'title', 'slug', 'image', 'description', 'date', 'tags','news_url','author')
            ->with('newsCategory:id,name')
            ->orderByDesc('id')
            ->get()
            ->map(function ($news) {
                return [
                    'id' => $news->id,
                    'category' => $news->newsCategory ? $news->newsCategory->name : null,
                    'title' => $news->title,
                    'slug' => $news->slug,
                    'description' => $news->description,
                    'tags' => $news->tags,
                    'news_url' => $news->news_url,
                    'author' => $news->author,
                    'date' => Carbon::parse($news->date)->format('d F Y'),
                    'image_url' => $news->image ? asset('storage/' . str_replace('/public', '/storage/public', $news->image)) : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'News fetched successfully',
            'data' => $newsItems
        ]);
    }

}
