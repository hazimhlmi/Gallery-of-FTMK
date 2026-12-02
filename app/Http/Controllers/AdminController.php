<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Staff;
use App\Models\Category;
use App\Models\Product;
use App\Models\Achievement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\SiteSetting;
use App\Models\CarouselSlide;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Visitors Analytics
        $today = User::whereDate('created_at', Carbon::today())->count();
        $week = User::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
        $month = User::whereMonth('created_at', Carbon::now()->month)->count();
        $year = User::whereYear('created_at', Carbon::now()->year)->count();
        $totalVisitors = User::count();

        // 1b. Chart Data (Last 30 Days)
        $chartData = [];
        $chartLabels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = User::whereDate('created_at', $date->toDateString())->count();
        }

        // 1c. Chart Data (Week Trend - Last 12 Weeks)
        $chartDataWeek = [];
        $chartLabelsWeek = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subWeeks($i);
            $startOfWeek = $date->copy()->startOfWeek();
            $endOfWeek = $date->copy()->endOfWeek();
            $chartLabelsWeek[] = 'W' . $startOfWeek->weekOfYear; // e.g. W42
            $chartDataWeek[] = User::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        }

        // 1d. Chart Data (Year Trend - Last 12 Months)
        $chartDataYear = [];
        $chartLabelsYear = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabelsYear[] = $date->format('M Y');
            $chartDataYear[] = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        // 2. Staff Stats
        $activeStaff = Staff::count();
        $staffMembers = Staff::all(); // Fetch all active staff for the modal

        // Fetch Whitelisted Staff (staff_list table) for the Register Form Search
        // We fetch more fields now to support full form population when editing
        $whitelistedStaff = DB::table('staff_list')->get();

        // Pre-encode for JS to avoid Blade ParseError
        $whitelistedStaffJson = json_encode($whitelistedStaff, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);


        // 3. Categories grouped by type
        $customOrder = [
            'Projek Diploma (PD)',
            'Projek Sarjana Muda (PSM)',
            'Research Projects',
            'Subject Product',
            'Workshop I',
            'Workshop II'
        ];

        $productCategories = Category::whereIn('type', ['Product', 'product'])
            ->get()
            ->sortBy(function ($cat) use ($customOrder) {
                $pos = array_search($cat->name, $customOrder);
                return $pos === false ? 999 : $pos;
            });

        $courseCategories = Category::whereIn('type', ['Course', 'course'])->get();

        $customDeptOrder = [
            'Cloud Computing and Application',
            'Computer Networking',
            'Database Management',
            'Game Technology',
            'Interactive Media',
            'Software Development'
        ];

        $departmentCategories = Category::whereIn('type', ['Department', 'department'])
            ->get()
            ->sortBy(function ($cat) use ($customDeptOrder) {
                $pos = array_search($cat->name, $customDeptOrder);
                return $pos === false ? 999 : $pos;
            });

        $achievementCategories = Category::whereIn('type', ['Achievement', 'achievement'])->get();
        $otherCategories = Category::whereNotIn('type', ['Product', 'product', 'Course', 'course', 'Department', 'department', 'Achievement', 'achievement'])->get();

        // 4. Archives (Soft Deleted items)
        $archivedProducts = Product::onlyTrashed()->get();
        $archivedAchievements = Achievement::onlyTrashed()->latest()->get();
        $archivedSlides = CarouselSlide::onlyTrashed()->latest()->get();

        // 5. Operational Analytics for Admin Dashboard

        // 5a. Content Upload Trend (Last 30 Days)
        $productTrend = [];
        $achievementTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $productTrend[] = Product::whereDate('created_at', $date)->count();
            $achievementTrend[] = Achievement::whereDate('created_at', $date)->count();
        }

        // 5b. Top Staff Contributors (Products + Achievements)
        $productCounts = DB::table('products')
            ->select('staff_id', DB::raw('count(*) as total'))
            ->whereNotNull('staff_id')
            ->whereNull('deleted_at')
            ->groupBy('staff_id');

        $achievementCounts = DB::table('achievements')
            ->select('staff_id', DB::raw('count(*) as total'))
            ->whereNotNull('staff_id')
            ->whereNull('deleted_at')
            ->groupBy('staff_id');

        $topContributors = $productCounts->unionAll($achievementCounts)
            ->get()
            ->groupBy('staff_id')
            ->map(function ($items, $staffId) {
                $staff = Staff::find($staffId);
                // Use the 'name' accessor if available, otherwise username
                $name = $staff ? ($staff->name ?: $staff->username) : 'Unknown (#' . $staffId . ')';
                return (object) [
                    'name' => $name,
                    'total' => $items->sum('total')
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values();

        // 5c. Content Portfolio Mix
        $totalProductsCount = Product::count();
        $totalAchievementsCount = Achievement::count();

        // 6. Contact Settings
        $settings = SiteSetting::whereIn('key', [
            'admin_name',
            'admin_phone',
            'admin_email',
            'dev_name',
            'dev_phone',
            'dev_email'
        ])->pluck('value', 'key');

        // 7. Carousel Slides
        $slides = CarouselSlide::orderBy('id', 'desc')->get();

        return view('admin_view.dashboard', compact(
            'today',
            'week',
            'month',
            'year',
            'totalVisitors',
            'activeStaff',
            'productCategories',
            'courseCategories',
            'departmentCategories',
            'achievementCategories',
            'otherCategories',
            'archivedProducts',
            'archivedAchievements',
            'archivedSlides',
            'chartLabels',
            'chartData',
            'chartLabelsWeek',
            'chartDataWeek',
            'chartLabelsYear',
            'chartDataYear',
            'productTrend',
            'achievementTrend',
            'topContributors',
            'totalProductsCount',
            'totalAchievementsCount',
            'staffMembers',
            'whitelistedStaff',
            'whitelistedStaffJson',
            'settings',
            'slides'
        ));
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'admin_name' => 'nullable|string|max:255',
            'admin_phone' => 'nullable|string|max:255',
            'admin_email' => 'nullable|email|regex:/^.+@utem\.edu\.my$/i|max:255',
            'dev_name' => 'nullable|string|max:255',
            'dev_phone' => 'nullable|string|max:255',
            'dev_email' => 'nullable|email|max:255',
        ], [
            'admin_email.regex' => 'The Admin email must be a valid @utem.edu.my address.',
        ]);

        // Auto-format phone numbers
        if (!empty($data['admin_phone'])) {
            $data['admin_phone'] = $this->formatPhoneNumber($data['admin_phone']);
        }
        if (!empty($data['dev_phone'])) {
            $data['dev_phone'] = $this->formatPhoneNumber($data['dev_phone']);
        }

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Contact info updated successfully!');
    }

    private function formatPhoneNumber($phone)
    {
        // Remove all non-numeric characters
        $digits = preg_replace('/\D/', '', $phone);

        // If it starts with 601, it's likely already got the country code (or user typed 601...)
        // If it starts with 01, replace 0 with 60
        if (str_starts_with($digits, '01')) {
            $digits = '60' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '60')) {
            // Default assumes it's a MY number if it doesn't have 60
            $digits = '60' . $digits;
        }

        // Format: +60 13-954 1403
        // pattern: +60 (first 2 digits) - (next 3) (remaining)
        // Adjusting for Malaysia: +60 (2 digits or 1 depending on 01x vs 011x)
        // Usually: +60 1X-XXX XXXX or +60 11-XXXX XXXX

        if (strlen($digits) >= 11) { // e.g. 60113224455
            return '+' . substr($digits, 0, 2) . ' ' . substr($digits, 2, 2) . '-' . substr($digits, 4, 4) . ' ' . substr($digits, 8);
        }

        // Default for shorter numbers like 60139541403 (11 digits)
        return '+' . substr($digits, 0, 2) . ' ' . substr($digits, 2, 2) . '-' . substr($digits, 4, 3) . ' ' . substr($digits, 7);
    }

    // --- Category Management ---
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string' // e.g., research, product
        ]);

        Category::create([
            'name' => $request->name,
            'type' => $request->type ?? 'general'
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string'
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'type' => $request->type
        ]);

        return back()->with('success', 'Category updated successfully.');
    }

    public function destroyCategory($id)
    {
        Category::destroy($id);
        return back()->with('success', 'Category deleted.');
    }

    // --- Staff Registration / Edit ---
    public function storeStaff(Request $request)
    {
        try {
            $request->validate([
                'staff_number' => 'required|regex:/^[a-zA-Z0-9]+$/',
                'email' => 'required|email|regex:/^.+@utem\.edu\.my$/i|max:255',
                'name' => 'required|string|max:255',
                'ic_number' => 'required|string|max:255',
                'phone_number' => 'nullable|string|max:255',
                'is_edit' => 'nullable|boolean'
            ]);

            // Auto-format phone if provided
            $formattedPhone = $request->phone_number ? $this->formatPhoneNumber($request->phone_number) : null;

            // 1. Update Whitelist (staff_list)
            $whitelistExists = DB::table('staff_list')
                ->where('staff_number', $request->staff_number)
                ->first();

            DB::table('staff_list')->updateOrInsert(
                ['staff_number' => $request->staff_number],
                [
                    'email' => $request->email,
                    'name' => $request->name,
                    'ic_number' => $request->ic_number,
                    'phone_number' => $formattedPhone,
                    'updated_at' => now(),
                    'created_at' => $whitelistExists ? $whitelistExists->created_at : now()
                ]
            );

            // 2. Handle User Account (staff_users)
            $staffUser = Staff::where('staff_id', $request->staff_number)->first();

            if ($request->is_edit && $staffUser) {
                // Update existing account
                $staffUser->update([
                    'username' => $request->name, // Using name as username for simplicity/consistency
                    'email' => $request->email,
                ]);
                $message = 'User account and profile updated successfully.';
            } elseif (!$staffUser) {
                // Create new account with IC as password
                Staff::create([
                    'staff_id' => $request->staff_number,
                    'username' => $request->name,
                    'email' => $request->email,
                    'password' => \Illuminate\Support\Facades\Hash::make($request->ic_number),
                    'status' => 'active',
                ]);
                $message = 'New User account created successfully. Default password is the IC Number.';
            } else {
                // User already exists and it's NOT an explicit edit request
                return back()->with('error', 'This Staff ID is already registered as a user. Please use the Active Staff List to edit their details.')->withInput();
            }

            return back()->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Staff Management Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to save user info. Error: ' . $e->getMessage())->withInput();
        }
    }

    // --- Staff Management (Archive/Restore) ---
    public function archiveStaff($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->update(['status' => 'archived']);
        return back()->with('success', 'Staff account archived. They can no longer log in.');
    }

    public function restoreStaff($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->update(['status' => 'active']);
        return back()->with('success', 'Staff account restored.');
    }

    // --- Archive Management ---
    public function destroyArchive($type, $id)
    {
        // Permanent Delete
        if ($type === 'product') {
            Product::onlyTrashed()->where('id', $id)->forceDelete();
        } elseif ($type === 'achievement') {
            $item = Achievement::onlyTrashed()->findOrFail($id);
            $item->forceDelete();
        } elseif ($type === 'carousel') {
            $item = CarouselSlide::onlyTrashed()->findOrFail($id);
            // Delete image if not default
            if ($item->image && !str_contains($item->image, 'carousel-')) {
                $filePath = public_path($item->image);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            $item->forceDelete();
        }
        return back()->with('success', 'Item permanently deleted.');
    }

    public function restoreArchive($type, $id)
    {
        if ($type === 'product') {
            Product::onlyTrashed()->where('id', $id)->restore();
        } elseif ($type === 'achievement') {
            Achievement::onlyTrashed()->where('id', $id)->restore();
        } elseif ($type === 'carousel') {
            CarouselSlide::onlyTrashed()->where('id', $id)->restore();
        }
        return back()->with('success', 'Item restored.');
    }
}
