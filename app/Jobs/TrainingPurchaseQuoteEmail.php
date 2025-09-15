<?php

namespace App\Jobs;

use App\Mail\TrainingPurchaseQuote;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingPurchaseQuoteEmail implements ShouldQueue
{
    use Queueable;

    protected $data;

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $mailBuilder = Mail::to($this->data['email_to']);
        $mailBuilder->cc($this->data['email_from']);
        $mailBuilder->send(new TrainingPurchaseQuote($this->data));
    }
}
