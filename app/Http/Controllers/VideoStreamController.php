<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VideoStreamController extends Controller
{
    /**
     * Servir un fichier vidéo depuis /storage/ avec protection anti-téléchargement.
     * 
     * Bloque l'accès si :
     * - La requête n'a pas de Referer du même site (lien copié dans un autre onglet)
     * - La requête vient d'un site externe
     * - L'utilisateur utilise curl/wget sans referer
     * 
     * Autorise si :
     * - La requête vient d'un lecteur vidéo HTML5 (Sec-Fetch-Dest: video/audio)
     * - La requête a un Referer du même site
     */
    public function serve(Request $request, string $path)
    {
        // Construire le chemin réel du fichier
        $fullPath = public_path('storage/' . $path);

        // Vérifier que le fichier existe
        if (!file_exists($fullPath)) {
            abort(404);
        }

        // Vérifier l'accès
        if (!$this->isAllowed($request)) {
            return response(
                'Accès direct non autorisé. Les vidéos sont accessibles uniquement depuis la plateforme de formation.',
                403,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );
        }

        // Servir le fichier avec headers anti-téléchargement
        return $this->streamVideo($request, $fullPath);
    }

    /**
     * Vérifier si la requête est autorisée
     */
    protected function isAllowed(Request $request): bool
    {
        $referer = $request->header('Referer', '');
        $secFetchDest = $request->header('Sec-Fetch-Dest', '');
        $secFetchMode = $request->header('Sec-Fetch-Mode', '');

        // Toujours autoriser les requêtes de streaming vidéo (lecteur HTML5)
        if (in_array($secFetchDest, ['video', 'audio'])) {
            return true;
        }

        // Autoriser les requêtes empty/cors (XHR, fetch pour streaming)
        if ($secFetchDest === 'empty' && !empty($referer)) {
            return $this->isRefererValid($request, $referer);
        }

        // Navigation directe (document) = quelqu'un ouvre le lien dans un onglet
        if ($secFetchDest === 'document' || $secFetchMode === 'navigate') {
            // Bloquer si pas de referer
            if (empty($referer)) {
                return false;
            }
            // Bloquer si referer externe
            return $this->isRefererValid($request, $referer);
        }

        // Pas de headers Sec-Fetch (vieux navigateur ou outil comme curl/wget)
        if (empty($secFetchDest)) {
            // Si pas de referer → bloquer
            if (empty($referer)) {
                return false;
            }
            return $this->isRefererValid($request, $referer);
        }

        // Par défaut, autoriser si referer valide
        if (!empty($referer)) {
            return $this->isRefererValid($request, $referer);
        }

        return false;
    }

    /**
     * Vérifier que le Referer vient du même site
     */
    protected function isRefererValid(Request $request, string $referer): bool
    {
        $host = $request->getHost();
        $appUrl = config('app.url', '');

        // Vérifier que le referer contient le même host
        if (str_contains($referer, $host)) {
            return true;
        }

        // Vérifier avec l'APP_URL configuré
        if (!empty($appUrl) && str_contains($referer, parse_url($appUrl, PHP_URL_HOST) ?? '')) {
            return true;
        }

        // Autoriser localhost en dev
        if (str_contains($referer, 'localhost') || str_contains($referer, '127.0.0.1')) {
            return true;
        }

        return false;
    }

    /**
     * Servir la vidéo en streaming avec support des Range Requests
     */
    protected function streamVideo(Request $request, string $fullPath): BinaryFileResponse|StreamedResponse
    {
        $fileSize = filesize($fullPath);
        $mimeType = $this->getVideoMimeType($fullPath);

        // Headers communs anti-téléchargement
        $headers = [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ];

        // Gérer les Range Requests (nécessaire pour le streaming vidéo HTML5)
        $range = $request->header('Range');
        if ($range && preg_match('/bytes=(\d+)-(\d*)/', $range, $matches)) {
            $start = intval($matches[1]);
            $end = !empty($matches[2]) ? intval($matches[2]) : $fileSize - 1;
            $length = $end - $start + 1;

            return response()->stream(function () use ($fullPath, $start, $length) {
                $handle = fopen($fullPath, 'rb');
                fseek($handle, $start);
                $remaining = $length;
                $bufferSize = 8192;

                while ($remaining > 0 && !feof($handle)) {
                    $read = min($bufferSize, $remaining);
                    echo fread($handle, $read);
                    $remaining -= $read;
                    flush();
                }

                fclose($handle);
            }, 206, array_merge($headers, [
                'Content-Length' => $length,
                'Content-Range' => "bytes $start-$end/$fileSize",
            ]));
        }

        // Requête complète
        $headers['Content-Length'] = $fileSize;
        return response()->file($fullPath, $headers);
    }

    /**
     * Obtenir le type MIME d'un fichier vidéo
     */
    protected function getVideoMimeType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'mkv' => 'video/x-matroska',
            'flv' => 'video/x-flv',
            'wmv' => 'video/x-ms-wmv',
            default => 'video/mp4',
        };
    }
}
