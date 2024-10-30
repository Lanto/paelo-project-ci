<?php

namespace App\Http\Controllers;

use App\Models\UserTraining;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Imagick;

class PDFController extends Controller
{
    /**
     * user_training_attestation
     */
    public function user_training_attestation(Request $request)
    {
        $data = [];

        $id = $request->id;
        $user_training = UserTraining::find($id);

        if ($user_training) 
        {
            $this->check_company($user_training);

            $title = $this->user->fname . " " . $this->user->lname . " - " . $user_training->training->name;
            $title = preg_replace('/[^A-Za-z0-9 -]/', '', $title);

            $data['user_training'] = $user_training;
            $data['training'] = $user_training->training;
            $data['title'] = $title;

            $pdf = Pdf::loadView('pdf.user-training-attestation', $data);
            $pdf->setPaper('letter', 'landscape');
            
            return $pdf->stream("$title.pdf");
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * pdf_to_images
     */
    public static function pdf_to_images($pdf_path, $files_path)
    {
        $pdf_file = Storage::path($pdf_path);

        $imagick = new Imagick();
        $imagick->readImage($pdf_file);

        $images = [];
        foreach ($imagick as $i => $page) 
        {
            $page->setResolution(300, 300);

            $width = $page->getImageWidth();
            $height = $page->getImageHeight();

            $page->setImageFormat('jpg');
            $page->setImageCompressionQuality(100);

            $width = $page->getImageWidth();
            $height = $page->getImageHeight();
            $page->resizeImage($width, $height, Imagick::FILTER_LANCZOS, 1);
            $page->setImageCompression(Imagick::COMPRESSION_JPEG);


            $imageName = 'page-' . ($i + 1) . '.jpg';
            $imagePath = $files_path . $imageName;

            $page->writeImage(Storage::path($imagePath));
            // Storage::put($imagePath, $page);

            $images[$imageName] = $imagePath;
        }

        $imagick->clear();
        $imagick->destroy();

        return $images;
    }
}
