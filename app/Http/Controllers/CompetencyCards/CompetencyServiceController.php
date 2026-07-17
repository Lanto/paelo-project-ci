<?php

namespace App\Http\Controllers\CompetencyCards;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\TrainingService;
use Illuminate\Http\Request;

class CompetencyServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $competencies = Competency::where('company_id', $this->company->id)->get();
        return view('management.competency_cards.competency_service', compact('competencies', 'services'));
    }


    public function list(Request $request)
    {
        $servicesQuery = TrainingService::with('competencies')
            ->where('company_id', $this->company->id);

        if ($request->filled('service_name')) {
            $servicesQuery->where('name', 'like', '%' . $request->input('service_name') . '%');
        }

        if ($request->filled('competency')) {
            $servicesQuery->whereHas('competencies', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('competency') . '%');
            });
        }

        $sortBy = $request->input('sort_by', 'service_name');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['service_name', 'competency'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'service_name';
        }

        if ($sortBy === 'competency') {
            $servicesQuery->orderBy(
                Competency::select('name')->whereColumn('competency.id', 'training_services.competency_id')->limit(1),
                $sortDir
            );
        } else {
            $servicesQuery->orderBy('name', $sortDir);
        }

        $services = $servicesQuery->get();

        $allServices = TrainingService::where('company_id', $this->company->id)->get();

        $competencies = Competency::where('company_id', $this->company->id)->get();

        $otherServices = TrainingService::where('company_id', '!=', $this->company->id)
            ->with('competencies')
            ->get();

        return view('management.competency_cards.competency_service_list',
            compact('services', 'allServices', 'competencies', 'otherServices'));
    }

    /**

     * Show the form for creating a new resource.

     */

    public function create($locale)
    {
        //var_dump('create'); die();

        //Get all competencies to populate the select dropdown

        $services = TrainingService::where('company_id', $this->company->id)->get();
        $competencies = Competency::where('company_id', $this->company->id)->get();


        return view('management.competency_cards.competency_service', compact('competencies', 'services'));
    }


    /**
 
     * Store a newly created resource in storage.
 
     */

    public function store($locale, Request $request)

    {
        $request->validate([
            'competence' => 'required|exists:competency,id',
            'existingService' => 'nullable|exists:training_services,id',
            'newService' => 'nullable|string|max:255',
            'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
        ], [
            'competence.required' => __('users.please_select_competency'),
            'competence.exists' => __('users.invalid_competency'),
            'existingService.exists' => __('users.invalid_service'),
            'newService.string' => __('users.service_must_be_text'),
            'newService.max' => __('users.service_name_too_long'),
            'coursePlan.mimes' => __('users.invalid_file_type'),
            'coursePlan.max' => __('users.file_too_large'),
        ]);

        try {
            // Check if at least one service field is filled
            if (!$request->filled('newService') && !$request->filled('existingService')) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['existingService' => __('users.select_or_enter_service')]);
            }

            // Check if both service fields are filled
            if ($request->filled('newService') && $request->filled('existingService')) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['existingService' => __('users.cannot_use_both_services')]);
            }

            $trainingService = new TrainingService();

            if ($request->filled('newService')) {
                $trainingService->name = trim($request->input('newService'));
            } else {
                $existingService = TrainingService::findOrFail($request->input('existingService'));
                $trainingService->name = $existingService->name;
            }

            $trainingService->competency_id = $request->input('competence');
            $trainingService->company_id = $this->company->id;

            if ($request->hasFile('coursePlan')) {
                $file = $request->file('coursePlan');
                $fileExtension = $file->getClientOriginalExtension();
                $filePath = '';

                switch ($fileExtension) {
                    case 'pdf':
                        $filePath = $file->store('course-plans/pdfs', 'public');
                        break;
                    case 'docx':
                        $filePath = $file->store('course-plans/docx', 'public');
                        break;
                    case 'jpg':
                    case 'jpeg':
                    case 'png':
                        $filePath = $file->store('course-plans/images', 'public');
                        break;
                    default:
                        throw new \Exception(__('users.invalid_file_type'));
                }

                if (!$filePath) {
                    throw new \Exception(__('users.file_upload_failed'));
                }

                $trainingService->curriculum = $filePath;
            }

            $trainingService->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => __('users.service_created_successfully'),
                    'data' => $trainingService
                ]);
            }

            return redirect()->route('competencyservice.list', $locale)
                ->with('success', __('users.service_created_successfully'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => __('users.service_creation_failed') . ': ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => __('users.service_creation_failed') . ': ' . $e->getMessage()]);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, string $id)
    {
        $competencies = Competency::where('company_id', $this->company->id)->get();
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $trainingService = TrainingService::where('id', $id)
            ->where('company_id', $this->company->id)
            ->firstOrFail();
        return view('management.competency_cards.competency_service', compact('trainingService', 'competencies', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, string $id)
    {
        $request->validate([
            'competence' => 'required|exists:competency,id',
            'existingService' => 'nullable|exists:training_services,id',
            'newService' => 'nullable|string|max:255',
            'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
        ], [
            'competence.required' => __('users.please_select_competency'),
            'competence.exists' => __('users.invalid_competency'),
            'existingService.exists' => __('users.invalid_service'),
            'newService.string' => __('users.service_must_be_text'),
            'newService.max' => __('users.service_name_too_long'),
            'coursePlan.mimes' => __('users.invalid_file_type'),
            'coursePlan.max' => __('users.file_too_large'),
        ]);

        try {
            // Check if at least one service field is filled
            if (!$request->filled('newService') && !$request->filled('existingService')) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['existingService' => __('users.select_or_enter_service')]);
            }

            // Check if both service fields are filled
            if ($request->filled('newService') && $request->filled('existingService')) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['existingService' => __('users.cannot_use_both_services')]);
            }

            $trainingService = TrainingService::where('id', $id)
                ->where('company_id', $this->company->id)
                ->firstOrFail();

            if ($request->filled('newService')) {
                $trainingService->name = trim($request->input('newService'));
            } else {
                $existingService = TrainingService::where('id', $request->input('existingService'))
                    ->where('company_id', $this->company->id)
                    ->firstOrFail();
                $trainingService->name = $existingService->name;
            }

            $trainingService->competency_id = $request->input('competence');
            $trainingService->company_id = $this->company->id;

            if ($request->hasFile('coursePlan')) {
                $file = $request->file('coursePlan');
                $fileExtension = $file->getClientOriginalExtension();
                $filePath = '';

                switch ($fileExtension) {
                    case 'pdf':
                        $filePath = $file->store('course-plans/pdfs', 'public');
                        break;
                    case 'docx':
                        $filePath = $file->store('course-plans/docx', 'public');
                        break;
                    case 'jpg':
                    case 'jpeg':
                    case 'png':
                        $filePath = $file->store('course-plans/images', 'public');
                        break;
                    default:
                        throw new \Exception(__('users.invalid_file_type'));
                }

                if (!$filePath) {
                    throw new \Exception(__('users.file_upload_failed'));
                }

                $trainingService->curriculum = $filePath;
            }

            $trainingService->save();

            return redirect()->route('competencyservice.list', $locale)
                ->with('success', __('users.service_updated_successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => __('users.service_update_failed') . ': ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $services = TrainingService::findOrFail($id);
        $services->delete();

        return redirect()->route('competencyservice.list', $locale)->with('success', 'Company deleted successfully.');
    }

    /**
     * Download the course plan file.
     *
     * @param string $locale
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function download($locale, $filename, $id = false)
    {
        // Handle backward compatibility: if $id is false, use $filename as ID
        $serviceId = $id === false ? $filename : $id;

        $service = TrainingService::findOrFail($serviceId);

        if (!$service->curriculum) {
            return redirect()->back()->with('error', 'File not found');
        }

        $path = storage_path('app/public/' . $service->curriculum);

        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'File not found');
        }

        $extension = pathinfo($service->curriculum, PATHINFO_EXTENSION);

        if (in_array(strtolower($extension), ['pdf', 'docx'])) {
            return response()->download($path, basename($service->curriculum));
        }

        if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png'])) {
            return response()->file($path);
        }

        return response()->download($path, basename($service->curriculum));
    }
}
