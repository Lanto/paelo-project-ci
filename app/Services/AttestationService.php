<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Trainer;
use App\Models\UserTraining;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AttestationService
{
    /**
     * Génère le PDF d'attestation (même rendu que /user-training/view-attestation).
     * Retourne ['pdf' => instance DomPDF, 'title' => nom du fichier] ou null si erreur.
     *
     * @param  UserTraining  $userTraining
     * @param  Company|null  $company  Si null, utilise user_training->company ou training->company
     * @return array{pdf: \Barryvdh\DomPDF\PDF, title: string}|null
     */
    public static function generate(UserTraining $userTraining, ?Company $company = null): ?array
    {
        $user_training = $userTraining;
        $training = $user_training->training;
        if (!$training) {
            return null;
        }

        $company = $company ?? $user_training->company ?? $training->company;
        $department = $training->department;
        $assigned_user = $user_training->user;

        $companyForLogo = $company ? Company::select('logo')->find($company->id) : null;
        if ($companyForLogo && $companyForLogo->logo && Storage::exists('public/' . $companyForLogo->logo)) {
            $logo_path = storage_path('app/public/' . $companyForLogo->logo);
        } else {
            $logo_path = public_path('assets/images/logos/dark-logo.png');
        }

        $title = trim(($assigned_user->fname ?? '') . ' ' . ($assigned_user->lname ?? '') . ' - ' . $training->name);
        $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title) ?: 'attestation';

        $trainer = self::getTrainer($user_training, $company);

        $attest_date = $user_training->attest_date
            ? Carbon::parse($user_training->attest_date)->format('d M Y')
            : '';
        $refresh_date = $user_training->refresh_date
            ? Carbon::parse($user_training->refresh_date)->format('d M Y')
            : '';

        $data = [
            'user_training' => $user_training,
            'training' => $training,
            'title' => $title,
            'department' => $department,
            'logo_path' => $logo_path,
            'user' => $assigned_user,
            'company' => $company,
            'trainer_name' => $trainer['trainer_name'],
            'trainer_title' => $trainer['trainer_title'],
            'attest_date' => $attest_date,
            'refresh_date' => $refresh_date,
        ];

        // APSM-FI-25 : attestation spéciale TMD
        if ($training->prefix === 'APSM-FI-25') {
            return self::generateApsmTmd($user_training, $company);
        }

        $prefix_parts = explode('I-', (string) $training->prefix);

        if ($training->company_id == 54) {
            $pdf = Pdf::loadView('pdf.user-training-attestation-endeavour', $data);
        } elseif ($training->company_id == 65) {
            $pdf = Pdf::loadView('pdf.user-training-attestation-windfall', $data);
        } elseif (($prefix_parts[0] ?? '') === 'APSM-F') {
            $data['background_image_path'] = '';
            $bg = public_path('images/APSM_TMD_Attestation_3 (1).jpg');
            if (file_exists($bg)) {
                $data['background_image_path'] = $bg;
            }
            $pdf = Pdf::loadView('pdf.user-training-attestation-apsm', $data);
        } else {
            $trainingCompany = $training->company;
            if ($trainingCompany && $trainingCompany->pdf_attestation) {
                $pdf = Pdf::loadView($trainingCompany->pdf_attestation, $data);
            } else {
                $pdf = Pdf::loadView('pdf.user-training-attestation', $data);
            }
        }

        $pdf->setPaper('letter', 'landscape');

        return ['pdf' => $pdf, 'title' => $title];
    }

    /**
     * Attestation spéciale APSM-FI-25 (TMD). Peut être appelé directement par le controller.
     */
    public static function generateApsmTmd(UserTraining $user_training, ?Company $company = null): ?array
    {
        $training = $user_training->training;
        if (!$training) {
            return null;
        }
        $company = $company ?? $user_training->company ?? $training->company;
        $department = $training->department;
        $assigned_user = $user_training->user;

        $companyForLogo = $company ? Company::select('logo')->find($company->id) : null;
        if ($companyForLogo && $companyForLogo->logo && Storage::exists('public/' . $companyForLogo->logo)) {
            $logo_path = storage_path('app/public/' . $companyForLogo->logo);
        } else {
            $logo_path = public_path('assets/images/logos/dark-logo.png');
        }

        $title = trim(($assigned_user->fname ?? '') . ' ' . ($assigned_user->lname ?? '') . ' - ' . $training->name);
        $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title) ?: 'attestation';

        $data = [
            'user_training' => $user_training,
            'training' => $training,
            'title' => $title,
            'department' => $department,
            'logo_path' => $logo_path,
            'user' => $assigned_user,
            'company' => $company,
        ];
        $data['background_image_path'] = '';
        $bg = public_path('images/APSM_TMD_Competency_Card.jpg');
        if (file_exists($bg)) {
            $data['background_image_path'] = $bg;
        }
        $pdf = Pdf::loadView('pdf.user-training-attestation-apsm-tmd', $data);
        $pdf->setPaper('letter', 'landscape');
        return ['pdf' => $pdf, 'title' => $title];
    }

    protected static function getTrainer(UserTraining $user_training, $company): array
    {
        $trainer_name = '';
        $trainer_title = 'trainer';
        $trainer = null;

        foreach ($user_training->assigned_trainings ?? [] as $assigned_training) {
            if ($assigned_training->trainer_id) {
                $trainer = $assigned_training->trainer;
                if ($trainer) {
                    $trainer_name = trim(($trainer->lname ?? '') . ' ' . ($trainer->fname ?? ''));
                    break;
                }
            }
        }

        if (!$trainer_name && $company) {
            $training = $user_training->training;
            $platformType = $training->platform ? ($training->platform->type ?? '') : '';
            $trainer = Trainer::where('company_id', $company->id)->where('lname', $platformType)->first();
            if ($trainer) {
                $trainer_name = trim(($trainer->lname ?? '') . ' ' . ($trainer->fname ?? ''));
            }
        }

        if ($trainer && $trainer->user_id && $trainer->user && $trainer->user->role_user && $trainer->user->role_user->role) {
            $trainer_title = $trainer->user->role_user->role->name ?? 'trainer';
        }

        return ['trainer_name' => $trainer_name, 'trainer_title' => $trainer_title];
    }
}
