<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\CommissionConfig;
use App\Models\User;

class CommissionConfigChangeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $commissionConfig;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct(CommissionConfig $commissionConfig, User $user)
    {
        $this->commissionConfig = $commissionConfig;
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Commission Rates Updated - SafePocket',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $effectiveDate = $this->commissionConfig->effective_from 
            ? $this->commissionConfig->effective_from->format('Y-m-d H:i') 
            : 'immediately';

        $feeRate = number_format($this->commissionConfig->platform_fee_rate * 100, 2);
        $minAmount = number_format($this->commissionConfig->min_amount, 2);
        $maxAmount = $this->commissionConfig->max_amount 
            ? number_format($this->commissionConfig->max_amount, 2) 
            : 'Unlimited';
        $minimumFee = number_format($this->commissionConfig->minimum_fee, 2);

        return new Content(
            view: 'emails.commission-config-change',
            with: [
                'user' => $this->user,
                'commissionConfig' => $this->commissionConfig,
                'effectiveDate' => $effectiveDate,
                'feeRate' => $feeRate,
                'minAmount' => $minAmount,
                'maxAmount' => $maxAmount,
                'minimumFee' => $minimumFee,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
