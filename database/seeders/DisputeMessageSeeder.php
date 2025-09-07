<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DisputeMessage;

class DisputeMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            // Product Transaction - Buyer Messages
            [
                'transaction_type' => 'product',
                'user_role' => 'buyer',
                'title' => 'Item Not Received',
                'content' => 'I have not received the item I purchased. The seller has not provided any tracking information or updates about the shipment.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'buyer',
                'title' => 'Item Damaged',
                'content' => 'The item I received is damaged or broken. It does not match the condition described in the listing.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'buyer',
                'title' => 'Wrong Item',
                'content' => 'I received a different item than what was described in the listing. This is not what I ordered.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'buyer',
                'title' => 'Item Not As Described',
                'content' => 'The item I received does not match the description provided by the seller. There are significant differences in quality, features, or condition.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'buyer',
                'title' => 'Seller Unresponsive',
                'content' => 'The seller is not responding to my messages and has not provided any updates about my order.',
                'is_active' => true,
                'sort_order' => 5,
            ],

            // Product Transaction - Seller Messages
            [
                'transaction_type' => 'product',
                'user_role' => 'seller',
                'title' => 'Buyer Not Responding',
                'content' => 'The buyer is not responding to my messages and has not confirmed receipt of the item despite delivery confirmation.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'seller',
                'title' => 'False Damage Claim',
                'content' => 'The buyer is claiming the item is damaged, but I shipped it in perfect condition with proper packaging. I believe this is a false claim.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'seller',
                'title' => 'Buyer Refusing Delivery',
                'content' => 'The buyer is refusing to accept delivery of the item without valid reason, causing unnecessary shipping costs.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'transaction_type' => 'product',
                'user_role' => 'seller',
                'title' => 'Payment Issue',
                'content' => 'There is an issue with the payment processing or the buyer is disputing the payment through their bank.',
                'is_active' => true,
                'sort_order' => 4,
            ],

            // Service Transaction - Client Messages
            [
                'transaction_type' => 'service',
                'user_role' => 'client',
                'title' => 'Service Not Completed',
                'content' => 'The service provider has not completed the work as agreed upon in the service details.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'client',
                'title' => 'Poor Quality Service',
                'content' => 'The service provided does not meet the quality standards or requirements that were agreed upon.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'client',
                'title' => 'Service Provider Unresponsive',
                'content' => 'The service provider is not responding to my messages and has not provided updates about the service progress.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'client',
                'title' => 'Service Not As Described',
                'content' => 'The service provided does not match what was described in the service details or requirements.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'client',
                'title' => 'Delayed Service',
                'content' => 'The service provider has significantly delayed the completion of the work beyond the agreed timeline.',
                'is_active' => true,
                'sort_order' => 5,
            ],

            // Service Transaction - Service Provider Messages
            [
                'transaction_type' => 'service',
                'user_role' => 'service_provider',
                'title' => 'Client Not Providing Requirements',
                'content' => 'The client is not providing the necessary information or requirements needed to complete the service.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'service_provider',
                'title' => 'Client Unresponsive',
                'content' => 'The client is not responding to my messages and has not provided feedback on the work completed.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'service_provider',
                'title' => 'Client Changing Requirements',
                'content' => 'The client is continuously changing the requirements or scope of work beyond what was originally agreed upon.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'transaction_type' => 'service',
                'user_role' => 'service_provider',
                'title' => 'Payment Dispute',
                'content' => 'There is a dispute regarding the payment terms or the client is refusing to pay for the completed work.',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($messages as $message) {
            DisputeMessage::create($message);
        }
    }
}
