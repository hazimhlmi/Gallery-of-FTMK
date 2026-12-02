<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\CarouselSlide;
use App\Models\Product;
use App\Models\Achievement;
use App\Models\SiteSetting;


use App\Models\Category; // Import Category Model
use Illuminate\Validation\Rule;

class StaffHomeController extends Controller
{
    public function index()
    {
        $staffId = \Illuminate\Support\Facades\Auth::guard('staff')->id();
        $slides = CarouselSlide::orderBy('id', 'desc')->get();
        $products = Product::where('staff_id', $staffId)->latest()->take(9)->get(); // Sort by latest, limit to 9
        $achievements = Achievement::where('staff_id', $staffId)->latest('date')->take(3)->get(); // Sort by latest date, limit to 3

        // Fetch Categories for Dropdowns (to sync with Admin)
        $productCategories = Category::whereIn('type', ['Product', 'product'])->pluck('name');
        $courseCategories = Category::whereIn('type', ['Course', 'course'])->pluck('name');
        $departmentCategories = Category::whereIn('type', ['Department', 'department'])->pluck('name');

        // Transform slides to append source=staff_home to internal links
        $slides = $slides->map(function ($slide) {
            if ($slide->link && $slide->link !== '#') {
                $separator = (parse_url($slide->link, PHP_URL_QUERY) == NULL) ? '?' : '&';
                $slide->link .= $separator . 'source=staff_home';
            }
            return $slide;
        });

        // Transform products to add full URL
        $products = $products->map(function ($product) {
            $product->url = route('store_product.detail', ['id' => $product->id, 'source' => 'staff_home']);
            return $product;
        });

        // Transform achievements - Updated logic to handle full paths
        $achievements = $achievements->map(function ($achievement) {
            try {
                $achievementArray = $achievement->toArray();

                // Prioritize slug-based routing
                if ($achievement->slug) {
                    $achievementArray['url'] = route('achievement_product.detail', [
                        'slug' => $achievement->slug,
                        'source' => 'staff_home'
                    ]);
                }
                // Fallback to legacy page_url logic if slug is missing
                elseif ($achievement->page_url) {
                    if (str_starts_with($achievement->page_url, '/')) {
                        $achievementArray['url'] = $achievement->page_url;
                    } elseif (\Illuminate\Support\Facades\Route::has($achievement->page_url)) {
                        $achievementArray['url'] = route($achievement->page_url);
                    } else {
                        $achievementArray['url'] = '#';
                    }
                } else {
                    $achievementArray['url'] = '#';
                }
                return $achievementArray;
            } catch (\Exception $e) {
                // Log error if needed
                $arr = $achievement->toArray();
                $arr['url'] = '#';
                return $arr;
            }
        });

        // Fetch Statistics for Staff Dashboard (Only My Stats)
        $totalVisitors = \App\Models\User::whereDate('created_at', \Illuminate\Support\Carbon::today())->count();
        $totalAchievements = Achievement::where('staff_id', $staffId)->count();
        $totalProducts = Product::where('staff_id', $staffId)->count();

        // Check for Products without Achievements (Pending Reminder)
        $pendingAchievementsCount = $this->getPendingAchievementsCount();

        return view('staff_view.homestaff', compact(
            'products',
            'achievements',
            'slides',
            'totalVisitors',
            'totalAchievements',
            'totalProducts',
            'productCategories',
            'totalProducts',
            'pendingAchievementsCount',
            'productCategories',
            'courseCategories',
            'departmentCategories'
        ));
    }

    public function products()
    {
        $staffId = \Illuminate\Support\Facades\Auth::guard('staff')->id();
        $products = Product::where('staff_id', $staffId)->latest()->get();
        // Fetch valid achievements for the dropdown (only ID and Title needed) - Only My Achievements
        $achievements = Achievement::where('staff_id', $staffId)->select('id', 'title')->latest('date')->get();

        // Transform for display if needed (similar to index)
        $products = $products->map(function ($product) {
            $product->url = route('store_product.detail', ['id' => $product->id, 'source' => 'staff_products']);
            return $product;
        });

        // Fetch Categories for Dropdowns (Synced)
        $productCategories = Category::whereIn('type', ['Product', 'product'])->pluck('name');
        $courseCategories = Category::whereIn('type', ['Course', 'course'])->pluck('name');
        $departmentCategories = Category::whereIn('type', ['Department', 'department'])->pluck('name');

        $pendingAchievementsCount = $this->getPendingAchievementsCount();

        // Generate Dynamic Semester/Session Options
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        // Rotate years forward if we are in August or later (typical start of Session I)
        $baseYear = ($currentMonth >= 8) ? $currentYear : $currentYear - 1;

        $year1 = $baseYear;
        $year2 = $baseYear + 1;
        $year3 = $baseYear + 2;

        $semesterOptions = [
            "Semester I Session $year1/$year2",
            "Semester II Session $year1/$year2",
        ];

        return view('staff_view.product', compact('products', 'achievements', 'productCategories', 'courseCategories', 'departmentCategories', 'pendingAchievementsCount', 'semesterOptions'));
    }
    public function achievements()
    {
        $staffId = \Illuminate\Support\Facades\Auth::guard('staff')->id();
        $achievements = Achievement::where('staff_id', $staffId)->with('product')->latest('date')->get();


        // Transform
        $achievements = $achievements->map(function ($achievement) {
            if ($achievement->page_url) {
                if (str_starts_with($achievement->page_url, '/')) {
                    $achievement->url = $achievement->page_url;
                } elseif (\Illuminate\Support\Facades\Route::has($achievement->page_url)) {
                    $achievement->url = route($achievement->page_url);
                } else {
                    $achievement->url = '#';
                }
            } else {
                $achievement->url = '#';
            }
            return $achievement;
        });



        // Pass 'projects' variable instead of 'products' (or map it to products for view compatibility if I don't change view yet)
        // I should change the view variable name to avoid confusion, but simplest first step is to pass $projects
        // Fetch Categories for dropdowns
        // Fetch Categories
        $allCategories = \App\Models\Category::all();
        $courses = $allCategories->where('type', '!=', 'Product');
        $productCategories = $allCategories->where('type', 'Product');

        // Fetch products owned by current staff for the dropdown
        $ownedProducts = Product::where('staff_id', \Illuminate\Support\Facades\Auth::guard('staff')->id())->get();

        // Fetch Departments specifically
        $departments = $allCategories->whereIn('type', ['Department', 'department']);

        $pendingAchievementsCount = $this->getPendingAchievementsCount();
        return view('staff_view.achievement', compact('achievements', 'courses', 'productCategories', 'ownedProducts', 'departments', 'pendingAchievementsCount'));
    }

    public function report()
    {
        // === GLOBAL STATS (Same as Public) ===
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

        // 4b. Achievement Distribution by Course
        $achByCourseRaw = Achievement::select('course', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->groupBy('course')
            ->pluck('total', 'course');

        $achByCourse = $courseList->map(function ($course) use ($achByCourseRaw) {
            return (object) [
                'course' => $course,
                'total' => $achByCourseRaw->get($course, 0)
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

        $pendingAchievementsCount = $this->getPendingAchievementsCount();

        // === PERSONAL STATS (Auth Staff) ===
        $staffId = \Illuminate\Support\Facades\Auth::guard('staff')->id();

        // 1. My Total Products
        $myTotalProducts = Product::where('staff_id', $staffId)->count();

        // 1b. My Total Achievements
        $myTotalAchievements = Achievement::where('staff_id', $staffId)->count();

        // 2. My Product Distribution by Category
        $myProdByCategoryRaw = Product::where('staff_id', $staffId)
            ->select('category', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        $myProdByCategory = $catList->map(function ($cat) use ($myProdByCategoryRaw) {
            return (object) [
                'category' => $cat,
                'total' => $myProdByCategoryRaw->get($cat, 0)
            ];
        });

        // 3. My Product Distribution by Status (e.g. Active vs Discontinued) - Optional but good for "My Analytics"
        $myProdByStatus = Product::where('staff_id', $staffId)
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        return view('staff_view.report', compact(
            'totalProducts',
            'totalAchievements',
            'prodByCategory',
            'prodByDept',
            'prodByCourse',
            'achByCourse',
            'withGrant',
            'noGrant',
            'myTotalProducts',
            'myTotalAchievements',
            'myProdByCategory',
            'myProdByStatus',
            'pendingAchievementsCount'
        ));
    }

    public function contact()
    {
        $pendingAchievementsCount = $this->getPendingAchievementsCount();

        // Fetch settings or use defaults if not set (though frontend handles empty usually)
        $settings = SiteSetting::whereIn('key', [
            'admin_name',
            'admin_phone',
            'admin_email',
            'dev_name',
            'dev_phone',
            'dev_email'
        ])->pluck('value', 'key');

        return view('staff_view.contact', compact('pendingAchievementsCount', 'settings'));
    }



    public function showProduct($id)
    {
        $product = Product::findOrFail($id);
        // Needed for dropdown in edit modal
        $achievements = Achievement::select('id', 'title')->get();
        return view('store_product.detail', compact('product', 'achievements'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'course' => 'nullable|string',
            'date' => 'required|string',
            'description' => 'required|string',
            'full_description' => 'required|string',
            'image' => 'required|image|max:10240', // Max 10MB
            'researcher' => 'required|string',
            'matrix_number' => 'nullable|string',
            'semester' => 'nullable|string',
            // 'researcher_initials' => 'required|string|max:3', // Removed
            'technologies' => 'nullable|json',
            'status' => 'required|string',
            'demo_link' => 'nullable|file|mimetypes:video/avi,video/mpeg,video/quicktime,video/mp4|max:51200', // Max 50MB
            'link' => 'nullable|url',
            'github_link' => 'nullable|url',
            'related_research_id' => 'nullable|exists:achievements,id',
            'related_research_external' => 'nullable|string|max:255',
            'grant_type' => 'nullable|string',
            'grant_number' => 'nullable|string',
            'leader_name' => 'nullable|string|max:255',
            'contributors' => 'nullable|string',
            'supervisor' => 'nullable|string',
            'department' => 'nullable|string',
            'reference' => 'nullable|string',
        ]);

        $validated['technologies'] = $request->filled('technologies') ? json_decode($validated['technologies'], true) : [];

        // Auto-format Contributors
        if (!empty($validated['contributors'])) {
            $names = array_map('trim', explode(',', $validated['contributors']));
            $count = count($names);
            $validated['contributors'] = "$count Team Members: " . implode(', ', $names);
        }

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_product_' . $file->getClientOriginalName(); // Append timestamp to avoid collision
            $file->move(public_path('images/uploads'), $filename);
            $validated['image'] = 'images/uploads/' . $filename;
        }

        // Handle Video Upload (demo_link)
        if ($request->hasFile('demo_link')) {
            $file = $request->file('demo_link');
            $filename = time() . '_demo_' . $file->getClientOriginalName();
            $file->move(public_path('videos/uploads'), $filename);
            $validated['demo_link'] = 'videos/uploads/' . $filename;
        }

        // Auto-generate initials
        $words = explode(' ', $validated['researcher']);
        $initials = '';
        foreach ($words as $w) {
            $initials .= strtoupper(substr($w, 0, 1));
        }
        $validated['researcher_initials'] = substr($initials, 0, 3); // Limit to 3 chars

        // Assign current staff ID
        $validated['staff_id'] = \Illuminate\Support\Facades\Auth::guard('staff')->id();

        Product::create($validated);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function storeAchievement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'nullable|string',
            'product_id' => [
                'required',
                Rule::exists('products', 'id')->where('staff_id', \Illuminate\Support\Facades\Auth::guard('staff')->id())
            ],
            'date' => 'required|string',
            'description' => 'required|string',
            'full_description' => 'required|string',
            'image' => 'required|image|max:10240', // Max 10MB
            'course' => 'nullable|string', // Made nullable as it might be derived or optional
            'supervisor' => 'nullable|string',
        ]);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_achievement_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $validated['image'] = 'images/uploads/' . $filename;
        }

        $validated['slug'] = Str::slug($validated['title']);

        // Assign Staff ID
        $validated['staff_id'] = \Illuminate\Support\Facades\Auth::guard('staff')->id();

        Achievement::create($validated);

        return redirect()->back()->with('success', 'Achievement added successfully!');
    }


    // Update Methods
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Enforce Ownership
        if ($product->staff_id && $product->staff_id !== \Illuminate\Support\Facades\Auth::guard('staff')->id()) {
            return redirect()->back()->with('error', 'Unauthorized action. You can only edit your own products.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'course' => 'nullable|string',
            'date' => 'required|string',
            'description' => 'required|string',
            'full_description' => 'required|string',
            'researcher' => 'required|string',
            'matrix_number' => 'nullable|string',
            'semester' => 'nullable|string',
            // 'researcher_initials' => 'required|string|max:3', // Removed
            'technologies' => 'nullable|json',
            'status' => 'required|string',
            'demo_link' => 'nullable|file|mimetypes:video/avi,video/mpeg,video/quicktime,video/mp4|max:51200', // Max 50MB
            'link' => 'nullable|url',
            'github_link' => 'nullable|url',
            'image' => 'nullable|image|max:10240', // Nullable for update
            'related_research_id' => 'nullable|exists:achievements,id',
            'related_research_external' => 'nullable|string|max:255',
            'grant_type' => 'nullable|string',
            'grant_number' => 'nullable|string',
            'leader_name' => 'nullable|string|max:255',
            'contributors' => 'nullable|string',
            'supervisor' => 'nullable|string',
            'department' => 'nullable|string',
            'reference' => 'nullable|string',
        ]);

        $validated['technologies'] = $request->filled('technologies') ? json_decode($validated['technologies'], true) : [];

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_product_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $validated['image'] = 'images/uploads/' . $filename;

            // Optionally delete old image if it exists and is local?
            // Skipping for now to avoid breaking seeded images.
        } else {
            // Unset so it doesn't overwrite with null
            unset($validated['image']);
        }

        // Handle Video Upload (demo_link)
        if ($request->hasFile('demo_link')) {
            $file = $request->file('demo_link');
            $filename = time() . '_demo_' . $file->getClientOriginalName();
            $file->move(public_path('videos/uploads'), $filename);
            $validated['demo_link'] = 'videos/uploads/' . $filename;
        } else if ($request->has('remove_video')) {
            // Remove video
            if ($product->demo_link && file_exists(public_path($product->demo_link))) {
                unlink(public_path($product->demo_link));
            }
            $validated['demo_link'] = null;
        } else {
            unset($validated['demo_link']); // Keep old video if no new one uploaded
        }

        // Auto-format Contributors if changed
        if (isset($validated['contributors'])) {
            $names = array_map('trim', explode(',', $validated['contributors']));
            $count = count($names);
            $validated['contributors'] = "$count Team Members: " . implode(', ', $names);
        }

        // Auto-generate initials if researcher changed
        if (isset($validated['researcher'])) {
            $words = explode(' ', $validated['researcher']);
            $initials = '';
            foreach ($words as $w) {
                $initials .= strtoupper(substr($w, 0, 1));
            }
            $validated['researcher_initials'] = substr($initials, 0, 3);
        }

        // Logic to clear grant_number if grant_type is set to 'No Grant'
        if (isset($validated['grant_type']) && $validated['grant_type'] === 'No Grant') {
            $validated['grant_number'] = null;
        }

        $product->update($validated);
        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function archiveProduct($id)
    {
        $product = Product::findOrFail($id);

        // Enforce Ownership
        if ($product->staff_id && $product->staff_id !== \Illuminate\Support\Facades\Auth::guard('staff')->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // Cascading Archive: Archive linked Achievement
        $product->achievement()->delete();

        $product->delete(); // Soft delete
        return redirect()->back()->with('success', 'Product archived successfully!');
    }

    public function updateAchievement(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        // Enforce Ownership
        if ($achievement->staff_id && $achievement->staff_id !== \Illuminate\Support\Facades\Auth::guard('staff')->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'nullable|string',
            'product_id' => [
                'required',
                Rule::exists('products', 'id')->where('staff_id', \Illuminate\Support\Facades\Auth::guard('staff')->id())
            ],
            'date' => 'required|string',
            'description' => 'required|string',
            'full_description' => 'required|string',
            'image' => 'nullable|image|max:10240', // Nullable for update
            // 'course' => 'nullable|string', // Keep course for legacy or display? Keeping it as required might break flow if UI doesn't send it. 
            // Wait, UI sends it. But user wants "product based". If product has course...
            // I will make it nullable.
            'course' => 'nullable|string',
            'supervisor' => 'nullable|string',
        ]);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_achievement_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $validated['image'] = 'images/uploads/' . $filename;

            // Delete old image if exists
            if ($achievement->image && file_exists(public_path($achievement->image))) {
                unlink(public_path($achievement->image));
            }
        } else {
            unset($validated['image']);
        }

        $achievement->update($validated);
        return redirect()->back()->with('success', 'Achievement updated successfully!');
    }

    public function archiveAchievement($id)
    {
        $achievement = Achievement::findOrFail($id);

        // Enforce Ownership
        if ($achievement->staff_id && $achievement->staff_id !== \Illuminate\Support\Facades\Auth::guard('staff')->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $achievement->delete();
        return redirect()->back()->with('success', 'Achievement archived successfully!');
    }


    // Force Delete Methods (Permanently Remove)
    public function destroyProduct($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        // Enforce Ownership
        if ($product->staff_id && $product->staff_id !== \Illuminate\Support\Facades\Auth::guard('staff')->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $product->forceDelete();
        return redirect()->back()->with('success', 'Product permanently deleted!');
    }

    public function destroyAchievement($id)
    {
        $achievement = Achievement::withTrashed()->findOrFail($id);

        // Enforce Ownership
        if ($achievement->staff_id && $achievement->staff_id !== \Illuminate\Support\Facades\Auth::guard('staff')->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $achievement->forceDelete();
        return redirect()->back()->with('success', 'Achievement permanently deleted!');
    }

    // Archive Management
    // Archive Management - Updated below with new Projects table
    // public function archives() ... moved to bottom

    public function restoreProduct($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->back()->with('success', 'Product restored successfully!');
    }

    public function restoreAchievement($id)
    {
        $achievement = Achievement::withTrashed()->findOrFail($id);
        $achievement->restore();
        return redirect()->back()->with('success', 'Achievement restored successfully!');
    }

    // Archive Management Update
    public function archives()
    {
        $staffId = \Illuminate\Support\Facades\Auth::guard('staff')->id();

        // Fetch only soft deleted items owned by the current staff
        $archivedProducts = Product::onlyTrashed()
            ->where('staff_id', $staffId)
            ->get();

        $archivedAchievements = Achievement::onlyTrashed()
            ->where('staff_id', $staffId)
            ->get();

        return view('staff_view.archives', compact('archivedProducts', 'archivedAchievements'));
    }

    private function getPendingAchievementsCount()
    {
        return Product::where('staff_id', \Illuminate\Support\Facades\Auth::guard('staff')->id())
            ->doesntHave('achievement')
            ->count();
    }

    public function updateProfile(Request $request)
    {
        $staff = \Illuminate\Support\Facades\Auth::guard('staff')->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:staff_users,username,' . $staff->id,
            'email' => 'required|email|max:255|unique:staff_users,email,' . $staff->id,
        ]);

        $staff->update([
            'username' => $request->username,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
