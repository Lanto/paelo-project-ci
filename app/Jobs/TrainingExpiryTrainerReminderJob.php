<?php

namespace App\Jobs;

use App\Mail\TrainingExpiryTrainerReminderEmail;
use App\Models\User;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class TrainingExpiryTrainerReminderJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public User $user;
    public Collection $items;
    public string $horizon;

    public function __construct(User $user, Collection $items, string $horizon)
    {
        $this->user = $user;
        $this->items = $items;
        $this->horizon = $horizon;
    }

    public function handle(): void
    {
        $this->user = User::find($this->user->id) ?? $this->user;
        if (!$this->user || $this->user->isInactive()) {
            return;
        }

        if (!$this->canSendMail('TrainingExpiryTrainerReminderJob - user: ' . $this->user->email)) {
            return;
        }

        $recipients = array_filter(array_unique([$this->user->email, $this->user->email2]));
        if (empty($recipients)) {
            return;
        }

        try {
            Mail::to($recipients)->send(new TrainingExpiryTrainerReminderEmail($this->user, $this->items, $this->horizon));
        } catch (\Exception $e) {
            $this->handleMailException($e, 'TrainingExpiryTrainerReminderJob - user: ' . $this->user->email);
        }
    }
}
