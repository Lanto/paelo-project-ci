<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Training\UserFormController;
use App\Models\UserForm;
use App\Models\UserTraining;
use App\Models\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Jobs\ConvertPdfPage;
use App\Models\Trainer;
use Carbon\Carbon;
use Imagick;
use mikehaertl\pdftk\Pdf as Pdftk;

class PDFController extends Controller
{
    /*
     * user_training_attestation
     
    public function user_training_attestation(Request $request)
    {
        $data = [];

        $id = $request->id;
        $user_training = UserTraining::find($id);
        $department_training = Department::find($id);


        if ($user_training) 
        {
            $this->check_company($user_training);

            $title = $this->user->fname . " " . $this->user->lname . " - " . $user_training->training->name;
            $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);

            $data['user_training'] = $user_training;
            $data['training'] = $user_training->training;
            $data['title'] = $title;
            $data['name']=$department_training;

            $pdf = Pdf::loadView('pdf.user-training-attestation', $data);
            $pdf->setPaper('letter', 'landscape');
            
            return $pdf->stream("$title.pdf");
        } 
        else 
        {
            $this->not_found();
        }
    }
*/
    public function user_training_attestation(Request $request)
    {
        $id = $request->id;
        $user_training = UserTraining::find($id);

        if (!$user_training) {
            return $this->not_found();
        }

        // Sécurité : s'assurer que l'utilisateur a accès à cette formation
        $this->check_company($user_training);

        // Récupération des relations
        $training = $user_training->training;
        $department = $training->department;

        // ✅ Récupérer l'utilisateur assigné à la formation, PAS l'utilisateur courant
        $assigned_user = $user_training->user; // L'utilisateur pour qui l'attestation est générée

        $company = Company::select('logo')->find($this->company->id);

        if ($company && $company->logo && Storage::exists('public/' . $company->logo)) {
            $logo_path = storage_path('app/public/' . $company->logo);
        } else {
            $logo_path = public_path('assets/images/logos/dark-logo.png'); // .png uniquement !
        }

        // ✅ Titre propre pour le nom du PDF - utiliser l'utilisateur assigné
        $title = $assigned_user->fname . " " . $assigned_user->lname . " - " . $training->name;
        $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);

        // Trainer via trainer_name & trainer_title
        $trainer = $this->get_trainer($user_training);
        $trainer_name = $trainer['trainer_name'];
        $trainer_title = $trainer['trainer_title'];

        // Date d'attestation via attest_date
        $attest_date = Carbon::parse($user_training->attest_date)->format('d M Y');
        //$attest_date = $user_training->attest_date ?? '';

        // Date d'expiration de la formation via due_date
        $refresh_date = Carbon::parse($user_training->refresh_date ?? '')->format('d M Y') ? Carbon::parse($user_training->refresh_date)->format('d M Y') : '';

        // ✅ Données passées à la vue - utiliser l'utilisateur assigné
        $data = [
            'user_training' => $user_training,
            'training' => $training,
            'title' => $title,
            'department' => $department,
            'logo_path' => $logo_path,
            'user' => $assigned_user, // ✅ Utiliser l'utilisateur assigné à la formation
            'company' => $this->company,
            'trainer_name' => $trainer_name,
            'trainer_title' => $trainer_title,
            'attest_date' => $attest_date,
            'refresh_date' => $refresh_date,
        ];

        // Vérifier si c'est APSM-FI-25 qui nécessite la fonction spéciale
        if ($training->prefix === 'APSM-FI-25') {
            // Rediriger vers la fonction spéciale APSM UNIQUEMENT pour APSM-FI-25
            return $this->user_training_attestation_apsm($request);
        }

        // Logique pour toutes les autres formations
        $prefix_parts = explode("I-", $training->prefix);

        if ($training->company_id == 54) {
            $pdf = Pdf::loadView('pdf.user-training-attestation-endeavour', $data);
        } elseif ($training->company_id == 65) {
            $pdf = Pdf::loadView('pdf.user-training-attestation-windfall', $data);
        } elseif ($prefix_parts[0] == "APSM-F") {
            // Chemin de l'image de fond (comme pour le logo, on utilise un chemin absolu)
            $background_image_path = public_path('images/APSM_TMD_Attestation_3 (1).jpg');

            // Initialiser la variable pour éviter les erreurs dans la vue
            $data['background_image_path'] = '';

            if (file_exists($background_image_path)) {
                $data['background_image_path'] = $background_image_path;
            } else {
                // Log pour déboguer en développement
                \Log::warning("Image de fond introuvable: {$background_image_path}");
            }
            $pdf = Pdf::loadView('pdf.user-training-attestation-apsm', $data);
        } else {
            if ($training->company->pdf_attestation) {
                // Charger la vue dans la table companies
                $pdf = Pdf::loadView($training->company->pdf_attestation, $data);
            } else {
                // Utiliser la vue normale pour toutes les autres formations
                $pdf = Pdf::loadView('pdf.user-training-attestation', $data);
            }
        }

        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream("$title.pdf");
    }

    /**
     * user_training_attestation_apsm - Génère une attestation spéciale pour les formations APSM-FI-25
     */
    public function user_training_attestation_apsm(Request $request)
    {
        $id = $request->id;
        $user_training = UserTraining::find($id);

        if (!$user_training) {
            return $this->not_found();
        }

        // Sécurité : s'assurer que l'utilisateur a accès à cette formation
        $this->check_company($user_training);

        // Récupération des relations
        $training = $user_training->training;
        $department = $training->department;

        // ✅ Récupérer l'utilisateur assigné à la formation, PAS l'utilisateur courant
        $assigned_user = $user_training->user;

        $company = Company::select('logo')->find($this->company->id);

        if ($company && $company->logo && Storage::exists('public/' . $company->logo)) {
            $logo_path = storage_path('app/public/' . $company->logo);
        } else {
            $logo_path = public_path('assets/images/logos/dark-logo.png');
        }

        // ✅ Titre propre pour le nom du PDF - utiliser l'utilisateur assigné
        $title = $assigned_user->fname . " " . $assigned_user->lname . " - " . $training->name;
        $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);

        // ✅ Données passées à la vue - utiliser l'utilisateur assigné
        $data = [
            'user_training' => $user_training,
            'training' => $training,
            'title' => $title,
            'department' => $department,
            'logo_path' => $logo_path,
            'user' => $assigned_user, // ✅ Utiliser l'utilisateur assigné à la formation
            'company' => $this->company,
        ];

        // Chemin de l'image de fond (comme pour le logo, on utilise un chemin absolu)
        $background_image_path = public_path('images/APSM_TMD_Competency_Card.jpg');

        // Initialiser la variable pour éviter les erreurs dans la vue
        $data['background_image_path'] = '';

        if (file_exists($background_image_path)) {
            $data['background_image_path'] = $background_image_path;
        } else {
            // Log pour déboguer en développement
            \Log::warning("Image de fond introuvable: {$background_image_path}");
        }

        // Utiliser une vue spéciale pour ce préfixe
        $pdf = Pdf::loadView('pdf.user-training-attestation-apsm-tmd', $data);
        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream("$title.pdf");
    }

    /**
     * user_training_certification
     */
    public function user_training_certification(Request $request)
    {
        $data = [];

        $id = $request->id;
        $user_training = UserTraining::find($id);

        $company = Company::select('logo')->find($this->company->id);

        if ($company && $company->logo && Storage::exists('public/' . $company->logo)) {
            $logo_path = storage_path('app/public/' . $company->logo);
        } else {
            $logo_path = public_path('assets/images/logos/dark-logo.png'); // .png uniquement !
        }

        if ($user_training) {
            $this->check_company($user_training);

            $title = $this->user->fname . " " . $this->user->lname . " - " . $user_training->training->name;
            $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);
            $training = $user_training->training;
            $department = $training->department;
            // Trainer via trainer_name & trainer_title
            
            $trainer = $this->get_trainer($user_training);
            $trainer_name = $trainer['trainer_name'];
            $trainer_title = $trainer['trainer_title'];

            // Date de certification via cert_date
            $cert_date = Carbon::parse($user_training->cert_date)->format('d M Y');
            $attest_date = Carbon::parse($user_training->attest_date)->format('d M Y');
            $refresh_date = Carbon::parse($user_training->refresh_date)->format('d M Y')? Carbon::parse($user_training->refresh_date)->format('d M Y') : '';
            //$cert_date = $user_training->cert_date ?? '';

            // Date d'expiration de la formation via due_date
            $due_date = Carbon::parse($user_training->due_date ?? '')->format('d M Y');

            $data['user_training'] = $user_training;
            $data['training'] = $user_training->training;
            $data['title'] = $title;
            $data['logo_path'] = $logo_path;
            $data['trainer_name'] = $trainer_name;
            $data['trainer_title'] = $trainer_title;
            $data['cert_date'] = $cert_date;
            $data['attest_date'] = $attest_date;
            $data['refresh_date'] = $refresh_date;
            $data['due_date'] = $due_date;
            $data['department'] = $department;

            $training = $user_training->training;
            if ($training->company->pdf_certification) {
                // Charger la vue dans la table companies
                $pdf = Pdf::loadView($training->company->pdf_certification, $data);
            } else {
                // Utiliser la vue normale pour toutes les autres formations
                $pdf = Pdf::loadView('pdf.user-training-certification', $data);
            }
            $pdf->setPaper('letter', 'landscape');

            return $pdf->stream("$title.pdf");
        } else {
            $this->not_found();
        }
    }

    /**
     * user_training_exam_sheet
     */
    public function user_training_exam_sheet(Request $request)
    {
        $data = [];

        $id = $request->id;
        $user_training = UserTraining::find($id);

        if ($user_training) {
            $this->check_company($user_training);

            $title = $this->user->fname . " " . $this->user->lname . " - " . $user_training->training->name;
            $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);

            $data['user_training'] = $user_training;
            $data['training'] = $user_training->training;
            $data['title'] = $title;

            $pdf = Pdf::loadView('pdf.user-training-exam-sheet', $data);
            $pdf->setPaper('letter', 'landscape');

            return $pdf->stream("$title.pdf");
        } else {
            $this->not_found();
        }
    }

    /**
     * user_form_print
     */
    public function user_form_print(Request $request)
    {
        $id = $request->user_form_id;
        $user_form = UserForm::find($id);

        if ($user_form) {
            $this->check_company($user_form);

            $userFormController = new UserFormController($request);
            $data = $userFormController->data($request, true);

            $title = $this->user->fname . " " . $this->user->lname . " - " . $user_form->form->name;
            $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);

            // Ajouter la date au nom du fichier
            $date = $user_form->completed_date ?? date('Y-m-d');
            // Formater la date pour le nom de fichier (YYYY-MM-DD)
            if ($date) {
                $dateFormatted = date('Y-m-d', strtotime($date));
                $filename = $title . " - " . $dateFormatted;
            } else {
                $filename = $title . " - " . date('Y-m-d');
            }

            $data['title'] = $title;

            $pdf = Pdf::loadView('pdf.user-form-print', $data);

            return $pdf->stream("$filename.pdf");
        } else {
            $this->not_found();
        }
    }

    /**
     * pdf_to_images
     */
    /*public static function pdf_to_images($pdf_path, $files_path)
    {
        $pdf_file = Storage::path($pdf_path);

        $imagick = new Imagick();

        // Définir une haute résolution avant de charger le fichier PDF
        $imagick->setResolution(150, 150);
        $imagick->readImage($pdf_file);
        $pageCount = $imagick->getNumberImages();
        $images = [];
        foreach ($imagick as $i => $page) {
            // Définir le format et la qualité de l'image sans redimensionner
            $page->setImageFormat('jpg');
            $page->setImageCompression(Imagick::COMPRESSION_JPEG);
            $page->setImageCompressionQuality(100);

            $imageName = str_pad(($i + 1), 2, "0", STR_PAD_LEFT) . '.jpg';
            $imagePath = $files_path . $imageName;

            // Sauvegarder l'image dans le chemin spécifié
            $page->writeImage(Storage::path($imagePath));
            // Ajouter le chemin de l'image au tableau
            $images[$imageName] = $imagePath;

            // Définir les permissions du fichier créé (note : le chemin doit être absolu)
            chmod(Storage::path($imagePath), 0775);
        }

        $imagick->clear();
        $imagick->destroy();

        return $images;
    }*/

    public static function pdf_to_images(string $pdf_path, string $files_path)
    {
        // Chemin absolu du dossier cible
        $absoluteFolderPath = Storage::path($files_path);

        // Créer le dossier si inexistant et appliquer les permissions
        if (!file_exists($absoluteFolderPath)) {
            mkdir($absoluteFolderPath, 0775, true);
        } else {
            chmod($absoluteFolderPath, 0775);
        }

        $pdf_file = Storage::path($pdf_path);
        $imagick = new Imagick();
        $imagick->setResolution(150, 150);
        $imagick->readImage($pdf_file);
        $pageCount = $imagick->getNumberImages();
        $imagick->clear();
        $imagick->destroy();

        $images = [];

        for ($i = 0; $i < $pageCount; $i++) {
            $imageName = str_pad(($i + 1), 2, "0", STR_PAD_LEFT) . '.jpg';
            $imagePath = $files_path . $imageName;                    // chemin relatif
            $absoluteImagePath = $absoluteFolderPath . $imageName;   // chemin absolu

            // Dispatch du job pour chaque page
            ConvertPdfPage::dispatch($pdf_file, $absoluteImagePath, $i);

            // Ajouter le chemin relatif pour référence
            $images[$imageName] = $imagePath;
        }

        return $images;
    }



    /**
     * fill_pdf
     */
    public static function fill_pdf($pdf_file)
    {
        $pdf_file = Storage::path($pdf_file);

        $pdftk = new Pdftk($pdf_file);

        $result = $pdftk->fillForm([])->flatten()->saveAs($pdf_file);
        if (!$result) {
            dd($pdftk->getError());
        }

        return $pdf_file;
    }

    /**
     * get_trainer
     */
    protected function get_trainer($user_training)
    {
        $assigned_trainings = $user_training->assigned_trainings;
        $training = $user_training->training;

        $trainer = false;
        $trainer_title = false;
        $trainer_name = '';
        foreach ($assigned_trainings as $assigned_training) {
            if ($assigned_training->trainer_id) {
                $trainer = $assigned_training->trainer;
                $trainer_name = trim(($trainer->lname ?? '') . ' ' . ($trainer->fname ?? ''));
            }
        }
        if (!$trainer_name) {
            $trainer = Trainer::where('company_id', $this->company->id)->where('lname', $training->platform->type ?? '')->first();
            $trainer_name = trim(($trainer->lname ?? '') . ' ' . ($trainer->fname ?? ''));
        }
        if ($trainer) {
            if ($trainer->user_id) {
                $trainer_title = $trainer->user->role_user->role->name ?? false;
            }
        }

        $trainer_title = $trainer_title ?: 'trainer';

        return ['trainer_name' => $trainer_name, 'trainer_title' => $trainer_title];
    }
}
