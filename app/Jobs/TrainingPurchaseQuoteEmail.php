<?php

namespace App\Jobs;

use App\Mail\TrainingPurchaseQuote;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingPurchaseQuoteEmail implements ShouldQueue
{
    use Queueable, SafeMailSender;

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
        if (!$this->canSendMail('TrainingPurchaseQuoteEmail - to: ' . implode(',', (array)$this->data['email_to']))) {
            return;
        }

        try {
            $data = $this->data;
            $mailBuilder = Mail::to($data['email_to']);
            if (!empty($data['email_request'])) {
                $mailBuilder->cc($data['email_request']);
            }
            $mailBuilder->send(new TrainingPurchaseQuote($data));
        } catch (\Exception $e) {
            $this->handleMailException($e, 'TrainingPurchaseQuoteEmail - to: ' . implode(',', (array)$this->data['email_to']));
        }
    }
}
