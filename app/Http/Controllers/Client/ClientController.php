<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\Subscription;
use App\Models\Meter;
use App\Models\Device;
use App\Models\DeviceReading;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();
        $totalSites = Site::where('user_id', $userId)->count();
        $endAt = now();
        $dailyReadings = DeviceReading::query()
            ->whereIn('device_id', Device::query()
                ->whereHas('site', fn ($query) => $query->where('user_id', $userId))
                ->select('id'))
            ->whereNotNull('reading_time')
            ->whereNotNull('energy')
            ->whereBetween('reading_time', [$endAt->copy()->subDays(6)->startOfDay(), $endAt])
            ->selectRaw('DATE(reading_time) as reading_date, SUM(energy) as total_energy')
            ->groupByRaw('DATE(reading_time)')
            ->orderBy('reading_date')
            ->get();

        $consumptionLabels = $dailyReadings
            ->map(fn ($reading) => \Carbon\Carbon::parse($reading->reading_date)->format('M j'))
            ->values();
        $consumptionValues = $dailyReadings
            ->map(fn ($reading) => round((float) $reading->total_energy, 2))
            ->values();

        return view('client.index', compact('totalSites', 'consumptionLabels', 'consumptionValues'));
    }
    public function profile()
    {
        return view('client.settings');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:15',
            'company_name' => 'nullable|string|max:255',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'company_name']));

        return back()->with('success', 'Profile updated successfully.');
    }
    public function changePasswordForm()
    {
        return view('client.change-password');
    }
    // public function changePassword(Request $request)
    // {
    //     // Handle password change logic here
    //     return back()->with('success', 'Password changed successfully.');
    // }
    public function logout(Request $request)
    {
        // Handle client logout logic here
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    // public function sites()
    // {
    //     $sites = Site::orderBy('id', 'desc')->where('user_id', auth()->id())->paginate(15)->withQueryString();
    //     return view('client.my-site', compact('sites'));
    // }
    
    public function sites(Request $request)
    {
        $sites = Site::where('user_id', auth()->id())
            ->when($request->keyword, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->keyword . '%')
                      ->orWhere('address', 'like', '%' . $request->keyword . '%')
                      ->orWhere('city', 'like', '%' . $request->keyword . '%')
                      ->orWhere('country', 'like', '%' . $request->keyword . '%')
                      ->orWhere('type', 'like', '%' . $request->keyword . '%')
                      ->orWhere('timezone', 'like', '%' . $request->keyword . '%')
                      ->orWhere('status', 'like', '%' . $request->keyword . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();
    
        return view('client.my-site', compact('sites'));
    }

    public function siteDetail($id)
    {
        // Fetch site details by $id
        return view('client.site-detail', compact('id'));
    }
    // public function devices()
    // {
    //     $sites = Site::Where('user_id', auth()->id())->get();
       
    //     $devices = Device::whereIn('site_id', $sites->pluck('id'))->get();
    //     return view('client.devices-and-sensors', compact('sites', 'devices'));
    // }
    public function devices(Request $request)
    {
        $sites = Site::where('user_id', auth()->id())->get();
    
        $devices = Device::whereIn('site_id', $sites->pluck('id'))
            ->when($request->keyword, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('serial_number', 'like', '%' . $request->keyword . '%')
                      ->orWhere('name', 'like', '%' . $request->keyword . '%')
                      ->orWhere('type', 'like', '%' . $request->keyword . '%')
                      ->orWhere('firmware_version', 'like', '%' . $request->keyword . '%')
                      ->orWhere('status', 'like', '%' . $request->keyword . '%');
                });
            })
            ->get();
    
        return view('client.devices-and-sensors', compact('sites', 'devices'));
    }

    public function deviceDetail($id)
    {
        // Fetch device details by $id
        return view('client.device-detail', compact('id'));
    }
    
    public function subscriptions()
    {

         $user = Auth::user();

    // Fetch all subscriptions for this user (you can also eager load site and plan)
    $subscriptions = Subscription::with(['site', 'plan'])
        ->where('user_id', $user->id)->where('status', 'succeeded')
        ->orderBy('created_at', 'desc')
        ->get();

        return view('client.billing-and-subscription', compact('subscriptions'));
    }

 public function meters()
    {
        $user = Auth::user();

        return view('client.meter', compact('user'));
    }

    public function energyReadings(Request $request)
    {
        $devices = Device::with('site')
            ->whereHas('site', fn ($query) => $query->where('user_id', Auth::id()))
            ->orderBy('name')
            ->get();

        $readingsQuery = DeviceReading::with('device.site')
            ->whereIn('device_id', $devices->pluck('id'));

        if ($request->filled('device_id') && $devices->contains('id', (int) $request->query('device_id'))) {
            $readingsQuery->where('device_id', (int) $request->query('device_id'));
        }

        $latestReading = (clone $readingsQuery)->orderByDesc('reading_time')->first();
        $totalReadings = (clone $readingsQuery)->count();
        $readings = $readingsQuery->orderByDesc('reading_time')->paginate(50)->withQueryString();

        return view('client.energy-readings', compact('devices', 'latestReading', 'totalReadings', 'readings'));
    }
    
    
    
    
 public function viewLogs()
    {
        $user = Auth::user();

        return view('client.logs', compact('user'));
    }
 public function viewDevices()
    {
        $user = Auth::user();

        return view('client.devices', compact('user'));
    }
 public function viewSpaces()
    {
        $user = Auth::user();

        return view('client.spaces', compact('user'));
    }
 public function spaceDetail()
    {
        $user = Auth::user();

        return view('client.space-detail', compact('user'));
    }
 public function devDetail()
    {
        $user = Auth::user();

        return view('client.device-detail', compact('user'));
    }
    
    
    
    
    
    

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|confirmed|min:6',
        ]);

        $user = auth()->user();
        
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
}
