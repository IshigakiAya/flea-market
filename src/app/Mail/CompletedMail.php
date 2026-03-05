<?php

namespace App\Mail;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    private $purchase;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Purchase $purchase)
    {
        $this->purchase = $purchase;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('取引が完了しました')
            ->markdown('emails.completed')
            ->with([
                'purchase' => $this->purchase,
                // $purchaseをビューに渡す
            ]);
    }
}
