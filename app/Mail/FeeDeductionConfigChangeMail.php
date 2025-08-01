<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\FeeDeductionConfig;
use App\Models\User;

class FeeDeductionConfigChangeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $feeDeductionConfig;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct(FeeDeductionConfig $feeDeductionConfig, User $user)
    {
        $this->feeDeductionConfig = $feeDeductionConfig;
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Platform Fee Structure Updated - SafePocket',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $effectiveDate = $this->feeDeductionConfig->effective_from 
            ? $this->feeDeductionConfig->effective_from->format('Y-m-d H:i') 
            : 'immediately';

        $feePaidByText = match($this->feeDeductionConfig->fee_paid_by) {
            'buyer' => 'buyers only',
            'seller' => 'sellers only',
            'both' => 'both buyers and sellers (50% each)',
            default => 'unknown',
        };

        return new Content(
            view: 'emails.fee-deduction-config-change',
            with: [
                'user' => $this->user,
                'feeDeductionConfig' => $this->feeDeductionConfig,
                'effectiveDate' => $effectiveDate,
                'feePaidByText' => $feePaidByText,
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
