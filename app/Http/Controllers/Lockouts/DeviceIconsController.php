<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportDeviceIconsRequest;
use App\Models\DeviceIcons;
use App\Models\LockoutHistory;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Storage;

class DeviceIconsController extends Controller
{
    private function descriptionValidationRules(): array
    {
        return [
            'description_fr' => ['nullable', 'string', 'required_without:description_en'],
            'description_en' => ['nullable', 'string', 'required_without:description_fr'],
        ];
    }

    private function descriptionValidationMessages(): array
    {
        return [
            'description_fr.required_without' => __('device_icons.validation.description_required'),
            'description_en.required_without' => __('device_icons.validation.description_required'),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $deviceIcons = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('lockouts.device_icons.index', [
            'deviceIcons' => $deviceIcons,
            'exportColumns' => $this->getExportColumns(),
        ]);
    }

    public function export(ExportDeviceIconsRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $rows = [array_values($columnLabels)];
        foreach ($this->buildIndexQuery($request)->get() as $deviceIcon) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = match ($column) {
                    'id' => (string) $deviceIcon->id,
                    'description_fr' => (string) ($deviceIcon->description_fr ?? ''),
                    'description_en' => (string) ($deviceIcon->description_en ?? ''),
                    default => '',
                };
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'device_icons', $format, 'Device Icons');
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $sortable = ['id', 'description_fr', 'description_en'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return DeviceIcons::query()
            ->where('company_id', auth()->user()->company_id)
            ->when($request->filled('id'), fn ($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('description_fr'), fn ($q) => $q->where('description_fr', 'like', '%'.$request->input('description_fr').'%'))
            ->when($request->filled('description_en'), fn ($q) => $q->where('description_en', 'like', '%'.$request->input('description_en').'%'))
            ->orderBy($sortBy, $sortDir);
    }

    /**
     * @return array<string, string>
     */
    private function getExportColumns(): array
    {
        return [
            'id' => __('device_icons.table.id'),
            'description_fr' => __('device_icons.table.description_fr'),
            'description_en' => __('device_icons.table.description_en'),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lockouts.device_icons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate(array_merge($this->descriptionValidationRules(), [
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]), $this->descriptionValidationMessages());

        if ($validatedData) {
            $iconName = time().'_'.$request->file('icon')->getClientOriginalName();
            $request->file('icon')->storeAs(DeviceIcons::STORAGE, $iconName);

            $deviceIcon = new DeviceIcons;
            $deviceIcon->icon = $iconName;
            $deviceIcon->description_en = $validatedData['description_en'];
            $deviceIcon->description_fr = $validatedData['description_fr'];
            $deviceIcon->company_id = auth()->user()->company_id;
            $deviceIcon->save();

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_DEVICE_ICON,
                $deviceIcon->id,
                'Création d\'une icône de device'
            );
        }

        return redirect()->route('device_icons.index', app()->getLocale())->with('success', __('device_icons.message.success.create'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, DeviceIcons $deviceIcon)
    {
        return view('lockouts.device_icons.show', compact('deviceIcon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, DeviceIcons $deviceIcon)
    {
        return view('lockouts.device_icons.edit', compact('deviceIcon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, DeviceIcons $deviceIcon)
    {
        $validatedData = $request->validate(array_merge($this->descriptionValidationRules(), [
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]), $this->descriptionValidationMessages());

        if ($validatedData) {

            // Gérer l'icône si une nouvelle est fournie
            if ($request->hasFile('icon')) {
                $iconFile = $request->file('icon');

                // Vérifier si le fichier est une image valide
                if ($iconFile->isValid()) {
                    // Supprimer l'ancienne icône si elle existe
                    if ($deviceIcon->icon && $deviceIcon->icon !== DeviceIcons::DEFAULT_ICON) {
                        Storage::delete(DeviceIcons::STORAGE.'/'.$deviceIcon->icon);
                    }

                    // Stocker la nouvelle icône
                    $iconName = time().'_'.$iconFile->getClientOriginalName();
                    $iconFile->storeAs(DeviceIcons::STORAGE, $iconName);
                    $deviceIcon->icon = $iconName;
                } else {
                    return back()->withErrors(['icon' => 'Le fichier d\'icône n\'est pas valide.'])->withInput();
                }
            }

            $deviceIcon->description_en = $validatedData['description_en'];
            $deviceIcon->description_fr = $validatedData['description_fr'];
            $deviceIcon->save();

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_DEVICE_ICON,
                $deviceIcon->id,
                'Mise à jour d\'une icône de device'
            );
        }

        return redirect()->route('device_icons.index', app()->getLocale())->with('success', __('device_icons.message.success.update'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, DeviceIcons $deviceIcon)
    {
        $deviceIcon->delete();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_DELETE,
            LockoutHistory::OBJECT_DEVICE_ICON,
            $deviceIcon->id,
            'Suppression d\'une icône de device'
        );

        return redirect()->route('device_icons.index', $locale)->with('success', __('device_icons.message.success.delete'));
    }
}
