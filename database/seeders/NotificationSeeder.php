<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }

        foreach ($users as $user) {
            // Welcome notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_WELCOME,
                'title' => 'Welcome To ' . $user->first_name,
                'message' => 'Hello ' . $user->first_name . ', Welcome. Please Complete Your Personal Information So That You Can Use The Transaction Features.',
                'action_buttons' => [
                    [
                        'text' => 'Personal Information',
                        'action' => 'navigate',
                        'route' => 'profile.personal-information',
                        'style' => 'primary'
                    ]
                ]
            ]);

            // Support notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_SUPPORT,
                'title' => 'Safepocket Support',
                'message' => 'Buyers Must Record Videos Of Receiving And Unboxing The Package, Including The Shipping Label And Details. These Videos Can Serve As Evidence If Needed Later. Missing Videos May Result In Liability For Disputes',
            ]);

            // Transaction request notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_TRANSACTION_REQUEST,
                'title' => 'Transaction Request',
                'message' => 'You Have Received Buy Request From Arash. You Have Up To 48 Hours To Confirm.',
                'action_buttons' => [
                    [
                        'text' => 'Confirm',
                        'action' => 'transaction_confirm',
                        'transaction_id' => 1,
                        'style' => 'primary'
                    ],
                    [
                        'text' => 'Cancel',
                        'action' => 'transaction_cancel',
                        'transaction_id' => 1,
                        'style' => 'danger'
                    ]
                ],
                'metadata' => [
                    'transaction_id' => 1,
                    'buyer_name' => 'Arash',
                    'amount' => 999.00
                ]
            ]);

            // Buy request notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_BUY_REQUEST,
                'title' => 'Buy Request',
                'message' => 'A Buy Request Has Been Sent To You From Arash. You Have Up To 48 Hours To Pay.',
                'action_buttons' => [
                    [
                        'text' => 'Pay $999.00',
                        'action' => 'payment',
                        'transaction_id' => 2,
                        'style' => 'primary'
                    ],
                    [
                        'text' => 'Cancel',
                        'action' => 'transaction_cancel',
                        'transaction_id' => 2,
                        'style' => 'danger'
                    ]
                ],
                'metadata' => [
                    'transaction_id' => 2,
                    'seller_name' => 'Arash',
                    'amount' => 999.00
                ]
            ]);

            // Payment success notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_PAYMENT_SUCCESS,
                'title' => 'Successful Payment',
                'message' => 'Your Payment Was Successful. Please Wait For The Seller To Send It.',
                'metadata' => [
                    'transaction_id' => 3,
                    'amount' => 750.00
                ]
            ]);

            // Transaction success notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_TRANSACTION_SUCCESS,
                'title' => 'Successful Transaction',
                'message' => 'Your Transaction Was Successfully Completed.',
                'metadata' => [
                    'transaction_id' => 4,
                    'amount' => 1200.00
                ]
            ]);

            // Chat message notification
            Notification::create([
                'user_id' => $user->id,
                'type' => Notification::TYPE_CHAT_MESSAGE,
                'title' => 'Arsin',
                'message' => 'Hi ' . $user->first_name . '! Please Pay The Amount So I Can Send It.',
                'action_buttons' => [
                    [
                        'text' => 'View Chat',
                        'action' => 'navigate',
                        'route' => 'chat.show',
                        'params' => ['transactionId' => 1],
                        'style' => 'primary'
                    ]
                ],
                'metadata' => [
                    'sender_name' => 'Arsin',
                    'conversation_id' => 1,
                    'message' => 'Hi ' . $user->first_name . '! Please Pay The Amount So I Can Send It.'
                ]
            ]);
        }

        $this->command->info('Sample notifications created successfully!');
    }
}
