<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportLockoutsRequest;
use App\Http\Requests\Lockouts\ExportLockoutsUsersRequest;
use App\Http\Requests\Lockouts\UpdateLockoutItemDeviceRequest;
use App\Models\Company;
use App\Models\Department;
use App\Models\DeviceIcons;
use App\Models\Devices;
use App\Models\Energies;
use App\Models\Instructions;
use App\Models\Location;
use App\Models\LockoutHistory;
use App\Models\LockoutItems;
use App\Models\LockoutNoteVerification;
use App\Models\Lockouts;
use App\Models\LockoutVerification;
use App\Models\Mechanisms;
use App\Models\Notes;
use App\Models\Positions;
use App\Models\Subdepartment;
use App\Models\Trades;
use App\Models\User;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\LaravelPdf\Facades\Pdf;
use Storage;

class LockoutsController extends Controller
{
    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;

        $lockouts = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        $creatorIds = Lockouts::query()
            ->where('company_id', $companyId)
            ->whereNotNull('created_by')
            ->distinct()
            ->pluck('created_by');

        $creators = User::query()
            ->where('company_id', $companyId)
            ->whereIn('id', $creatorIds)
            ->reorder()
            ->orderBy('fname')
            ->orderBy('lname')
            ->get();

        return view('lockouts.index', array_merge($this->getDependencies(), [
            'lockouts' => $lockouts,
            'creators' => $creators,
            'exportColumns' => $this->getExportColumns(),
        ]));
    }

    public function export(ExportLockoutsRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $lockouts = $this->buildIndexQuery($request)->get();

        $rows = [];
        $rows[] = array_values($columnLabels);

        foreach ($lockouts as $lockout) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = $this->resolveExportColumnValue($lockout, $column);
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'lockouts', $format, 'Lockouts');
    }

    public function downloadPdf()
    {
        // download a pdf file from project directory
        $file = public_path().'/lockouts/lockout_blank.pdf';
        // rename the file to be downloaded
        $headers = [
            'Content-Type: application/pdf',
        ];

        if (! file_exists($file)) {
            return redirect()->back()->with('error', trans('app.file_not_found', ['file' => 'lockout_vierge.pdf']));
        }

        $filename = trans('lockouts.lockout_blank_filename').'.pdf';

        LockoutHistory::logAction(auth()->user()->id, LockoutHistory::ACTION_DOWNLOAD_BLANK_LOCKOUT, null, null);

        return response()->download($file, $filename, $headers);
    }

    public function create()
    {
        $data = $this->getDependencies();

        return view('lockouts.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $this->validateOnCreate($request);

        if ($validated) {
            $imageName = time().'.'.$request->equipment_image->extension();
            $request->equipment_image->move(Lockouts::STORAGE, $imageName);

            $lockout = new Lockouts;
            $lockout->equipment_id = $validated['equipment_id'];
            $lockout->equipment_description = $validated['equipment_description'];
            $lockout->equipment_image = $imageName;
            $lockout->code = $validated['code'];
            $lockout->version = $validated['version'];
            $lockout->title = $validated['title'];
            $lockout->status = $validated['status'];
            $lockout->created_by = auth()->user()->id;
            $lockout->company_id = auth()->user()->company_id;
            $lockout->department_id = $validated['department_id'];
            $lockout->sub_department_id = $validated['sub_department_id'];
            $lockout->location_id = $validated['location_id'];
            $lockout->equipment_location = $validated['equipment_location'];
            $lockout->save();

            LockoutHistory::logAction(auth()->user()->id, LockoutHistory::ACTION_CREATE, LockoutHistory::OBJECT_LOCKOUT, $lockout->id);
        }

        return redirect()->route('lockouts.index', app()->getLocale())->with('success', trans('lockouts.message.create_lockout_success'));
    }

    private function validateOnCreate(Request $request, $isCopy = false)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|string|max:255',
            'equipment_description' => 'required|string|max:255',
            'equipment_location' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'version' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'status' => 'required|in:draft,writed',
            'department_id' => 'required|exists:departments,id',
            'sub_department_id' => 'required|exists:subdepartments,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        if ($isCopy) {
            $request->validate([
                'equipment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
        }

        return $validated;
    }

    public function edit($locale, Lockouts $lockout)
    {
        $data = $this->getDependencies();

        return view('lockouts.edit', $data + compact('lockout'));
    }

    public function update(Request $request, $locale, Lockouts $lockout)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|string|max:255',
            'equipment_description' => 'required|string|max:255',
            'equipment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'equipment_location' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'version' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'status' => 'nullable|in:draft,writed',
            'department_id' => 'required|exists:departments,id',
            'sub_department_id' => 'required|exists:subdepartments,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        if ($validated) {
            if (! in_array($lockout->status, ['draft', 'writed'], true)) {
                unset($validated['status']);
            }
            if ($request->hasFile('equipment_image')) {
                $equipment_image = $request->file('equipment_image');

                if ($equipment_image->isValid()) {
                    if ($lockout->equipment_image && $lockout->equipment_image !== Lockouts::DEFAULT_IMAGE) {
                        Storage::delete(Lockouts::STORAGE.'/'.$lockout->equipment_image);
                    }

                    $imageName = time().'.'.$request->equipment_image->extension();
                    $request->equipment_image->move(Lockouts::STORAGE, $imageName);

                    $validated['equipment_image'] = $imageName;
                } else {
                    return back()->withErrors(['equipment_image' => 'L\'image de la fiche n\'est pas valide.'])->withInput();
                }
            }

            $lockout->update($validated);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_LOCKOUT,
                $lockout->id,
                'Modification des informations de la fiche via la page d’édition'
            );
        }

        return redirect()->route('lockouts.index', app()->getLocale())->with('success', trans('lockouts.message.update_lockout_success'));
    }

    public function updateHeader(Request $request, $locale, Lockouts $lockout)
    {
        try {
            $validated = $request->validate([
                'equipment_id' => 'required|string|max:255',
                'equipment_description' => 'required|string|max:255',
                'equipment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'equipment_location' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'version' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'department_id' => 'required|exists:departments,id',
                'sub_department_id' => 'required|exists:subdepartments,id',
                'location_id' => 'required|exists:locations,id',
            ]);
        } catch (ValidationException $e) {
            dd($e->errors());
        }

        if ($validated) {
            if ($request->hasFile('equipment_image')) {
                $equipment_image = $request->file('equipment_image');
                if ($equipment_image->isValid()) {
                    if ($lockout->equipment_image && $lockout->equipment_image !== Lockouts::DEFAULT_IMAGE) {
                        Storage::delete(Lockouts::STORAGE.'/'.$lockout->equipment_image);
                    }

                    $imageName = time().'_'.$equipment_image->getClientOriginalName();
                    $equipment_image->storeAs(Lockouts::STORAGE, $imageName);
                    $lockout->equipment_image = $imageName;
                } else {
                    return back()->withErrors(['equipment_image' => 'L\'image de la fiche n\'est pas valide.'])->withInput();
                }
            }

            if ($request->filled('status') && $request->get('status') == 'writed') {
                $validatedStatus = $request->validate([
                    'status' => 'required|string|in:draft,writed',
                ]);

                if ($lockout->status == 'draft' && $validatedStatus['status'] == 'writed') {
                    $lockout->status = 'writed';
                }
            }

            if ($request->filled('verified_by') && $request->filled('verified_at')) {
                $validatedStatus = $request->validate([
                    'verified_by' => 'required|exists:users,id',
                    'verified_at' => 'required|date',
                ]);

                $lockout->status = 'verified';

                $lockoutVerification = LockoutVerification::where([
                    'user_id' => $validatedStatus['verified_by'],
                    'lockout_id' => $lockout->id,
                    'is_deleted' => false,
                ])->first();

                if (is_null($lockoutVerification)) {
                    $lockoutVerification = new LockoutVerification;
                    $lockoutVerification->user_id = $validatedStatus['verified_by'];
                    $lockoutVerification->lockout_id = $lockout->id;
                }

                $lockoutVerification->date_verified = $validatedStatus['verified_at'];
                $lockoutVerification->is_deleted = false;
                $lockoutVerification->save();

                // Mettre à jour le statut du lockout si besoin
                if ($lockout->status === 'writed') {
                    $lockout->status = $validatedStatus['status'];
                    $lockout->save();
                }
            }

            if ($request->filled('approved_by') && $request->filled('approved_at')) {
                $validatedStatus = $request->validate([
                    'approved_by' => 'required|exists:users,id',
                    'approved_at' => 'required|date',
                ]);
                $lockout->status = 'approved';
                $lockout->approved_by = $validatedStatus['approved_by'];
                $lockout->approved_at = $validatedStatus['approved_at'];
                $lockout->save();
            }

            $lockout->update($validated);
        }

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.update_lockout_success'))
            ->withFragment('header');
    }

    public function show($locale, Lockouts $lockout)
    {
        return view('lockouts.show', compact('lockout'));
    }

    public function print($locale, Lockouts $lockout)
    {
        $lockout->load([
            'allItems',
            'trades',
            'notesPreparation',
            'notesDeconsignation',
            'linkedLockout.allItems',
            'linkedLockout.trades',
            'linkedLockout.notesPreparation',
            'linkedLockout.notesDeconsignation',
        ]);

        $linkedLockout = $lockout->linkedLockout;

        return Pdf::view('lockouts.print', compact('lockout', 'linkedLockout'))
            ->format('a4')
            ->name(__('lockouts.lockout_filename').' - '.$lockout->equipment_id.' - '.$lockout->equipment_description.' - '.$lockout->code.' - v'.$lockout->version.'.pdf')
            ->portrait()
            ->margins(16, 10, 10, 10)
            ->headerView('lockouts.print.pdf_header', compact('lockout', 'linkedLockout'))
            ->withBrowsershot(fn ($browsershot) => $browsershot->disableJavascript())
            ->download();
    }

    public function copy($locale, Lockouts $lockout)
    {
        $newLockout = $this->duplicateLockout($lockout);

        $data = $this->getDependencies();

        return view('lockouts.copy', $data + ['lockout' => $newLockout, 'lockout_parent' => $lockout]);
    }

    public function storeCopy($locale, Lockouts $lockout, Request $request)
    {
        $validated = $this->validateOnCreate($request, true);

        // if image was uploaded on copy
        if ($request->hasFile('equipment_image') && $request->file('equipment_image')->isValid()) {
            $imageName = time().'_'.uniqid().'.'.$request->equipment_image->extension();
            $destinationDir = public_path(Lockouts::STORAGE);
            if (! is_dir($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }
            $request->equipment_image->move($destinationDir, $imageName);
            $validated['equipment_image'] = $imageName;
        } else {
            $validated['equipment_image'] = $this->duplicateEquipmentImage($lockout->equipment_image);
        }

        // create lockout and save to database
        $newLockout = Lockouts::create([
            'equipment_id' => $validated['equipment_id'],
            'equipment_description' => $validated['equipment_description'],
            'equipment_image' => $validated['equipment_image'],
            'code' => $validated['code'],
            'version' => $validated['version'],
            'title' => $validated['title'],
            'status' => $validated['status'],
            'created_by' => auth()->user()->id,
            'company_id' => auth()->user()->company_id,
            'department_id' => $validated['department_id'],
            'sub_department_id' => $validated['sub_department_id'],
            'location_id' => $validated['location_id'],
            'equipment_location' => $validated['equipment_location'],
            'linked_lockout_id' => $lockout->linked_lockout_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($newLockout) {
            // copie trades
            $this->duplicateLockoutTrades($lockout, $newLockout);

            // copie notes
            $this->duplicateLockoutNotes($lockout, $newLockout);

            // copie devices
            $this->duplicateLockoutDevices($lockout, $newLockout);
        }

        return redirect()->route('lockouts.show', [$locale, $newLockout])
            ->with('success', trans('lockouts.message.copy_lockout_success'));
    }

    public function link($locale, Lockouts $lockout)
    {
        $availableLockouts = Lockouts::where('company_id', auth()->user()->company_id)
            ->where('equipment_id', '!=', $lockout->equipment_id)
            ->get();

        return view('lockouts.link', compact('lockout', 'availableLockouts'));
    }

    public function storeLink($locale, Lockouts $lockout, Request $request)
    {
        $validated = $request->validate([
            'linked_lockout_id' => 'required|exists:lockouts,id|different:current_lockout_id',
        ], [
            'linked_lockout_id.different' => 'Le lockout ne peut pas être lié à lui-même.',
        ]);

        $lockout->update([
            'linked_lockout_id' => $validated['linked_lockout_id'],
        ]);

        return redirect()->route('lockouts.index', [$locale, $lockout])
            ->with('success', trans('lockouts.message.link_lockout_success'))
            ->withFragment('header');
    }

    public function unlink($locale, Lockouts $lockout)
    {
        $lockout->linked_lockout_id = null;
        $lockout->save();

        return redirect()->route('lockouts.index', [$locale, $lockout])
            ->with('success', trans('lockouts.message.unlink_lockout_success'));
    }

    public function merge($locale, Lockouts $lockout)
    {
        $availableLockouts = Lockouts::where('company_id', auth()->user()->company_id)
            ->where('equipment_id', '!=', $lockout->equipment_id)
            ->get();

        return view('lockouts.merge', compact('lockout', 'availableLockouts'));
    }

    public function storeMerge(Request $request, $locale, Lockouts $lockout)
    {
        $validated = $request->validate([
            'merge_lockout_id' => 'required|exists:lockouts,id|different:current_lockout_id',
        ], [
            'merge_lockout_id.different' => 'Le lockout ne peut pas être fusionné avec lui-même.',
        ]);

        $mergeLockout = Lockouts::findOrFail($validated['merge_lockout_id']);

        // Créer un nouveau lockout
        $newLockout = $this->duplicateLockout($lockout, true);

        $newLockout->created_by = auth()->user()->id;
        $newLockout->equipment_image = $this->duplicateEquipmentImage($lockout->equipment_image);
        $newLockout->save();

        // Fusionner les trades
        $trades = $lockout->trades->merge($mergeLockout->trades)->unique('id');
        foreach ($trades as $index => $trade) {
            $newLockout->trades()->attach($trade->id, ['order' => $index + 1]);
        }

        // Fusionner les notes de préparation
        $prepNotes = $lockout->notesPreparation->merge($mergeLockout->notesPreparation)->unique('id');
        foreach ($prepNotes as $index => $note) {
            $newLockout->notesPreparation()->attach($note->id, ['order' => $index + 1, 'type' => 'PREPA']);
        }

        // Fusionner les notes de déconsignation
        $deconsNotes = $lockout->notesDeconsignation->merge($mergeLockout->notesDeconsignation)->unique('id');
        foreach ($deconsNotes as $index => $note) {
            $newLockout->notesDeconsignation()->attach($note->id, ['order' => $index + 1, 'type' => 'DECAD']);
        }

        // Fusionner les items (devices et notes)
        $items = $lockout->lockoutItems->merge($mergeLockout->lockoutItems)->unique('id');
        foreach ($items as $index => $item) {
            $newLockout->lockoutItems()->create([
                'itemable_type' => $item->itemable_type,
                'itemable_id' => $item->itemable_id,
                'order' => $index + 1,
            ]);
        }

        return redirect()->route('lockouts.index', [$locale])
            ->with('success', trans('lockouts.message.merge_lockout_success'));
    }

    public function configure($locale, Lockouts $lockout)
    {
        // filter trades where not in the lockout
        $trades = Trades::where('company_id', auth()->user()->company_id)->whereDoesntHave('lockouts', function ($query) use ($lockout) {
            $query->where('lockouts_trades.lockout_id', $lockout->id);
        })->get();

        // filter for lockouts_notes.type = PREPARATION only
        $notesPreparation = Notes::where('company_id', auth()->user()->company_id)->whereDoesntHave('lockouts', function ($query) use ($lockout) {
            $query->where('lockouts_notes.lockout_id', $lockout->id)->where('lockouts_notes.type', 'PREPA');
        })->get();

        // filter for lockouts_notes.type = DECONSIGNATION only
        $notesDeconsignation = Notes::where('company_id', auth()->user()->company_id)->whereDoesntHave('lockouts', function ($query) use ($lockout) {
            $query->where('lockouts_notes.lockout_id', $lockout->id)->where('lockouts_notes.type', 'DECAD');
        })->get();

        $devices = Devices::where('company_id', auth()->user()->company_id)->whereDoesntHave('lockoutItems', function ($query) use ($lockout) {
            $query->where('lockout_items.lockout_id', $lockout->id);
        })->get();

        $device_notes = Notes::where('company_id', auth()->user()->company_id)->whereDoesntHave('lockoutItems', function ($query) use ($lockout) {
            $query->where('lockout_items.lockout_id', $lockout->id);
        })->get();

        $user_approvers = User::where('company_id', auth()->user()->company_id)
            ->whereIn('status', User::STATUSES_ACTIVE)
            ->where('lockout_role', '=', User::LOCKOUT_ROLE_APPROVER)->get();

        $lockout_verifications = LockoutVerification::where('lockout_id', $lockout->id)->get();

        $user_verifiers = User::where('company_id', auth()->user()->company_id)
            ->whereIn('status', User::STATUSES_ACTIVE)
            ->where('lockout_role', '=', User::LOCKOUT_ROLE_CHECKER)
            ->whereNotIn('id', LockoutVerification::where('lockout_id', $lockout->id)->pluck('user_id'))
            ->get();

        $lockout_note_verifications = LockoutNoteVerification::where('lockout_id', $lockout->id)->get();

        $mode = 'configure';
        $statuses = Lockouts::STATUSES;
        $data = $this->getDependencies();
        $icons = DeviceIcons::forCompany(['id', 'description_fr', 'description_en']);
        $energies = Energies::forCompany(['id', 'label_fr', 'label_en']);
        $positions = Positions::forCompany(['id', 'label_fr', 'label_en']);
        $instructions = Instructions::forCompany(['id', 'label_fr', 'label_en']);
        $mechanisms = Mechanisms::forCompany(['id', 'type']);

        return view('lockouts.configure', $data + compact('lockout', 'trades', 'notesPreparation', 'notesDeconsignation', 'devices', 'device_notes', 'mode', 'statuses', 'user_verifiers', 'lockout_verifications', 'lockout_note_verifications', 'user_approvers', 'icons', 'energies', 'positions', 'instructions', 'mechanisms'));
    }

    public function storeNotesDeconsignation($locale, Lockouts $lockout, Request $request)
    {
        $validated = $request->validate([
            'note_id' => 'required|exists:notes,id',
            'order' => 'nullable|integer|min:1',
        ]);

        if (isset($validated['order'])) {
            $nextOrder = intval($validated['order']);
        } else {
            $nextOrder = ($lockout->notesDeconsignation()->max('order') ?? 0) + 1;
        }

        $lockout->notesDeconsignation()->attach($validated['note_id'], ['order' => $nextOrder, 'type' => 'DECAD']);

        $lockout->notesDeconsignation()->where('order', '>=', $nextOrder)->where('lockouts_notes.note_id', '!=', $validated['note_id'])->orderBy('order')->get()->each(function ($note) {
            $note->pivot->update(['order' => $note->pivot->order + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.add_note_success'))
            ->withFragment('release');
    }

    public function moveUpNotesDeconsignation($locale, Lockouts $lockout, $note_id)
    {
        $note = $lockout->notesDeconsignation()->get()->where('id', $note_id)->first();

        $lockout->notesDeconsignation()->updateExistingPivot($note_id, ['order' => $note->pivot->order - 1]);

        $lockout->notesDeconsignation()->where('lockouts_notes.order', '=', $note->pivot->order - 1)->where('lockouts_notes.note_id', '!=', $note_id)->get()->each(function ($note) {
            $note->pivot->update(['order' => $note->pivot->order + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_note_success'))
            ->withFragment('release');
    }

    public function moveDownNotesDeconsignation($locale, Lockouts $lockout, $note_id)
    {
        $note = $lockout->notesDeconsignation()->get()->where('id', $note_id)->first();

        $lockout->notesDeconsignation()->updateExistingPivot($note_id, ['order' => $note->pivot->order + 1]);

        $lockout->notesDeconsignation()->where('lockouts_notes.order', '=', $note->pivot->order + 1)->where('lockouts_notes.note_id', '!=', $note_id)->get()->each(function ($note) {
            $note->pivot->update(['order' => $note->pivot->order - 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_note_success'))
            ->withFragment('release');
    }

    public function storeItems($locale, Lockouts $lockout, Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'nullable|exists:devices,id',
            'note_id' => 'nullable|exists:notes,id',
            'order' => 'nullable|integer|min:1',
        ]);

        if (isset($validated['order'])) {
            $nextOrder = intval($validated['order']);
        } else {
            $nextOrder = ($lockout->lockoutItems()->max('order') ?? 0) + 1;
        }

        if (isset($validated['device_id'])) {
            // Configuration pour un device
            $itemableType = Devices::class;
            $itemableId = $validated['device_id'];

            $successMessage = 'lockouts.message.add_device_success';
        }

        if (isset($validated['note_id'])) {
            // Configuration pour une note
            $itemableType = Notes::class;
            $itemableId = $validated['note_id'];
            $successMessage = 'lockouts.message.add_note_success';
        }

        // Créer l'item
        $newItem = $lockout->lockoutItems()->create([
            'itemable_type' => $itemableType,
            'itemable_id' => $itemableId,
            'order' => $nextOrder,
        ]);

        // Récupérer tous les items dans l'ordre actuel
        $items = $lockout->lockoutItems()
            ->orderBy('order')
            ->get();

        // Réorganiser les ordres de manière séquentielle
        $currentOrder = 1;
        foreach ($items as $item) {
            if ($item->id !== $newItem->id) {
                $item->update(['order' => $currentOrder]);
                $currentOrder++;
            }
        }

        // Mettre à jour l'ordre du nouvel item
        $newItem->update(['order' => $nextOrder]);

        // Décaler les items après la position d'insertion
        $lockout->lockoutItems()
            ->where('order', '>=', $nextOrder)
            ->where('id', '!=', $newItem->id)
            ->orderBy('order', 'desc')
            ->get()
            ->each(function ($item) {
                $item->update(['order' => $item->order + 1]);
            });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans($successMessage))
            ->withFragment('lockout');
    }

    public function moveUpItems($locale, Lockouts $lockout, LockoutItems $item)
    {
        abort_if($item->lockout_id !== $lockout->id, 404);

        if ($item->order > 1) {
            $neighbor = $lockout->lockoutItems()
                ->where('order', $item->order - 1)
                ->first();

            if ($neighbor) {
                $currentOrder = $item->order;
                $neighbor->update(['order' => $currentOrder]);
                $item->update(['order' => $currentOrder - 1]);
            }
        }

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_item_success'))
            ->withFragment('lockout');
    }

    public function moveDownItems($locale, Lockouts $lockout, LockoutItems $item)
    {
        abort_if($item->lockout_id !== $lockout->id, 404);

        $maxOrder = $lockout->lockoutItems()->max('order');

        if ($item->order < $maxOrder) {
            $neighbor = $lockout->lockoutItems()
                ->where('order', $item->order + 1)
                ->first();

            if ($neighbor) {
                $currentOrder = $item->order;
                $neighbor->update(['order' => $currentOrder]);
                $item->update(['order' => $currentOrder + 1]);
            }
        }

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_item_success'))
            ->withFragment('lockout');
    }

    public function destroyItems($locale, Lockouts $lockout, LockoutItems $item)
    {
        $item->delete();

        $lockout->lockoutItems()->orderBy('order')->get()->each(function ($item, $index) {
            $item->update(['order' => $index + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.delete_item_success'))
            ->withFragment('lockout');
    }

    public function editItem(string $locale, Lockouts $lockout, LockoutItems $item): View
    {
        $this->assertDeviceItem($lockout, $item);

        $item->load([
            'itemable.instruction',
            'itemable.position',
            'itemable.position_decad',
            'itemable.mechanism',
        ]);

        $positions = Positions::forCompany(['id', 'label_fr', 'label_en']);
        $instructions = Instructions::forCompany(['id', 'label_fr', 'label_en']);
        $mechanisms = Mechanisms::forCompany(['id', 'type']);

        return view('lockouts.configure.edit-device', compact(
            'lockout',
            'item',
            'positions',
            'instructions',
            'mechanisms',
        ));
    }

    public function updateItem(UpdateLockoutItemDeviceRequest $request, string $locale, Lockouts $lockout, LockoutItems $item): RedirectResponse
    {
        $this->assertDeviceItem($lockout, $item);

        $item->update($request->validated());

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.device_override.updated'))
            ->withFragment('lockout');
    }

    private function assertDeviceItem(Lockouts $lockout, LockoutItems $item): void
    {
        abort_unless((int) $lockout->company_id === (int) auth()->user()->company_id, 404);
        abort_unless((int) $item->lockout_id === (int) $lockout->id, 404);
        abort_unless($lockout->isDevice($item), 404);
    }

    public function storeNotesPreparation($locale, Lockouts $lockout, Request $request)
    {
        $validated = $request->validate([
            'note_id' => 'required|exists:notes,id',
            'order' => 'nullable|integer|min:1',
        ]);

        if (isset($validated['order'])) {
            $nextOrder = intval($validated['order']);
        } else {
            $nextOrder = ($lockout->notesPreparation()->max('order') ?? 0) + 1;
        }

        $lockout->notesPreparation()->attach($validated['note_id'], ['order' => $nextOrder]);

        $lockout->notesPreparation()->where('order', '>=', $nextOrder)->where('lockouts_notes.note_id', '!=', $validated['note_id'])->orderBy('order')->get()->each(function ($note) {
            $note->pivot->update(['order' => $note->pivot->order + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.add_note_success'))
            ->withFragment('preparation');
    }

    public function moveUpNotesPreparation($locale, Lockouts $lockout, $note_id)
    {
        $note = $lockout->notesPreparation()->get()->where('id', $note_id)->first();

        $lockout->notesPreparation()->updateExistingPivot($note_id, ['order' => $note->pivot->order - 1]);

        $lockout->notesPreparation()->where('lockouts_notes.order', '=', $note->pivot->order - 1)->where('lockouts_notes.note_id', '!=', $note_id)->get()->each(function ($note) {
            $note->pivot->update(['order' => $note->pivot->order + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_note_success'))
            ->withFragment('preparation');
    }

    public function moveDownNotesPreparation($locale, Lockouts $lockout, $note_id)
    {
        $note = $lockout->notesPreparation()->get()->where('id', $note_id)->first();

        $lockout->notesPreparation()->updateExistingPivot($note_id, ['order' => $note->pivot->order + 1]);

        $lockout->notesPreparation()->where('lockouts_notes.order', '=', $note->pivot->order + 1)->where('lockouts_notes.note_id', '!=', $note_id)->get()->each(function ($note) {
            $note->pivot->update(['order' => $note->pivot->order - 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_note_success'))
            ->withFragment('preparation');
    }

    public function destroyNotesDeconsignation($locale, Lockouts $lockout, Notes $note)
    {
        $lockout->notesDeconsignation()->detach($note->id);

        // Réorganiser les ordres
        $lockout->notesDeconsignation()->orderBy('order')->get()->each(function ($note, $index) {
            $note->pivot->update(['order' => $index + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.delete_note_success'))
            ->withFragment('release');
    }

    public function destroyNotesPreparation($locale, Lockouts $lockout, Notes $note)
    {
        $lockout->notesPreparation()->detach($note->id);

        $lockout->notesPreparation()->orderBy('order')->get()->each(function ($note, $index) {
            $note->pivot->update(['order' => $index + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.delete_note_success'))
            ->withFragment('preparation');
    }

    public function storeTrades($locale, Lockouts $lockout, Request $request)
    {
        $validated = $request->validate([
            'trade_id' => 'required|exists:trades,id',
            'order' => 'nullable|integer|min:1',
        ]);

        if (isset($validated['order'])) {
            $nextOrder = intval($validated['order']);
        } else {
            $nextOrder = ($lockout->trades()->max('order') ?? 0) + 1;
        }

        $lockout->trades()->attach($validated['trade_id'], ['order' => $nextOrder]);

        $lockout->trades()->where('order', '>=', $nextOrder)->where('lockouts_trades.trade_id', '!=', $validated['trade_id'])->orderBy('order')->get()->each(function ($trade) {
            $trade->pivot->update(['order' => $trade->pivot->order + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.add_trade_success'))
            ->withFragment('business');
    }

    public function destroyTrade($locale, Lockouts $lockout, Trades $trade)
    {
        $lockout->trades()->detach($trade->id);
        $lockout->trades()->orderBy('order')->get()->each(function ($trade, $index) {
            $trade->pivot->update(['order' => $index + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.delete_trade_success'))
            ->withFragment('business');
    }

    public function moveUpTrade($locale, Lockouts $lockout, $trade_id)
    {
        $trade = $lockout->trades()->get()->where('id', $trade_id)->first();
        $lockout->trades()->updateExistingPivot($trade_id, ['order' => $trade->pivot->order - 1]);

        $lockout->trades()->where('lockouts_trades.order', '=', $trade->pivot->order - 1)->where('lockouts_trades.trade_id', '!=', $trade_id)->orderBy('order')->get()->each(function ($trade) {
            $trade->pivot->update(['order' => $trade->pivot->order + 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_trade_success'))
            ->withFragment('business');
    }

    public function moveDownTrade($locale, Lockouts $lockout, $trade_id)
    {
        $trade = $lockout->trades()->get()->where('id', $trade_id)->first();

        $lockout->trades()->updateExistingPivot($trade_id, ['order' => $trade->pivot->order + 1]);

        $lockout->trades()->where('lockouts_trades.order', '=', $trade->pivot->order + 1)->where('lockouts_trades.trade_id', '!=', $trade_id)->get()->each(function ($trade) {
            $trade->pivot->update(['order' => $trade->pivot->order - 1]);
        });

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.move_trade_success'))
            ->withFragment('business');
    }

    public function destroy($locale, Lockouts $lockout)
    {
        $lockout->delete();

        return redirect()->route('lockouts.index', app()->getLocale())
            ->with('success', trans('lockouts.message.delete_lockout_success'));
    }

    private function getDependencies()
    {
        return [
            'departments' => Department::where('company_id', auth()->user()->company_id)->get(),
            'subDepartments' => Subdepartment::where('company_id', auth()->user()->company_id)->get(),
            'locations' => Location::where('company_id', auth()->user()->company_id)->get(),
        ];
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $companyId = auth()->user()->company_id;
        $sortable = ['equipment_id', 'equipment_description', 'created_at'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : null;
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return Lockouts::query()
            ->where('company_id', $companyId)
            ->when($request->filled('id'), function ($query) use ($request) {
                $query->where('id', $request->integer('id'));
            })
            ->when($request->filled('equipment_id'), function ($query) use ($request) {
                $query->where('equipment_id', 'like', '%'.$request->input('equipment_id').'%');
            })
            ->when($request->filled('equipment_description'), function ($query) use ($request) {
                $query->where('equipment_description', 'like', '%'.$request->input('equipment_description').'%');
            })
            ->when($request->filled('equipment_location'), function ($query) use ($request) {
                $query->where('equipment_location', 'like', '%'.$request->input('equipment_location').'%');
            })
            ->when($request->filled('title'), function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->input('title').'%');
            })
            ->when(
                $request->filled('status') && array_key_exists($request->input('status'), Lockouts::STATUSES),
                function ($query) use ($request) {
                    $query->where('status', $request->input('status'));
                }
            )
            ->when($request->filled('created_at'), function ($query) use ($request) {
                $dates = explode('|', $request->input('created_at'));
                if (count($dates) === 2 && $dates[0] && $dates[1]) {
                    $query->whereBetween('created_at', [
                        $dates[0].' 00:00:00',
                        $dates[1].' 23:59:59',
                    ]);
                }
            })
            ->when($request->filled('location_id'), function ($query) use ($request) {
                $query->where('location_id', $request->integer('location_id'));
            })
            ->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where('department_id', $request->integer('department_id'));
            })
            ->when($request->filled('sub_department_id'), function ($query) use ($request) {
                $query->where('sub_department_id', $request->integer('sub_department_id'));
            })
            ->when($request->filled('created_by'), function ($query) use ($request) {
                $query->where('created_by', $request->integer('created_by'));
            })
            ->when($sortBy !== null && $sortBy !== 'created_at', function ($query) use ($sortBy, $sortDir) {
                $query->orderBy($sortBy, $sortDir);
            })
            ->when(
                $sortBy === 'created_at',
                fn ($query) => $query->orderBy('created_at', $sortDir),
                fn ($query) => $query->latest(),
            );
    }

    /**
     * @return array<string, string>
     */
    private function getExportColumns(): array
    {
        return [
            'id' => __('lockouts.table.id'),
            'code' => __('lockouts.table.code'),
            'version' => __('lockouts.table.version'),
            'equipment_id' => __('lockouts.table.equipment_id'),
            'equipment_description' => __('lockouts.table.equipment_description'),
            'equipment_location' => __('lockouts.table.equipment_location'),
            'title' => __('lockouts.table.title'),
            'status' => __('lockouts.table.status'),
            'created_at' => __('lockouts.date_de_creation'),
            'location' => __('lockouts.table.lieu_division'),
            'department' => __('lockouts.table.department'),
            'sub_department' => __('lockouts.table.sub_department'),
            'created_by' => __('lockouts.table.created_by'),
        ];
    }

    private function resolveExportColumnValue(Lockouts $lockout, string $column): string
    {
        return match ($column) {
            'id' => (string) $lockout->id,
            'code' => (string) ($lockout->code ?? ''),
            'version' => (string) ($lockout->version ?? ''),
            'equipment_id' => (string) ($lockout->equipment_id ?? ''),
            'equipment_description' => (string) ($lockout->equipment_description ?? ''),
            'equipment_location' => (string) ($lockout->equipment_location ?? ''),
            'title' => (string) ($lockout->title ?? ''),
            'status' => __('lockouts.status.'.$lockout->status),
            'created_at' => $lockout->created_at
                ? (string) $lockout->created_at
                : '',
            'location' => (string) ($lockout->location?->name ?? ''),
            'department' => (string) ($lockout->department?->name ?? ''),
            'sub_department' => (string) ($lockout->subDepartment?->name ?? ''),
            'created_by' => trim(($lockout->createdBy?->fname ?? '').' '.($lockout->createdBy?->lname ?? '')),
            default => '',
        };
    }

    private function duplicateLockout(Lockouts $lockout_parent, $isMerge = false)
    {
        $lockout = new Lockouts;

        $lockout->equipment_id = $this->getNewEquipmentId($lockout_parent->equipment_id, $isMerge);
        $lockout->equipment_description = $lockout_parent->equipment_description;
        $lockout->equipment_image = $lockout_parent->equipment_image;
        $lockout->code = $lockout_parent->code;
        $lockout->version = $lockout_parent->version;
        $lockout->equipment_location = $lockout_parent->equipment_location;
        $lockout->title = $lockout_parent->title;
        $lockout->status = 'draft';
        $lockout->location_id = $lockout_parent->location_id;
        $lockout->department_id = $lockout_parent->department_id;
        $lockout->sub_department_id = $lockout_parent->sub_department_id;

        $lockout->company_id = auth()->user()->company_id;
        $lockout->created_by = auth()->id();

        $lockout->linked_lockout_id = $lockout_parent->linked_lockout_id;
        $lockout->created_at = now();
        $lockout->updated_at = now();

        return $lockout;
    }

    private function getNewEquipmentId($oldName, $isMerge)
    {
        $concat = $isMerge ? '_merge' : '_copy';
        $newName = $oldName.$concat;
        if (str_contains($oldName, $concat)) {
            $index = 1;
            $newName = $oldName." ($index)";
        }

        return $newName;
    }

    private function duplicateEquipmentImage(?string $filename): string
    {
        if ($filename === null || $filename === '' || $filename === Lockouts::DEFAULT_IMAGE) {
            return Lockouts::DEFAULT_IMAGE;
        }

        $sourcePath = $this->resolveEquipmentImagePath($filename);
        $extension = pathinfo($filename, PATHINFO_EXTENSION) ?: 'png';
        $newImageName = time().'_'.uniqid().'.'.$extension;

        if ($sourcePath === null) {
            return $filename;
        }

        $destinationDir = public_path(Lockouts::STORAGE);
        if (! is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        $copied = copy($sourcePath, $destinationDir.DIRECTORY_SEPARATOR.$newImageName);

        return $copied ? $newImageName : $filename;
    }

    private function resolveEquipmentImagePath(string $filename): ?string
    {
        $filename = ltrim($filename, '/');
        $relative = Lockouts::STORAGE.'/'.$filename;

        $candidates = [
            public_path($relative),
            public_path('assets/lockouts/equipment/images/'.$filename),
            storage_path('app/'.$relative),
            storage_path('app/public/'.$relative),
            base_path($relative),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function duplicateLockoutTrades(Lockouts $lockout_parent, Lockouts $newLockout)
    {
        // Récupérer les trades du lockout parent
        $trades = DB::table('lockouts_trades')
            ->select('trade_id', 'order')
            ->where('lockout_id', $lockout_parent->id)
            ->orderBy('order')
            ->get();

        // Préparer les données pour l'insertion
        $tradesToInsert = $trades->map(function ($trade) use ($newLockout) {
            return [
                'lockout_id' => $newLockout->id,
                'trade_id' => $trade->trade_id,
                'order' => $trade->order,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        // Insérer les trades dans la nouvelle table
        if (! empty($tradesToInsert)) {
            DB::table('lockouts_trades')->insert($tradesToInsert);
        }
    }

    private function duplicateLockoutNotes(Lockouts $lockout_parent, Lockouts $newLockout)
    {
        // Récupérer les notes du lockout parent
        $notes = DB::table('lockouts_notes')
            ->select('note_id', 'order', 'type')
            ->where('lockout_id', $lockout_parent->id)
            ->orderBy('order')
            ->get();

        // Préparer les données pour l'insertion
        $notesToInsert = $notes->map(function ($note) use ($newLockout) {
            return [
                'lockout_id' => $newLockout->id,
                'note_id' => $note->note_id,
                'order' => $note->order,
                'type' => $note->type,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        // Insérer les notes dans la nouvelle table
        if (! empty($notesToInsert)) {
            DB::table('lockouts_notes')->insert($notesToInsert);
        }
    }

    private function duplicateLockoutDevices(Lockouts $lockout_parent, Lockouts $newLockout)
    {
        // Récupérer les items du lockout parent
        $items = DB::table('lockout_items')
            ->select('itemable_type', 'itemable_id', 'order', 'position_operation_id', 'position_cad_id', 'instruction_id', 'mechanism_id')
            ->where('lockout_id', $lockout_parent->id)
            ->orderBy('order')
            ->get();

        // Préparer les données pour l'insertion
        $itemsToInsert = $items->map(function ($item) use ($newLockout) {
            return [
                'lockout_id' => $newLockout->id,
                'itemable_type' => $item->itemable_type,
                'itemable_id' => $item->itemable_id,
                'order' => $item->order,
                'position_operation_id' => $item->position_operation_id,
                'position_cad_id' => $item->position_cad_id,
                'instruction_id' => $item->instruction_id,
                'mechanism_id' => $item->mechanism_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        // Insérer les items dans la nouvelle table
        if (! empty($itemsToInsert)) {
            DB::table('lockout_items')->insert($itemsToInsert);
        }
    }

    public function storeVerification($locale, Lockouts $lockout, Request $request)
    {
        if (! in_array($lockout->status, ['writed', 'verified'])) {
            return redirect()->back()->with('error', trans('lockouts.message.add_verifier_invalid_status'));
        }

        $validated = $request->validate([
            'verified_by' => 'required|exists:users,id',
            'verified_at' => 'required|date',
        ]);

        $user = User::where('id', $validated['verified_by'])
            ->where('company_id', auth()->user()->company_id)
            ->where('lockout_role', User::LOCKOUT_ROLE_CHECKER)
            ->first();

        if (is_null($user)) {
            return back()->withErrors(['verified_by' => trans('lockouts.message.verifier_not_found')])->withInput();
        }

        $existingVerification = LockoutVerification::where('lockout_id', $lockout->id)
            ->where('user_id', $validated['verified_by'])
            ->where('is_deleted', false)
            ->first();

        if ($existingVerification) {
            return back()->withErrors(['verified_by' => trans('lockouts.message.verifier_already_exists')])->withInput();
        }

        $lockoutVerification = new LockoutVerification;
        $lockoutVerification->user_id = $validated['verified_by'];
        $lockoutVerification->lockout_id = $lockout->id;
        $lockoutVerification->date_verified = $validated['verified_at'];
        $lockoutVerification->is_deleted = false;
        $lockoutVerification->save();

        if ($lockout->status === 'writed') {
            $lockout->status = 'verified';
            $lockout->save();
        }

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_AJOUT_VERIFICATEUR,
            LockoutHistory::OBJECT_LOCKOUT,
            $lockout->id,
            'Ajout du vérificateur '.$user->fullname
        );

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.add_verifier_success'))
            ->withFragment('header');
    }

    public function destroyVerification($locale, Lockouts $lockout, LockoutVerification $verification, Request $request)
    {
        $validated = $request->validate([
            'comment_delete' => 'required|string|max:1000',
        ], [
            'comment_delete.required' => trans('lockouts.validation.comment_delete_required'),
            'comment_delete.max' => trans('lockouts.validation.comment_delete_max'),
        ]);

        // Vérifier que la vérification appartient bien à ce lockout
        if ($verification->lockout_id !== $lockout->id) {
            return redirect()->back()->with('error', trans('lockouts.message.verification_not_found'));
        }

        // Mettre à jour le commentaire avant suppression
        $verification->comment_delete = $validated['comment_delete'];
        $verification->save();

        // Supprimer la vérification (soft delete)
        $verification->delete();

        // Si c'était la dernière vérification, remettre le statut à 'writed'
        if ($lockout->status == 'verified') {
            $remainingVerifications = LockoutVerification::where('lockout_id', $lockout->id)
                ->where('is_deleted', false)
                ->count();

            if ($remainingVerifications == 0) {
                $lockout->status = 'writed';
                $lockout->save();
            }
        }

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.delete_verification_success'))
            ->withFragment('header');
    }

    public function storeApprover($locale, Lockouts $lockout, Request $request)
    {
        if ($lockout->status !== 'verified') {
            return redirect()->back()->with('error', trans('lockouts.message.add_approver_invalid_status'));
        }

        $validated = $request->validate([
            'approved_by' => 'required|exists:users,id',
            'approved_at' => 'required|date',
        ]);

        $user = User::where('id', $validated['approved_by'])
            ->where('company_id', auth()->user()->company_id)
            ->where('lockout_role', User::LOCKOUT_ROLE_APPROVER)
            ->first();

        if (is_null($user)) {
            return back()->withErrors(['approved_by' => trans('lockouts.message.approver_not_found')])->withInput();
        }

        $lockout->status = 'approved';
        $lockout->approved_by = $validated['approved_by'];
        $lockout->approved_at = $validated['approved_at'];
        $lockout->save();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_AJOUT_APPROBATEUR,
            LockoutHistory::OBJECT_LOCKOUT,
            $lockout->id,
            'Approbation par '.$user->fullname
        );

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.add_approver_success'))
            ->withFragment('header');
    }

    public function deleteApprover($locale, Lockouts $lockout)
    {
        $lockout->status = 'verified';
        $lockout->approved_by = null;
        $lockout->approved_at = null;
        $lockout->save();

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.delete_approver_success'));
    }

    public function storeNoteVerification($locale, Lockouts $lockout, Request $request)
    {
        $validated = $request->validate([
            'note' => 'required|string|max:1000',
            'user' => 'required|string|max:255',
        ]);

        $lockoutNoteVerification = new LockoutNoteVerification;
        $lockoutNoteVerification->note = $validated['note'];
        $lockoutNoteVerification->user = $validated['user'];
        $lockoutNoteVerification->date = now();
        $lockoutNoteVerification->state = 0;
        $lockoutNoteVerification->lockout_id = $lockout->id;
        $lockoutNoteVerification->save();

        return redirect()->route('lockouts.configure', [$locale, $lockout])
            ->with('success', trans('lockouts.message.store_note_verification_success'));
    }

    public function statistics($locale)
    {
        // Récupérer la compagnie de l'utilisateur connecté
        $companyId = Auth::user()->company_id ?? 1; // Fallback si pas de company_id

        // Statistiques pour la compagnie actuelle
        $statistics = [
            'lockouts_count' => Lockouts::where('company_id', $companyId)->count(),
            'devices_count' => Devices::where('company_id', $companyId)->count(),
            'notes_count' => Notes::where('company_id', $companyId)->count(),
            'mechanisms_count' => Mechanisms::where('company_id', $companyId)->count(),
            'energies_count' => Energies::where('company_id', $companyId)->count(),
            'trades_count' => Trades::where('company_id', $companyId)->count(),
            'positions_count' => Positions::where('company_id', $companyId)->count(),
            'instructions_count' => Instructions::where('company_id', $companyId)->count(),
        ];

        // Données pour le graphique en secteurs des statuts
        $statusData = Lockouts::where('company_id', $companyId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // Préparer les données pour Chart.js
        $chartData = [
            'labels' => [],
            'data' => [],
            'colors' => [],
        ];

        $statusColors = [
            'draft' => '#d5cea9',
            'writed' => '#0074ba',
            'verified' => '#f0ec26',
            'approved' => '#23c260',
            'in_verification' => '#ff6b6b',
        ];

        foreach ($statusData as $status => $count) {
            $chartData['labels'][] = __('lockouts.status.'.$status);
            $chartData['data'][] = $count;
            $chartData['colors'][] = $statusColors[$status] ?? '#6c757d';
        }

        // Récupérer les informations de la compagnie
        $company = Company::find($companyId);
        $departments = Department::where('company_id', $companyId)->get();

        $departmentCharts = [];
        foreach ($departments as $department) {

            $statusData = Lockouts::where('company_id', $companyId)
                ->where('department_id', $department->id)
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
                ->pluck('count', 'status')
                ->toArray();

            foreach ($statusData as $status => $count) {
                $departmentCharts[$department->id]['labels'][] = __('lockouts.status.'.$status);
                $departmentCharts[$department->id]['data'][] = $count;
                $departmentCharts[$department->id]['colors'][] = $statusColors[$status] ?? '#6c757d';
            }
        }

        return view('lockouts.statistics', compact('statistics', 'chartData', 'company', 'departments', 'departmentCharts'));
    }

    public function users(Request $request)
    {
        $users = $this->buildUsersIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('lockouts.users', [
            'users' => $users,
            'exportColumns' => $this->getUsersExportColumns(),
        ]);
    }

    public function exportUsers(ExportLockoutsUsersRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getUsersExportColumns(), array_flip($selectedColumns));

        $rows = [array_values($columnLabels)];
        foreach ($this->buildUsersIndexQuery($request)->get() as $user) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = match ($column) {
                    'uid' => (string) ($user->uid ?? ''),
                    'name' => trim(($user->fname ?? '').' '.($user->lname ?? '')),
                    'fname' => (string) ($user->fname ?? ''),
                    'lname' => (string) ($user->lname ?? ''),
                    'is_lockout_resp' => $user->is_lockout_resp ? '1' : '0',
                    'lockout_role' => match ($user->lockout_role) {
                        User::LOCKOUT_ROLE_CHECKER => __('lockouts.role.checker'),
                        User::LOCKOUT_ROLE_APPROVER => __('lockouts.role.approver'),
                        default => '',
                    },
                    default => '',
                };
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'lockouts_users', $format, 'Users');
    }

    private function buildUsersIndexQuery(Request $request): Builder
    {
        $sortable = ['uid', 'fname', 'lname', 'is_lockout_resp', 'lockout_role'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'lname';
        $sortDir = $request->input('sort_dir') === 'desc' ? 'desc' : 'asc';

        return User::query()
            ->where('company_id', auth()->user()->company_id)
            ->where('is_deleted', 0)
            ->whereIn('status', User::STATUSES_ACTIVE)
            ->when($request->filled('uid'), fn ($q) => $q->where('uid', 'like', '%'.$request->input('uid').'%'))
            ->when($request->filled('fname'), fn ($q) => $q->where('fname', 'like', '%'.$request->input('fname').'%'))
            ->when($request->filled('lname'), fn ($q) => $q->where('lname', 'like', '%'.$request->input('lname').'%'))
            ->when($request->filled('is_lockout_resp'), fn ($q) => $q->where('is_lockout_resp', (bool) $request->integer('is_lockout_resp')))
            ->when($request->filled('lockout_role'), function ($q) use ($request) {
                if ($request->input('lockout_role') === 'none') {
                    $q->whereNull('lockout_role');
                } else {
                    $q->where('lockout_role', $request->input('lockout_role'));
                }
            })
            ->orderBy($sortBy, $sortDir);
    }

    /**
     * @return array<string, string>
     */
    private function getUsersExportColumns(): array
    {
        return [
            'uid' => __('lockouts.table.matricule'),
            'name' => __('lockouts.table.name'),
            'fname' => __('lockouts.table.first_name'),
            'lname' => __('lockouts.table.last_name'),
            'is_lockout_resp' => __('lockouts.table.is_lockout_resp'),
            'lockout_role' => __('lockouts.table.lockout_role'),
        ];
    }

    public function usersEdit($locale, $user)
    {
        $user = User::findOrFail($user);

        return view('lockouts.users.edit', compact('user'));
    }

    public function usersUpdate(Request $request, $locale, $user)
    {
        $user = User::findOrFail($user);

        $request->validate([
            'is_lockout_resp' => 'nullable|boolean',
            'lockout_role' => 'nullable|in:'.User::LOCKOUT_ROLE_CHECKER.','.User::LOCKOUT_ROLE_APPROVER,
        ]);

        $user->update([
            'is_lockout_resp' => $request->has('is_lockout_resp') ? 1 : 0,
            'lockout_role' => $request->input('lockout_role') ?: null,
        ]);

        return redirect()->route('lockouts.users', [app()->getLocale()])
            ->with('success', __('lockouts.message.update_user_success'));
    }
}
