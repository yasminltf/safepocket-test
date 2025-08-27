<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use Illuminate\Http\Request;

class DisputeChatController extends Controller
{
    /**
     * Show the dispute chat management page
     */
    public function show($disputeId)
    {
        // Verify the dispute exists
        $dispute = Dispute::with([
            'transaction.product',
            'transaction.buyer', 
            'transaction.seller',
            'initiatedBy',
            'assignedAdmin'
        ])->findOrFail($disputeId);

        return view('admin.dispute-chat', compact('dispute', 'disputeId'));
    }
}
