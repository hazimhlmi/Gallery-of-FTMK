<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Achievement;
use App\Models\CarouselSlide;

use App\Models\Category; // Import Category Model
use App\Models\SiteSetting;

class UserHomeController extends Controller
{
    public function products()
    {
        $products = Product::latest()->get();
        // Fetch Categories for Filters (Synced)
        $productCategories = Category::whereIn('type', ['Product', 'product'])->pluck('name');
        $courseCategories = Category::whereIn('type', ['Course', 'course'])->pluck('name');

        // Transform products to add full URL and ensure technologies is array
        $products = $products->map(function ($product) {
            $productArray = $product->toArray();

            // Handle URL with source=user
            $productArray['url'] = route('store_product.detail', ['id' => $product->id, 'source' => 'user']);

            // Handle Technologies (ensure it is array)
            if (isset($productArray['technologies']) && is_string($productArray['technologies'])) {
                $productArray['technologies'] = json_decode($productArray['technologies'], true) ?? [];
            }

            return $productArray;
        });

        return view('user_view.product', compact('products', 'productCategories', 'courseCategories'));
    }

    public function index()
    {

        // Fetch data
        $products = Product::latest()->take(6)->get(); // Example limit for products
        $achievements = Achievement::latest('date')->take(3)->get(); // Limit to 3 recent achievements
        $slides = CarouselSlide::where('status', 'active')->orderBy('id', 'desc')->get();

        // Transform products to add full URL (convert to array to ensure JSON inclusion)
        $products = $products->map(function ($product) {
            try {
                $productArray = $product->toArray();
                $productArray['url'] = route('store_product.detail', ['id' => $product->id, 'source' => 'user_home']);
                return $productArray;
            } catch (\Exception $e) {
                // Fallback if anything goes wrong
                $arr = $product->toArray();
                $arr['url'] = '#';
                return $arr;
            }
        })->values();

        // Transform achievements
        $achievements = $achievements->map(function ($achievement) {
            try {
                $achievementArray = $achievement->toArray();
                // Prioritize slug-based routing
                if ($achievement->slug) {
                    $achievementArray['url'] = route('achievement_product.detail', [
                        'slug' => $achievement->slug,
                        'source' => 'user_home'
                    ]);
                }
                // Fallback to legacy page_url
                elseif ($achievement->page_url) {
                    if (str_starts_with($achievement->page_url, '/')) {
                        $separator = (strpos($achievement->page_url, '?') === false) ? '?' : '&';
                        $achievementArray['url'] = $achievement->page_url . $separator . 'source=user_home';
                    } elseif (\Illuminate\Support\Facades\Route::has($achievement->page_url)) {
                        $achievementArray['url'] = route($achievement->page_url, ['source' => 'user_home']);
                    } else {
                        $achievementArray['url'] = '#';
                    }
                } else {
                    $achievementArray['url'] = '#';
                }

                return $achievementArray;
            } catch (\Exception $e) {
                $arr = $achievement->toArray();
                $arr['url'] = '#';
                return $arr;
            }
        })->values();

        // Fetch Statistics
        $totalVisitors = \App\Models\User::whereDate('created_at', \Illuminate\Support\Carbon::today())->count();
        $totalAchievements = Achievement::count();
        $totalProducts = Product::count();

        return view('user_view.hometest', compact('products', 'achievements', 'slides', 'totalVisitors', 'totalAchievements', 'totalProducts'));
    }

    public function achievement()
    {
        $achievements = Achievement::with('product')->latest('date')->get();
        // Transform achievements
        $achievements = $achievements->map(function ($achievement) {
            // Handle URL logic
            if ($achievement->slug) {
                $achievement->url = route('achievement_product.detail', ['slug' => $achievement->slug, 'source' => 'user']);
            } elseif ($achievement->page_url) {
                if (str_starts_with($achievement->page_url, '/')) {
                    $separator = (strpos($achievement->page_url, '?') === false) ? '?' : '&';
                    $achievement->url = $achievement->page_url . $separator . 'source=user';
                } elseif (\Illuminate\Support\Facades\Route::has($achievement->page_url)) {
                    $achievement->url = route($achievement->page_url, ['source' => 'user']);
                } else {
                    $achievement->url = '#';
                }
            } else {
                $achievement->url = '#';
            }
            return $achievement;
        });

        return view('user_view.achievement', compact('achievements'));
    }

    public function contact()
    {
        $settings = SiteSetting::whereIn('key', [
            'admin_name',
            'admin_phone',
            'admin_email',
            'dev_name',
            'dev_phone',
            'dev_email'
        ])->pluck('value', 'key');

        return view('user_view.contact', compact('settings'));
    }

    public function showAchievement($slug)
    {
        $achievement = Achievement::where('slug', $slug)->firstOrFail();
        return view('achievement_product.detail', compact('achievement'));
    }


    public function showProduct($id)
    {
        // Note: Using ID for now as Product model might not have slug yet,
        // or we need to check if 'link' is used as slug.
        // User view usually links via route('store_product.product-X').
        // We will adapt this to accept ID or Slug.
        // For this step, let's assume we use ID or we will need to add slugs to products too.
        // Given the quick move, let's try finding by ID first.

        $product = Product::findOrFail($id);
        return view('store_product.detail', compact('product'));
    }

    public function report()
    {
        // 1. Total Counts
        $totalProducts = Product::count();
        $totalAchievements = Achievement::count();

        // Fetch all categories for consistency
        $allCategories = Category::all();
        $catList = $allCategories->whereIn('type', ['Product', 'product'])->pluck('name');
        $deptList = $allCategories->whereIn('type', ['Department', 'department'])->pluck('name');
        $courseList = $allCategories->whereIn('type', ['Course', 'course'])->pluck('name');

        // 2. Product Distribution by Category
        $prodByCategoryRaw = Product::select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        $prodByCategory = $catList->map(function ($cat) use ($prodByCategoryRaw) {
            return (object) [
                'category' => $cat,
                'total' => $prodByCategoryRaw->get($cat, 0)
            ];
        });

        // 3. Product Distribution by Department
        $prodByDeptRaw = Product::select('department', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->groupBy('department')
            ->pluck('total', 'department');

        $prodByDept = $deptList->map(function ($dept) use ($prodByDeptRaw) {
            return (object) [
                'department' => $dept,
                'total' => $prodByDeptRaw->get($dept, 0)
            ];
        });

        // 4. Product Distribution by Course (Excluding Research)
        $prodByCourseRaw = Product::select('course', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->whereNotIn('category', ['Research', 'Research Project', 'award', 'Award'])
            ->groupBy('course')
            ->pluck('total', 'course');

        $prodByCourse = $courseList->map(function ($course) use ($prodByCourseRaw) {
            return (object) [
                'course' => $course,
                'total' => $prodByCourseRaw->get($course, 0)
            ];
        });

        // 5. Grant vs No Grant
        $withGrant = Product::whereNotNull('grant_type')
            ->where('grant_type', '!=', 'No Grant')
            ->where('grant_type', '!=', '')
            ->count();

        $noGrant = Product::where(function ($q) {
            $q->whereNull('grant_type')
                ->orWhere('grant_type', 'No Grant')
                ->orWhere('grant_type', '');
        })->count();

        return view('user_view.report', compact(
            'totalProducts',
            'totalAchievements',
            'prodByCategory',
            'prodByDept',
            'prodByCourse',
            'withGrant',
            'noGrant'
        ));
    }

}
