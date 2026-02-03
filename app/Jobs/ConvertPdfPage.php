<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Imagick;
use Illuminate\Support\Facades\Storage;

class ConvertPdfPage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $pdfPath;
    public string $outputPath;
    public int $pageIndex;

    public function __construct(string $pdfPath, string $outputPath, int $pageIndex)
    {
        $this->pdfPath = $pdfPath;
        $this->outputPath = $outputPath;
        $this->pageIndex = $pageIndex;
    }

    public function handle()
    {
        set_time_limit(60); // éviter timeout sur une page

        if (file_exists(Storage::path($this->pdfPath)) || file_exists($this->pdfPath))
        {
            $imagick = new Imagick();
            $imagick->setResolution(150, 150);
            $imagick->readImage($this->pdfPath . '[' . $this->pageIndex . ']');

            // Fond blanc pour éviter le noir
            $imagick->setImageBackgroundColor('white');
            $imagick = $imagick->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);

            $imagick->setImageFormat('jpg');
            $imagick->setImageCompression(Imagick::COMPRESSION_JPEG);
            $imagick->setImageCompressionQuality(100);

            // Vérifier que le dossier existe
            $dir = dirname($this->outputPath);
            if (!file_exists($dir)) {
                mkdir($dir, 0775, true);
            } else {
                chmod($dir, 0775);
            }

            // Sauvegarder l'image
            $imagick->writeImage($this->outputPath);

            // Appliquer les permissions
            chmod($this->outputPath, 0775);

            $imagick->clear();
            $imagick->destroy();
        }
    }
}
