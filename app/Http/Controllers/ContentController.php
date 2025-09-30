<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\Work;
use App\Models\Equipement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ContentController extends Controller
{
    /**
     * Display QR codes view with colored borders.
     */
    public function qrCodes(Request $request, $locale): View
    {
        $query = Content::forCompany($this->company->id)
            ->with(['department', 'subdepartment', 'work', 'equipement', 'creator', 'updater']);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('prefix', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%");
            });
        }

        if ($request->filled('content_type')) {
            $query->ofType($request->content_type);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $contents = $query->orderBy('created_at', 'desc')->paginate(12);

        $data = [
            'contents' => $contents,
            'content_types' => Content::getContentTypes(),
            'departments' => Department::where('company_id', $this->company->id)->get(),
            'filters' => $request->only(['search', 'content_type', 'department_id'])
        ];

        return view('content.qr-codes', $data);
    }

    /**
     * Display a listing of the contents.
     */
    public function index(Request $request, $locale): View
    {
        $query = Content::forCompany($this->company->id)
            ->with(['department', 'subdepartment', 'work', 'equipement', 'creator', 'updater']);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('prefix', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%");
            });
        }

        if ($request->filled('content_type')) {
            $query->ofType($request->content_type);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }


        $contents = $query->orderBy('created_at', 'desc')->paginate(20);

        $data = [
            'contents' => $contents,
            'content_types' => Content::getContentTypes(),
            'departments' => Department::where('company_id', $this->company->id)->get(),
            'filters' => $request->only(['search', 'content_type', 'department_id'])
        ];

        return view('content.index', $data);
    }

    /**
     * Show the form for selecting content type (PDF or Video).
     */
    public function selectType($locale): View
    {
        return view('content.select-type');
    }

    /**
     * Show the form for creating a new content.
     */
    public function create($locale, $type): View
    {
        if (!in_array($type, ['pdf', 'video'])) {
            abort(404);
        }

        $data = [
            'content_type' => $type,
            'content_types' => Content::getContentTypes(),
            'departments' => Department::where('company_id', $this->company->id)->get(),
            'subdepartments' => Subdepartment::where('company_id', $this->company->id)->get(),
            'works' => Work::where('company_id', $this->company->id)->get(),
            'equipements' => Equipement::where('company_id', $this->company->id)->get(),
        ];

        return view('content.create', $data);
    }

    /**
     * Store a newly created content in storage.
     */
    public function store(Request $request, $locale, $type): RedirectResponse
    {
        if (!in_array($type, ['pdf', 'video'])) {
            abort(404);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:50',
            'department_id' => 'nullable|exists:departments,id',
            'subdepartment_id' => 'nullable|exists:subdepartments,id',
            'work_id' => 'nullable|exists:works,id',
            'equipement_id' => 'nullable|exists:equipements,id',
            'details' => 'nullable|string',
            'file' => 'required|file|max:102400', // 100MB max
            'background_image' => 'nullable|image|max:5120', // 5MB max
        ]);

        try {
            $content = new Content();
            $content->fill($validatedData);
            $content->content_type = $type;
            $content->company_id = $this->company->id;
            $content->created_by = Auth::id();

            // Gestion du fichier uploadé
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                
                // Validation spécifique selon le type
                if ($type === 'pdf' && $file->getMimeType() !== 'application/pdf') {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('content.invalid_file_type_pdf'));
                }
                
                if ($type === 'video' && !str_starts_with($file->getMimeType(), 'video/')) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('content.invalid_file_type_video'));
                }

                $path = $file->store('contents', 'public');
                
                $content->file_path = $path;
                $content->file_name = $file->getClientOriginalName();
                $content->file_size = $file->getSize();
                $content->mime_type = $file->getMimeType();
            }

            // Gestion de l'image de fond uploadée
            if ($request->hasFile('background_image')) {
                $backgroundImage = $request->file('background_image');
                $backgroundPath = $backgroundImage->store('background-images', 'public');
                $content->background_image_path = $backgroundPath;
            }

            $content->save();

            // Générer le QR code après la sauvegarde
            try {
                $content->saveQrCodeToFile($locale);
            } catch (\Exception $e) {
                Log::warning("Error generating QR code for content {$content->id}: " . $e->getMessage());
            }

            Log::info('Content created successfully', ['content_id' => $content->id, 'user_id' => Auth::id()]);

            return redirect()->route('content.index', $locale)
                ->with('success', __('content.created_successfully'));

        } catch (\Exception $e) {
            Log::error('Error creating content', ['error' => $e->getMessage(), 'user_id' => Auth::id()]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', __('content.error_creating'));
        }
    }

    /**
     * Display the specified content.
     */
    public function show($locale, Content $content): View
    {
        // Vérifier que le contenu appartient à la compagnie
        if ($content->company_id !== $this->company->id) {
            abort(403);
        }

        $content->load(['department', 'subdepartment', 'work', 'equipement', 'creator', 'updater']);

        return view('content.show', compact('content'));
    }

    /**
     * Show the form for editing the specified content.
     */
    public function edit($locale, Content $content): View
    {
        // Vérifier que le contenu appartient à la compagnie
        if ($content->company_id !== $this->company->id) {
            abort(403);
        }

        $data = [
            'content' => $content,
            'content_types' => Content::getContentTypes(),
            'departments' => Department::where('company_id', $this->company->id)->get(),
            'subdepartments' => Subdepartment::where('company_id', $this->company->id)->get(),
            'works' => Work::where('company_id', $this->company->id)->get(),
            'equipements' => Equipement::where('company_id', $this->company->id)->get(),
        ];

        return view('content.edit', $data);
    }

    /**
     * Update the specified content in storage.
     */
    public function update(Request $request, $locale, Content $content): RedirectResponse
    {
        // Vérifier que le contenu appartient à la compagnie
        if ($content->company_id !== $this->company->id) {
            abort(403);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:50',
            'department_id' => 'nullable|exists:departments,id',
            'subdepartment_id' => 'nullable|exists:subdepartments,id',
            'work_id' => 'nullable|exists:works,id',
            'equipement_id' => 'nullable|exists:equipements,id',
            'details' => 'nullable|string',
            'file' => 'nullable|file|max:102400', // 100MB max
            'remove_file' => 'boolean'
        ]);

        try {
            $content->fill($validatedData);
            $content->updated_by = Auth::id();

            // Supprimer le fichier existant si demandé
            if ($request->boolean('remove_file') && $content->file_path) {
                Storage::disk('public')->delete($content->file_path);
                $content->file_path = null;
                $content->file_name = null;
                $content->file_size = null;
                $content->mime_type = null;
            }

            // Gestion du nouveau fichier uploadé
            if ($request->hasFile('file')) {
                // Supprimer l'ancien fichier s'il existe
                if ($content->file_path) {
                    Storage::disk('public')->delete($content->file_path);
                }

                $file = $request->file('file');
                
                // Validation spécifique selon le type
                if ($content->content_type === 'pdf' && $file->getMimeType() !== 'application/pdf') {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('content.invalid_file_type_pdf'));
                }
                
                if ($content->content_type === 'video' && !str_starts_with($file->getMimeType(), 'video/')) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('content.invalid_file_type_video'));
                }

                $path = $file->store('contents', 'public');
                
                $content->file_path = $path;
                $content->file_name = $file->getClientOriginalName();
                $content->file_size = $file->getSize();
                $content->mime_type = $file->getMimeType();
            }

            $content->save();

            // Régénérer le QR code après la mise à jour
            try {
                $content->saveQrCodeToFile($locale);
            } catch (\Exception $e) {
                Log::warning("Error regenerating QR code for content {$content->id}: " . $e->getMessage());
            }

            Log::info('Content updated successfully', ['content_id' => $content->id, 'user_id' => Auth::id()]);

            return redirect()->route('content.index', $locale)
                ->with('success', __('content.updated_successfully'));

        } catch (\Exception $e) {
            Log::error('Error updating content', ['error' => $e->getMessage(), 'content_id' => $content->id, 'user_id' => Auth::id()]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', __('content.error_updating'));
        }
    }

    /**
     * Remove the specified content from storage.
     */
    public function destroy($locale, Content $content): RedirectResponse
    {
        // Vérifier que le contenu appartient à la compagnie
        if ($content->company_id !== $this->company->id) {
            abort(403);
        }

        try {
            // Supprimer le fichier associé s'il existe
            if ($content->file_path) {
                Storage::disk('public')->delete($content->file_path);
            }

            $contentId = $content->id;
            $content->delete();

            Log::info('Content deleted successfully', ['content_id' => $contentId, 'user_id' => Auth::id()]);

            return redirect()->route('content.index', $locale)
                ->with('success', __('content.deleted_successfully'));

        } catch (\Exception $e) {
            Log::error('Error deleting content', ['error' => $e->getMessage(), 'content_id' => $content->id, 'user_id' => Auth::id()]);
            
            return redirect()->back()
                ->with('error', __('content.error_deleting'));
        }
    }


    /**
     * Public access to content file (for QR code access without authentication)
     */
    public function publicFileAccess($locale, Content $content, Request $request)
    {
        // Vérifier le token d'accès
        $token = $request->query('token');
        if (!$token || $token !== $content->access_token) {
            abort(403, 'Access denied. Invalid or missing token.');
        }

        // Vérifier que le fichier existe
        if (!$content->file_path || !Storage::disk('public')->exists($content->file_path)) {
            abort(404, 'File not found');
        }

        // Log de l'accès pour statistiques
        Log::info('Public file access via QR code', [
            'content_id' => $content->id,
            'content_name' => $content->name,
            'content_type' => $content->content_type,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'locale' => $locale
        ]);

        // Retourner le fichier directement
        return Storage::disk('public')->response($content->file_path, $content->file_name);
    }

    /**
     * Download the content QR code.
     */
    public function downloadQrCode($locale, Content $content)
    {
        // Vérifier que le contenu appartient à la compagnie
        if ($content->company_id !== $this->company->id) {
            abort(403);
        }

        if (!$content->qr_code_path || !Storage::disk('public')->exists($content->qr_code_path)) {
            return redirect()->back()->with('error', __('content.qr_code_not_found'));
        }

        $filename = 'qr_code_' . $content->name . '_' . $content->id . '.png';
        return Storage::disk('public')->download($content->qr_code_path, $filename);
    }

    /**
     * Download the content file.
     */
    public function downloadFile($locale, Content $content)
    {
        // Vérifier que le contenu appartient à la compagnie
        if ($content->company_id !== $this->company->id) {
            abort(403);
        }

        if (!$content->file_path || !Storage::disk('public')->exists($content->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->download($content->file_path, $content->file_name);
    }
}
