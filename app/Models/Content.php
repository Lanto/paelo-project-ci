<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class Content extends Model
{
    use HasFactory;

    protected $table = 'contents';

    protected $fillable = [
        'name',
        'prefix',
        'department_id',
        'subdepartment_id',
        'work_id',
        'equipement_id',
        'details',
        'content_type',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'qr_code_path',
        'qr_code_url',
        'background_image_path',
        'company_id',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // Pas de casts nécessaires pour le moment
    ];

    /**
     * Content types constants
     */
    const TYPE_PDF = 'pdf';
    const TYPE_VIDEO = 'video';

    /**
     * Get available content types
     */
    public static function getContentTypes(): array
    {
        return [
            self::TYPE_PDF => 'PDF',
            self::TYPE_VIDEO => 'Vidéo',
        ];
    }

    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }

    /**
     * Get the creator
     * 
     * @return User Object
     */
    public function creator(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'created_by')->withDefault();
    }

    /**
     * Get the updater
     * 
     * @return User Object
     */
    public function updater(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'updated_by')->withDefault();
    }

    /**
     * Get the department
     * 
     * @return Department Object
     */
    public function department(): HasOne
    {
        return $this->hasOne(Department::class, 'id', 'department_id')->withDefault();
    }

    /**
     * Get the subdepartment
     * 
     * @return Subdepartment Object
     */
    public function subdepartment(): HasOne
    {
        return $this->hasOne(Subdepartment::class, 'id', 'subdepartment_id')->withDefault();
    }

    /**
     * Get the work
     * 
     * @return Work Object
     */
    public function work(): HasOne
    {
        return $this->hasOne(Work::class, 'id', 'work_id')->withDefault();
    }

    /**
     * Get the equipement
     * 
     * @return Equipement Object
     */
    public function equipement(): HasOne
    {
        return $this->hasOne(Equipement::class, 'id', 'equipement_id')->withDefault();
    }

    /**
     * Scope for company contents
     */
    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope for content type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('content_type', $type);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        if (!$this->file_size) {
            return null;
        }

        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get content URL if it's a file
     */
    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    /**
     * Generate QR code for the content with public file link
     */
    public function generateQrCode($locale = 'fr')
    {
        // Détecter automatiquement l'URL à utiliser
        $publicFileUrl = $this->getPublicFileUrl($locale);
        
        // Créer le QR code avec le lien public vers le fichier
        $qrCode = new QrCode(
            data: $publicFileUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255)
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        return $result;
    }

    /**
     * Get the public file URL for QR code
     */
    private function getPublicFileUrl($locale = 'fr')
    {
        // Si on est en production, utiliser l'URL configurée
        if (config('app.env') === 'production') {
            return route('content.public.file', [$locale, $this->id]);
        }
        
        // En développement, essayer plusieurs options
        $baseUrl = config('app.url');
        
        // Si l'URL configurée contient localhost, essayer de la remplacer par l'IP locale
        if (str_contains($baseUrl, 'localhost')) {
            // Essayer de détecter l'IP locale
            $localIP = $this->detectLocalIP();
            if ($localIP) {
                $baseUrl = str_replace('localhost', $localIP, $baseUrl);
            }
        }
        
        // Ajouter le port 8000 si ce n'est pas déjà présent
        if (!str_contains($baseUrl, ':8000') && !str_contains($baseUrl, ':80') && !str_contains($baseUrl, ':443')) {
            $baseUrl = str_replace('http://', 'http://', $baseUrl);
            $baseUrl = str_replace('https://', 'https://', $baseUrl);
            if (str_ends_with($baseUrl, '/')) {
                $baseUrl = rtrim($baseUrl, '/');
            }
            $baseUrl .= ':8000';
        }
        
        return $baseUrl . '/fr/public/content/' . $this->id . '/file';
    }

    /**
     * Detect local IP address
     */
    private function detectLocalIP()
    {
        // Essayer plusieurs méthodes pour détecter l'IP locale
        $methods = [
            function() { return gethostbyname(gethostname()); },
            function() { 
                $ip = shell_exec('ipconfig | findstr "IPv4" | findstr "192.168"');
                if ($ip) {
                    preg_match('/192\.168\.\d+\.\d+/', $ip, $matches);
                    return $matches[0] ?? null;
                }
                return null;
            },
            function() { 
                $ip = shell_exec('ipconfig | findstr "IPv4" | findstr "10."');
                if ($ip) {
                    preg_match('/10\.\d+\.\d+\.\d+/', $ip, $matches);
                    return $matches[0] ?? null;
                }
                return null;
            }
        ];
        
        foreach ($methods as $method) {
            try {
                $ip = $method();
                if ($ip && $ip !== '127.0.0.1' && $ip !== '::1') {
                    return $ip;
                }
            } catch (Exception $e) {
                continue;
            }
        }
        
        return null;
    }

    /**
     * Get QR code URL
     */
    public function getQrCodeUrl(): ?string
    {
        return $this->qr_code_url ? Storage::url($this->qr_code_url) : null;
    }

    /**
     * Save QR code to file
     */
    public function saveQrCodeToFile($locale = 'fr'): string
    {
        $qrCodeResult = $this->generateQrCode($locale);
        
        // Créer le nom du fichier QR code
        $filename = 'content_' . $this->id . '_qr.png';
        $qrCodePath = 'qr-codes/' . $filename;
        
        // Sauvegarder le fichier QR code
        $qrCodeResult->saveToFile(Storage::disk('public')->path($qrCodePath));
        
        // Mettre à jour les champs QR code
        $this->qr_code_path = $qrCodePath;
        $this->qr_code_url = $qrCodePath;
        $this->save();
        
        return $qrCodePath;
    }
}
