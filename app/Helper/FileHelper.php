<?php

namespace App\Helper;

class FileHelper
{
    /**
     * Détecte le type de fichier à partir de son chemin ou URL
     * 
     * @param string $filePath Le chemin ou URL du fichier
     * @return string|null Le type détecté ('image', 'video', 'pdf') ou null
     */
    public static function detectFileType($filePath)
    {
        if (empty($filePath)) {
            return null;
        }
        
        // Si c'est une URL complète, extraire le chemin
        $path = $filePath;
        if (filter_var($filePath, FILTER_VALIDATE_URL)) {
            $parsedUrl = parse_url($filePath);
            $path = $parsedUrl['path'] ?? $filePath;
        }
        
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        
        // Images
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
        if (in_array($extension, $imageExtensions)) {
            return 'image';
        }
        
        // Vidéos
        $videoExtensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'm3u8', 'ts', '3gp', 'webm'];
        if (in_array($extension, $videoExtensions)) {
            return 'video';
        }
        
        // PDF
        if ($extension === 'pdf') {
            return 'pdf';
        }
        
        return null;
    }
}


