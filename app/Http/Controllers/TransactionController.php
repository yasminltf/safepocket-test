<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Category;
use App\Models\User;
use App\Models\Address;
use App\Models\ShippingCompany;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return Inertia::render('Transaction/Index', [
            'canCreateTransaction' => $user->canCreateTransaction(),
            'transactions' => [],
        ]);
    }

    public function create()
    {
        $user = Auth::user();

        $categories = Category::all();

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'username' => '@' . $user->username,
            'avatar' => $user->avatar,
            'verified' => $user->verified
        ];

        return Inertia::render('Transaction/Create', [
            'canCreateTransaction' => $user->canCreateTransaction(),
            'categories' => $categories,
            'user' => $userData
        ]);
    }

    public function store(Request $request)
    {
        // Will implement later
    }

    public function show($id, Request $request)
    {
        // Get the active tab from the request, default to 'product'
        $activeTab = $request->input('tab', 'product');
        
        // In a real implementation, you would fetch the transaction from the database
        // For now, we'll just render the Details page with a mock transaction
        return Inertia::render('Transaction/Details', [
            'transaction' => [
                'id' => $id,
                'type' => 'buy',
                'status' => 'pending_join',
                'creator' => [
                    'name' => 'Arash.Sh',
                    'phone' => '+989336670092',
                    'avatar' => 'https://i.pravatar.cc/300?img=1',
                    'isMe' => false
                ],
                'product' => [
                    'name' => 'MacBook Air 13-Inch With M2 Chip',
                    'category' => 'Laptop',
                    'url' => 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...',
                    'price' => '999.00'
                ],
                'delivery' => [
                    'address' => '123 Main St, New York, NY 10001',
                    'shipping' => [
                        'payer' => 'buyer',
                        'timeToPost' => '2h',
                        'provider' => 'DHL',
                        'cost' => '25.00'
                    ],
                    'timeToConfirm' => '24h'
                ],
                'description' => 'Brand new MacBook Air with M2 chip, 8GB RAM, 256GB SSD, Space Gray color.',
                'fees' => [
                    'productPrice' => '999.00',
                    'shippingCost' => '25.00',
                    'platformFee' => '15.00',
                    'total' => '1039.00'
                ],
                'created_at' => '2024-04-15 16:30'
            ],
            'activeTab' => $activeTab
        ]);
    }

    public function edit($id)
    {
        return Inertia::render('Transaction/Edit');
    }

    public function success(Request $request)
    {
        return Inertia::render('Transaction/TransactionSuccess', [
            'transactionId' => $request->id,
            'buyerName' => $request->buyerName,
            'timeToConfirm' => $request->timeToConfirm
        ]);
    }

    public function recentUsers(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->input('search');
        if (!$currentUser) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
        
        try {
            $query = User::where('id', '!=', $currentUser->id)
                         ->orderBy('created_at', 'desc');
            
            if ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('username', 'like', '%' . $search . '%')
                    //   ->orWhere('phone', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
            }
            
            $users = $query->limit(5)->get();
                         
            $result = [];
    
            foreach ($users as $user) {
                $result[] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => '@' . $user->username,
                    'avatar' => $user->avatar,
                    'verified' => $user->verified
                ];
            }
    
            return response()->json($result);
        } catch (\Exception $e) {
            \Log::error('Error fetching recent users: ' . $e->getMessage());
            return response()->json(['error' => 'Error fetching users'], 500);
        }
    }

    public function getAddresses($role, $partiesId)
    {
        if ($role === 'buyer') {
            $addresses = Address::where('user_id', $partiesId)->where('status', 'verified')->get();
        } else {
            $addresses = Address::where('user_id', $partiesId)->where('status', 'verified')->get();
        }

        return response()->json([
            'addresses' => $addresses ?? []
        ]);
    }

    /**
     * Get all shipping providers
     */
    public function getShippingProviders()
    {
        $shippingProviders = ShippingCompany::where('is_active', true)->get();
        
        return response()->json([
            'shippingProviders' => $shippingProviders
        ]);
    }
}