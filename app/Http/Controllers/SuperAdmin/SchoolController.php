<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\ActivityLog; // 1. Import the Log Model
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Models\Subscription;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SchoolController extends Controller
{
    /**
     * Display the Super Admin dashboard workspace and institutions list.
     */
    public function index(): View
    {
        $schools = School::latest()->get();
        
        // 2. Fetch the latest 10 activity logs to pass to the dashboard view
        $logs = ActivityLog::with('user')->latest()->take(10)->get();
        
        $currentYear = date('Y');
        $monthlyCounts = School::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $chartData = array_fill(0, 12, 0);
        foreach ($monthlyCounts as $month => $count) {
            $chartData[$month - 1] = $count;
        }

        // Pass $logs into the compact function array wrapper
        return view('superadmin.dashboard', compact('schools', 'chartData', 'logs'));
    }

    /**
     * Store a newly created school/tenant in the system database.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Check if global registrations are disabled
        if (SystemSetting::get('registration_enabled', '1') == '0') {
            return redirect()->back()->with('error', 'New workspace provisions are currently locked by the master administrator.');
        }

        // 2. Proceed with normal validation and creation if open
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:schools,name'],
            'domain' => ['nullable', 'string', 'max:255', 'unique:schools,domain'],
        ]);

        $school = School::create([
            'name' => $validated['name'],
            'domain' => $validated['domain'] ?? null,
            'status' => 'active',
        ]);

        // Log Creation
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_node' => $school->name,
            'details' => "Provisioned new workspace cluster node '{$school->name}' with domain mapping '{$school->domain}'.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'New institution registered successfully!');
    }

    /**
     * Update the specified infrastructure node.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'name'   => ['required', 'string', 'max:255', Rule::unique('schools', 'name')->ignore($id)],
            'domain' => ['nullable', 'string', 'max:255', Rule::unique('schools', 'domain')->ignore($id)],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $school = School::findOrFail($id);
        
        // Track whether it was a core update or just a quick status toggle modification
        $actionType = ($school->status !== $request->status && $school->name === $request->name) ? 'status_toggled' : 'updated';
        $oldStatus = $school->status;

        $school->update([
            'name'   => $request->name,
            'domain' => $request->domain,
            'status' => $request->status,
        ]);

        // Log Update
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $actionType,
            'target_node' => $school->name,
            'details' => $actionType === 'status_toggled' 
                ? "Changed operational lifecycle state from '{$oldStatus}' to '{$school->status}'."
                : "Modified architectural definitions for configuration entity context.",
            'ip_address' => $request->ip(),
        ]);

       
        return redirect()->back()->with('success', 'Ecosystem node updated successfully.');
    }

    /**
     * Terminate/Delete the specified infrastructure node.
     */
    public function destroy(Request $request, $id): RedirectResponse
    {
        $school = School::findOrFail($id);
        $nodeName = $school->name;
        
        $school->delete();

        // Log Deletion
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_node' => $nodeName,
            'details' => "Permanently purged infrastructure node configuration instance sequence allocations.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('superadmin.dashboard')->with('success', 'Ecosystem node terminated successfully.');
    }

    /**
     * Display a comprehensive, searchable, and filtered audit log matrix.
     */
    public function systemLogs(Request $request): \Illuminate\View\View
    {
        $query = ActivityLog::with('user')->latest();

        // 1. Filter by Search Query (Target Node name or detail string matches)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('target_node', 'like', "%{$searchTerm}%")
                  ->orWhere('details', 'like', "%{$searchTerm}%");
            });
        }

        // 2. Filter by Action Lifecycle State
        if ($request->filled('action_filter')) {
            $query->where('action', $request->action_filter);
        }

        // 3. Paginate structural data frames (20 logs per page frame segment)
        $logs = $query->paginate(20)->withQueryString();

        return view('superadmin.system_logs', compact('logs'));
    }

    /**
     * Render subscription lifecycle tier models across active clients.
     */
    public function subscriptionsIndex(): \Illuminate\View\View
    {
        // Pull institutions bundled cleanly with their related allocation profiles
        $subscriptions = Subscription::with('school')->latest()->paginate(15);
        
        return view('superadmin.subscriptions', compact('subscriptions'));
    }

    /**
     * Update a tenant node's core subscription plan matrix allocation tier.
     */
    public function changeSubscriptionTier(Request $request, string $id): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'tier' => 'required|in:free,basic,premium',
        ]);

        $subscription = Subscription::with('school')->findOrFail($id);
        $oldTier = $subscription->tier;
        $newTier = $request->tier;

        if ($oldTier === $newTier) {
            return back()->with('info', 'Institution is already allocated to this specific billing tier.');
        }

        // Set transactional pricing matrix tiers
        $prices = [
            'free' => 0.00,
            'basic' => 49.00,
            'premium' => 149.00
        ];

        // Modify the active allocation frame metrics
        $subscription->update([
            'tier' => $newTier,
            'price' => $prices[$newTier],
            'status' => 'active', // Auto reset state if it was marked as past due
        ]);

        // Dispatch a security trail audit ledger record
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_node' => e($subscription->school->name),
            'details' => "Altered plan profile structure assignment from <strong>" . strtoupper($oldTier) . "</strong> to <strong>" . strtoupper($newTier) . "</strong> layer matrix.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Subscription cluster tier altered successfully to " . ucfirst($newTier) . "!");
    }

    /**
     * Render the global SaaS system variables interface panel.
     */
    public function configurationIndex(): \Illuminate\View\View
    {
        $settings = SystemSetting::all()->pluck('value', 'key');
        return view('superadmin.configuration', compact('settings'));
    }
   
   /**
     * Persist modified system runtime variables and log footprint profiles.
     */
    public function configurationUpdate(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'trial_period_days'          => 'required|integer|min:1|max:365',
            'registration_enabled'       => 'required|in:0,1',
            'maintenance_mode_free_tier' => 'required|in:0,1',
            'app_brand_name'             => 'required|string|max:50',
            // COMMENT THIS OUT TEMPORARILY TO BYPASS AUTOMATIC BLOCKING:
            // 'app_brand_logo'          => 'nullable|file|max:20480', 
        ]);

        // Process scalar global strings
        $settings = $request->only(['trial_period_days', 'registration_enabled', 'maintenance_mode_free_tier', 'app_brand_name']);
        foreach ($settings as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Handle Branding Asset Upload Logic
        if ($request->hasFile('app_brand_logo')) {
            $file = $request->file('app_brand_logo');
            
            if ($file->getError() !== UPLOAD_ERR_OK) {
                return back()->withErrors(['app_brand_logo' => 'System upload error: Code ' . $file->getError()]);
            }

            // FIXED: Target the public folder directly
            $destinationPath = public_path('images' . DIRECTORY_SEPARATOR . 'logos');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Clean old logo out of public folder if present
            $oldLogoPath = SystemSetting::where('key', 'app_brand_logo')->value('value');
            if ($oldLogoPath) {
                $absoluteOldPath = public_path(str_replace('/', DIRECTORY_SEPARATOR, $oldLogoPath));
                if (file_exists($absoluteOldPath) && !is_dir($absoluteOldPath)) {
                    @unlink($absoluteOldPath);
                }
            }

            // Generate clean original file name
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9.]/', '_', $file->getClientOriginalName());
            $file->move($destinationPath, $filename);

            // Save relative URL path into database: "images/logos/filename.png"
            SystemSetting::updateOrCreate(
                ['key' => 'app_brand_logo'],
                ['value' => 'images/logos/' . $filename]
            );
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_node' => 'Global SaaS Configuration',
            'details' => "Modified global platform runtime properties and updated brand layouts settings.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Global system layout settings synced successfully!');
    }

    public function profileIndex(): \Illuminate\View\View
    {
        $user = auth()->user();
        return view('superadmin.profile', compact('user'));
    }

    /**
     * Handle updates to the master administrative access profile credentials.
     */
    public function profileUpdate(Request $request): \Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'avatar' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password'     => ['nullable', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()->min(8)],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            if ($file->isValid()) {
                if ($user->avatar) {
                    // Purge previous local image reference out of disk if present
                    $oldAvatarPath = base_path('images' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $user->avatar));
                    if (file_exists($oldAvatarPath) && !is_dir($oldAvatarPath)) {
                        @unlink($oldAvatarPath);
                    }
                }
                
                $destinationPath = base_path('images' . DIRECTORY_SEPARATOR . 'avatars');
                
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move($destinationPath, $filename);
                
                // Store relative reference context value inside database
                $user->avatar = 'avatars/' . $filename;
            }
        }

        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'updated',
            'target_node' => 'Admin Profile Identity',
            'details' => "Updated administrative profile parameters and profile identity metrics.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Master account profile metrics synchronized successfully!');
    }

    /**
     * Display a comprehensive, dedicated layout listing of all registered tenant institutions.
     */
    public function schoolsIndex(Request $request): \Illuminate\View\View
    {
        $query = School::latest();

        // Optional search filter placeholder for future optimization
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('domain', 'like', '%' . $request->search . '%');
        }

        $schools = $query->paginate(10)->withQueryString();

        return view('superadmin.schools.index', compact('schools'));
    }
}