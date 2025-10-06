<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PremiumController extends Controller
{
    /**
     * Show the upgrade page.
     */
    public function upgrade()
    {
        $user = Auth::user();
        $currentSubscription = $user->subscription;
        
        return view('premium.upgrade', compact('currentSubscription'));
    }

    /**
     * Process the subscription upgrade.
     */
    public function processUpgrade(Request $request)
    {
        $request->validate([
            'type' => 'required|in:premium,enterprise',
        ]);

        $user = Auth::user();
        
        // Find or create subscription
        $subscription = $user->subscription ?? new Subscription();
        $subscription->user_id = $user->id;
        $subscription->type = $request->type;
        $subscription->start_date = now();
        $subscription->end_date = now()->addYear(); // Default to 1 year subscription
        $subscription->is_active = true;
        $subscription->amount = $request->type === 'premium' ? 100000 : 250000; // Set appropriate prices
        $subscription->payment_method = $request->payment_method ?? 'manual'; // In a real app, this would come from payment gateway
        $subscription->payment_status = 'paid'; // In a real app, this would be handled by payment gateway
        $subscription->payment_reference = 'MANUAL_' . time(); // In a real app, this would be from payment gateway
        
        // Set features based on subscription type
        if ($request->type === 'premium') {
            $subscription->features_access = [
                'advanced_reports',
                'insights',
                'export_data',
                'multi_business',
                'custom_categories',
            ];
        } else { // enterprise
            $subscription->features_access = [
                'advanced_reports',
                'insights',
                'export_data',
                'multi_business',
                'custom_categories',
                'api_access',
                'priority_support',
                'custom_reports',
            ];
        }
        
        $subscription->save();

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil upgrade ke akun ' . ucfirst($request->type) . '!');
    }

    /**
     * Show premium features page.
     */
    public function features()
    {
        return view('premium.features');
    }
}
