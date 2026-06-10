<?php

namespace App\Jobs;

use App\Mail\BookletAttestorCompletedEmail;
use App\Models\Trainer;
use App\Models\UserTraining;
use App\Services\BookletNotificationService;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class BookletAttestorCompletedNotificationJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public UserTraining $userTraining;

    public int $trainerId;

    public function __construct(UserTraining $userTraining, int $trainerId = 0)
    {
        $this->userTraining = $userTraining;
        $this->trainerId = $trainerId;
    }

    public function handle(): void
    {
        if (!$this->canSendMail('BookletAttestorCompletedNotificationJob')) {
            return;
        }

        $userTraining = $this->userTraining->load(['training', 'user.company']);
        $trainerId = $this->trainerId > 0
            ? $this->trainerId
            : BookletNotificationService::resolveAttestorTrainerId($userTraining);

        if ($trainerId <= 0) {
            return;
        }

        $trainer = Trainer::with('user.company')->find($trainerId);
        if (!$trainer || !$trainer->user_id) {
            \Log::warning('Notification attesteur carnet ignorée : formateur sans compte utilisateur', [
                'user_training_id' => $userTraining->id,
                'trainer_id' => $trainerId,
            ]);

            return;
        }

        $attestorUser = $trainer->user;
        $email = $attestorUser->email ?: $attestorUser->email2;
        if (!$email) {
            \Log::warning('Notification attesteur carnet ignorée : formateur sans courriel', [
                'user_training_id' => $userTraining->id,
                'trainer_id' => $trainerId,
                'user_id' => $attestorUser->id,
            ]);

            return;
        }

        $mailBuilder = Mail::to($email);
        if ($attestorUser->email2 && $email !== $attestorUser->email2) {
            $mailBuilder->cc($attestorUser->email2);
        }

        try {
            $mailBuilder->send(new BookletAttestorCompletedEmail(
                $attestorUser,
                $userTraining->training,
                $userTraining->user
            ));

            \Log::info('Notification attesteur carnet envoyée', [
                'user_training_id' => $userTraining->id,
                'trainer_id' => $trainerId,
                'email' => $email,
            ]);
        } catch (\Exception $e) {
            $this->handleMailException($e, 'BookletAttestorCompletedNotificationJob - attestor: ' . $attestorUser->id);
        }
    }
}
