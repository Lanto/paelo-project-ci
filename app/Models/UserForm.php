<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserForm extends Model
{
    use HasFactory;

    protected $table = 'user_forms';

    protected $fillable = [
        'user_id',
        'form_id',
        'category_id',
        'completed',
        'completed_date',
        'active',
        'is_archived',
        'notification',
        'answers',
        'modified',
        'images',
        'assigned_training_id',
        'is_submitted',
        'trainee_can_view',
        'signature',
        'signature_i',
        'signature_s'
    ];

    /**
     * Get the user
     * 
     * @return User Object
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }
    
    /**
     * Get the form
     * 
     * @return Form Object
     */
    public function form(): HasOne
    {
        return $this->hasOne(Form::class, 'id', 'form_id')->withDefault();
    }

    /**
     * Get the category
     * 
     * @return Category Object
     */
    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withDefault();
    }

    /**
     * Get the assigned_training
     * 
     * @return AssignedTraining Object
     */
    public function assigned_training(): HasOne
    {
        return $this->hasOne(AssignedTraining::class, 'id', 'assigned_training_id')->withDefault();
    }

    /**
     * Formation assignée liée à ce formulaire.
     */
    public function assigned_training_by_form(): HasOne
    {
        return $this->hasOne(AssignedTraining::class, 'user_form_id', 'id');
    }

    /**
     * Formation assignée liée (présentiel ou via user_form_id).
     */
    public function getStatisticAssignedTraining(): ?AssignedTraining
    {
        if ($this->assigned_training_id) {
            $assigned_training = $this->assigned_training;

            return $assigned_training?->id ? $assigned_training : null;
        }

        $assigned_training = $this->assigned_training_by_form;

        return $assigned_training?->id ? $assigned_training : null;
    }

    /**
     * Date d'attestation affichée dans les statistiques.
     * Uniquement si le formulaire est terminé.
     */
    public function getStatisticAttestDate(): ?string
    {
        if (!$this->completed) {
            return null;
        }

        $assigned_training = $this->getStatisticAssignedTraining();
        if ($assigned_training?->attest_date) {
            return $assigned_training->attest_date;
        }

        return $this->completed_date ?: null;
    }

    /**
     * Date de certification affichée dans les statistiques.
     * Uniquement si le formulaire est terminé.
     */
    public function getStatisticCertDate(): ?string
    {
        if (!$this->completed) {
            return null;
        }

        $assigned_training = $this->getStatisticAssignedTraining();

        return $assigned_training?->cert_date ?: null;
    }

    /**
     * Statut du formulaire : not_started, in_progress, completed.
     */
    public function getFormStatus(): string
    {
        if ($this->completed) {
            return 'completed';
        }

        return $this->parsedAnswers() !== [] ? 'in_progress' : 'not_started';
    }

    /**
     * Libellé du statut du formulaire.
     */
    public function getFormStatusLabel(): string
    {
        return match ($this->getFormStatus()) {
            'completed' => __('app.completed'),
            'in_progress' => __('app.in_progress'),
            default => __('app.not_started_yet'),
        };
    }

    /**
     * Réponses du formulaire (tableau).
     */
    public function parsedAnswers(): array
    {
        if (empty($this->answers)) {
            return [];
        }

        if (is_array($this->answers)) {
            return $this->answers;
        }

        $unserialized = @unserialize($this->answers);

        return is_array($unserialized) ? $unserialized : [];
    }

    /**
     * Utilisateur choisi dans le champ « Assigner à » (formulaire superviseur).
     */
    public function getAssignedUserFromAnswers(): ?User
    {
        $form = $this->form;
        if (!$form->id || !$form->is_supervisor) {
            return null;
        }

        $assigned_to_user_field = $form->relationLoaded('assigned_to_user')
            ? $form->assigned_to_user->first()
            : $form->assigned_to_user()->first();
        if (!$assigned_to_user_field) {
            return null;
        }

        $answers = $this->parsedAnswers();
        if (!$answers) {
            return null;
        }

        $assigned_user_id = null;
        $assigned_field_key = 'field[' . $assigned_to_user_field->id . ']';
        $field_with_underscores = str_replace(' ', '_', $assigned_to_user_field->field);

        foreach ($answers as $answer_key => $answer_val) {
            if ($answer_key === $assigned_field_key) {
                $assigned_user_id = $answer_val;
                break;
            }
            if (strpos($answer_key, '[') !== false) {
                $field_base = substr($answer_key, 0, strpos($answer_key, '['));
                if ($field_base === $field_with_underscores || $field_base === $assigned_to_user_field->field) {
                    $assigned_user_id = $answer_val;
                    break;
                }
            } elseif ($answer_key === $assigned_to_user_field->field) {
                $assigned_user_id = $answer_val;
                break;
            }
        }

        if (!$assigned_user_id) {
            return null;
        }

        return User::find($assigned_user_id);
    }

    /**
     * Apprenti affiché dans les statistiques.
     */
    public function getStatisticTrainee(): User
    {
        if ($this->form->is_supervisor) {
            return $this->getAssignedUserFromAnswers() ?? $this->user;
        }

        return $this->user;
    }

    /**
     * Superviseur ayant assigné le formulaire (formulaire superviseur uniquement).
     */
    public function getAssigningSupervisor(): ?User
    {
        if (!$this->form->is_supervisor) {
            return null;
        }

        $assigned_user = $this->getAssignedUserFromAnswers();

        if ($assigned_user && (int) $this->user_id !== (int) $assigned_user->id) {
            return $this->user->id ? $this->user : null;
        }

        if ($assigned_user && (int) $this->user_id === (int) $assigned_user->id) {
            $blank_copy = self::where('form_id', $this->form_id)
                ->where('id', '!=', $this->id)
                ->where('user_id', '!=', $assigned_user->id)
                ->where(function ($query) {
                    $query->whereNull('answers')
                        ->orWhere('answers', '')
                        ->orWhere('answers', 'a:0:{}');
                })
                ->orderByDesc('created_at')
                ->first();

            if ($blank_copy?->user_id) {
                return User::find($blank_copy->user_id);
            }
        }

        return $this->user->id ? $this->user : null;
    }
}
