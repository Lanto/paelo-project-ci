<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CaptchaController extends Controller
{
    public function generate()
    {
        // Générer un code aléatoire
        $code = $this->generateRandomCode();
        
        // Stocker le code en session
        Session::put('captcha_code', $code);
        
        // Créer l'image CAPTCHA
        $image = $this->createCaptchaImage($code);
        
        // Retourner l'image
        return response($image)->header('Content-Type', 'image/png');
    }
    
    private function generateRandomCode($length = 5)
    {
        $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $code;
    }
    
    private function createCaptchaImage($code)
    {
        $width = 160;
        $height = 46;
        
        // Créer l'image
        $image = imagecreate($width, $height);
        
        // Couleurs
        $background = imagecolorallocate($image, 236, 242, 244); // Fond gris clair
        $text_color = imagecolorallocate($image, 44, 62, 80); // Texte sombre
        $line_color = imagecolorallocate($image, 200, 200, 200); // Lignes grises
        
        // Ajouter des lignes de bruit
        for ($i = 0; $i < 6; $i++) {
            imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $line_color);
        }
        
        // Ajouter des points de bruit
        for ($i = 0; $i < 50; $i++) {
            imagesetpixel($image, rand(0, $width), rand(0, $height), $line_color);
        }
        
        // Ajouter le texte
        $font_size = 5;
        $x = ($width - strlen($code) * imagefontwidth($font_size)) / 2;
        $y = ($height - imagefontheight($font_size)) / 2;
        
        imagestring($image, $font_size, $x, $y, $code, $text_color);
        
        // Générer l'image PNG
        ob_start();
        imagepng($image);
        $image_data = ob_get_contents();
        ob_end_clean();
        
        // Libérer la mémoire
        imagedestroy($image);
        
        return $image_data;
    }
    
    public static function validate($input)
    {
        $session_code = Session::get('captcha_code');
        return $session_code && strtoupper($input) === strtoupper($session_code);
    }
}
