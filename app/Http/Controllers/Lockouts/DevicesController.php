<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportDevicesRequest;
use App\Http\Requests\Lockouts\StoreDeviceFromConfigurationRequest;
use App\Models\DeviceIcons;
use App\Models\Devices;
use App\Models\Energies;
use App\Models\Instructions;
use App\Models\LockoutHistory;
use App\Models\Mechanisms;
use App\Models\Positions;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DevicesController extends Controller
{
    protected $icons;

    public function __construct(Request $request, DeviceIcons $icons)
    {
        parent::__construct($request);
        $this->icons = $icons;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $devices = $this->buildIndexQuery($request)
            ->with(['icon', 'energy', 'mechanism', 'instruction', 'position', 'position_decad'])
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        $dependencies = $this->getDependancies();

        return view('lockouts.devices.index', [
            'devices' => $devices,
            'exportColumns' => $this->getExportColumns(),
            'icons' => $this->sortByDisplayedLabel($dependencies['icons'], fn (DeviceIcons $icon) => $icon->description_fr ?: $icon->description_en),
            'energies' => $this->sortByDisplayedLabel($dependencies['energies'], fn (Energies $energy) => $energy->label_fr ?: $energy->label_en),
            'positions' => $this->sortByDisplayedLabel($dependencies['positions'], fn (Positions $position) => $position->label_fr ?: $position->label_en),
            'instructions' => $this->sortByDisplayedLabel($dependencies['instructions'], fn (Instructions $instruction) => $instruction->label_fr ?: $instruction->label_en),
            'mechanisms' => $this->sortByDisplayedLabel($dependencies['mechanisms'], fn (Mechanisms $mechanism) => $mechanism->type),
        ]);
    }

    public function export(ExportDevicesRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $devices = $this->buildIndexQuery($request)
            ->with(['icon', 'energy', 'mechanism', 'instruction', 'position', 'position_decad'])
            ->get();

        $rows = [array_values($columnLabels)];
        foreach ($devices as $device) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = $this->resolveExportColumnValue($device, $column);
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'devices', $format, 'Devices');
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $sortable = [
            'id', 'device_id', 'description', 'emplacement', 'need_lockpad',
            'icon_id', 'energy_id', 'position_id', 'instruction_id', 'mechanism_id', 'position_decad_id',
        ];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return Devices::query()
            ->where('company_id', auth()->user()->company_id)
            ->when($request->filled('id'), fn ($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('device_id'), fn ($q) => $q->where('device_id', 'like', '%'.$request->input('device_id').'%'))
            ->when($request->filled('description'), fn ($q) => $q->where('description', 'like', '%'.$request->input('description').'%'))
            ->when($request->filled('emplacement'), fn ($q) => $q->where('emplacement', 'like', '%'.$request->input('emplacement').'%'))
            ->when($request->filled('icon_id'), fn ($q) => $q->where('icon_id', $request->integer('icon_id')))
            ->when($request->filled('energy_id'), fn ($q) => $q->where('energy_id', $request->integer('energy_id')))
            ->when($request->filled('position_id'), fn ($q) => $q->where('position_id', $request->integer('position_id')))
            ->when($request->filled('instruction_id'), fn ($q) => $q->where('instruction_id', $request->integer('instruction_id')))
            ->when($request->filled('mechanism_id'), fn ($q) => $q->where('mechanism_id', $request->integer('mechanism_id')))
            ->when($request->filled('position_decad_id'), fn ($q) => $q->where('position_decad_id', $request->integer('position_decad_id')))
            ->when($request->filled('need_lockpad'), fn ($q) => $q->where('need_lockpad', (bool) $request->integer('need_lockpad')))
            ->orderBy($sortBy, $sortDir);
    }

    /**
     * @return array<string, string>
     */
    private function getExportColumns(): array
    {
        return [
            'id' => __('devices.table.id'),
            'device_id' => __('devices.table.device_id'),
            'description' => __('devices.table.description'),
            'emplacement' => __('devices.table.emplacement'),
            'icon' => __('devices.table.icon'),
            'energy' => __('devices.table.energy'),
            'position' => __('devices.table.position_cad'),
            'instruction' => __('devices.table.instruction'),
            'position_decad' => __('devices.table.position_decad'),
            'need_lockpad' => __('devices.table.need_lockpad'),
            'mechanism' => __('devices.table.mechanism'),
        ];
    }

    private function resolveExportColumnValue(Devices $device, string $column): string
    {
        return match ($column) {
            'id' => (string) $device->id,
            'device_id' => (string) ($device->device_id ?? ''),
            'description' => (string) ($device->description ?? ''),
            'emplacement' => (string) ($device->emplacement ?? ''),
            'icon' => (string) ($device->icon?->description_fr ?? $device->icon?->description_en ?? ''),
            'energy' => (string) ($device->energy?->label ?? ''),
            'position' => (string) ($device->position?->label ?? ''),
            'instruction' => (string) ($device->instruction?->label ?? ''),
            'position_decad' => (string) ($device->position_decad?->label ?? ''),
            'need_lockpad' => $device->need_lockpad ? '1' : '0',
            'mechanism' => (string) ($device->mechanism?->type ?? ''),
            default => '',
        };
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = $this->getDependancies();

        return view('lockouts.devices.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:255|unique:devices,device_id',
            'icon_id' => 'required|exists:device_icons,id',
            'energy_id' => 'nullable|exists:energies,id',
            'position_id' => 'required|exists:positions,id',
            'description' => 'required|string|max:255',
            'emplacement' => 'required|string|max:255',
            'instruction_id' => 'required|exists:instructions,id',
            'mechanism_id' => 'nullable|exists:mechanisms,id',
            'position_decad_id' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->has('need_lockpad')) {
            $validated['need_lockpad'] = true;
        } else {
            $validated['need_lockpad'] = false;
        }

        if ($validated) {
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->storeAs(Devices::STORAGE, $imageName);

            $device = new Devices;
            $device->device_id = $validated['device_id'];
            $device->icon_id = $validated['icon_id'];
            $device->energy_id = $validated['energy_id'];
            $device->position_id = $validated['position_id'];
            $device->description = $validated['description'];
            $device->emplacement = $validated['emplacement'];
            $device->instruction_id = $validated['instruction_id'];
            $device->mechanism_id = $validated['mechanism_id'];
            $device->position_decad_id = $validated['position_decad_id'];
            $device->need_lockpad = $validated['need_lockpad'];
            $device->image = $imageName;
            $device->company_id = auth()->user()->company_id;
            $device->save();

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_DEVICE,
                $device->id,
                'Création d\'un device'
            );
        }

        return redirect()->route('devices.index', app()->getLocale())->with('success', __('devices.message.success.create'));
    }

    public function storeFromConfiguration(StoreDeviceFromConfigurationRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $imageName = time().'_'.$request->file('image')->getClientOriginalName();
        $request->file('image')->storeAs(Devices::STORAGE, $imageName);

        $device = new Devices;
        $device->device_id = $validated['device_id'];
        $device->icon_id = $validated['icon_id'];
        $device->energy_id = $validated['energy_id'];
        $device->position_id = $validated['position_id'];
        $device->description = $validated['description'];
        $device->emplacement = $validated['emplacement'];
        $device->instruction_id = $validated['instruction_id'];
        $device->mechanism_id = $validated['mechanism_id'];
        $device->position_decad_id = $validated['position_decad_id'];
        $device->need_lockpad = $validated['need_lockpad'];
        $device->image = $imageName;
        $device->company_id = auth()->user()->company_id;
        $device->save();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_CREATE,
            LockoutHistory::OBJECT_DEVICE,
            $device->id,
            'Création d\'un device'
        );

        return response()->json([
            'id' => $device->id,
            'label' => $device->device_id,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Devices $device)
    {
        return view('lockouts.devices.show', compact('device'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Devices $device)
    {
        $data = $this->getDependancies();

        return view('lockouts.devices.edit', $data + compact('device'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Devices $device)
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:255|unique:devices,device_id,'.$device->id,
            'icon_id' => 'required|exists:device_icons,id',
            'energy_id' => 'required|exists:energies,id',
            'position_id' => 'required|exists:positions,id',
            'description' => 'required|string|max:255',
            'emplacement' => 'required|string|max:255',
            'instruction_id' => 'required|exists:instructions,id',
            'mechanism_id' => 'nullable|exists:mechanisms,id',
            'position_decad_id' => 'required|string|max:255',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->has('need_lockpad')) {
            $validated['need_lockpad'] = true;
        } else {
            $validated['need_lockpad'] = false;
        }

        if ($validated) {
            $device->update($validated);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_DEVICE,
                $device->id,
                'Mise à jour d\'un device'
            );
        }

        return redirect()->route('devices.index', app()->getLocale())->with('success', __('devices.message.success.update'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Devices $device)
    {
        $device->delete();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_DELETE,
            LockoutHistory::OBJECT_DEVICE,
            $device->id,
            'Suppression d\'un device'
        );

        return redirect()->route('devices.index', app()->getLocale())->with('success', __('devices.message.success.delete'));
    }

    public function getDependancies()
    {
        $icons = DeviceIcons::forCompany(['id', 'description_fr', 'description_en']);

        $energies = Energies::forCompany(['id', 'label_fr', 'label_en']);

        $positions = Positions::forCompany(['id', 'label_fr', 'label_en']);

        $instructions = Instructions::forCompany(['id', 'label_fr', 'label_en']);

        $mechanisms = Mechanisms::forCompany(['id', 'type']);

        return compact('icons', 'energies', 'positions', 'instructions', 'mechanisms');
    }

    private function sortByDisplayedLabel(Collection $items, callable $label): Collection
    {
        return $items
            ->sortBy(fn ($item) => mb_strtolower(trim((string) $label($item))), SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}
