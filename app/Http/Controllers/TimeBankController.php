<?php

namespace App\Http\Controllers;

use App\Models\TimeBank;
use App\Models\TimeBankGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class TimeBankController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $qb_time_banks_groups = TimeBankGroup::where('company_id', $this->company->id);
        $name = $request->input('name') ?? $request->name;
        $request_data = $request->all();
        Session::put('time_bank_filter', $request_data);
        
        if ($name)
        {
            $qb_time_banks_groups = $qb_time_banks_groups->where('name', 'like', '%' . $name . '%');
            $qb_time_banks_groups = $qb_time_banks_groups->orWhere('description', 'like', '%' . $name . '%');
        }

        $time_banks_groups = $qb_time_banks_groups->paginate($this->setting->paginate);

        $result = TimeBank::selectRaw('
            SUM(spent) AS total_spent,
            SUM(estimated) AS total_estimated
        ')->where('company_id', $this->company->id)->first();
        $total_spent = $result->total_spent;
        $total_estimated = $result->total_estimated;

        $result = TimeBankGroup::selectRaw('
            SUM(global) AS total_global
        ')->where('company_id', $this->company->id)->first();
        $total_global = $result->total_global;
        $total_remaining = $total_global - $total_spent;

        $states = [1 => __('other.to_do'), 2 => __('other.in_progress'), 3 => __('other.completed')];

        $data = compact('time_banks_groups', 'states', 'name', 'total_spent', 'total_estimated', 'total_global', 'total_remaining');

        return view('other.time-bank', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $id = $request->id;

        $time_bank = TimeBank::find($id);
        if ($time_bank)
        {
            $this->check_company($time_bank);
            $time_bank->name_group = $time_bank->time_bank_group->name;
        }
        else
        {
            $this->not_found();
        }

        return $time_bank;
    }

    /**
     * edit_group
     */
    public function edit_group(Request $request)
    {
        $id = $request->id;

        $time_bank_group = TimeBankGroup::find($id);
        if ($time_bank_group)
        {
            $this->check_company($time_bank_group);
        }
        else
        {
            $this->not_found();
        }

        return $time_bank_group;
    }

    /**
     * store
     */
    public function store(Request $request)
    {
        $id = $request->input('id') ?? null;
        $group_id = $request->input('group_id') ?? null;
        $name = $request->input('name') ?? null;
        $state = $request->input('state') ?? null;
        $spent = $request->input('spent') ?? null;
        $estimated = $request->input('estimated') ?? null;

        if ($id)
        {
            $time_bank = TimeBank::find($id);
            if ($time_bank)
            {
                $this->check_company($time_bank);
            }
            else
            {
                $this->not_found();
            }
        }
        else 
        {
            $time_bank = new TimeBank();
            $time_bank->company_id = $this->company->id;
            $time_bank->time_bank_group_id = $group_id;
        }

        $time_bank->name = $name;
        $time_bank->state = $state;
        $time_bank->spent = $spent;
        $time_bank->estimated = $estimated;
        $time_bank->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }
    
    /**
     * store_group
     */
    public function store_group(Request $request)
    {
        $id = $request->input('id') ?? null;
        $name = $request->input('name') ?? null;
        $description = $request->input('description') ?? null;
        $global = $request->input('global') ?? null;

        if ($id)
        {
            $time_bank_group = TimeBankGroup::find($id);
            if ($time_bank_group)
            {
                $this->check_company($time_bank_group);
            }
            else
            {
                $this->not_found();
            }
        }
        else 
        {
            $time_bank_group = new TimeBankGroup();
            $time_bank_group->company_id = $this->company->id;
        }

        $time_bank_group->name = $name;
        $time_bank_group->description = $description;
        $time_bank_group->global = $global;
        $time_bank_group->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $time_bank = TimeBank::find($id);
        if ($time_bank) 
        {
            $this->check_company($time_bank);
            $time_bank->delete();
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }

    /**
     * destroy_group
     */
    public function destroy_group(Request $request)
    {
        $id = $request->id;
        $time_bank_group = TimeBankGroup::find($id);
        if ($time_bank_group) 
        {
            $this->check_company($time_bank_group);
            $time_bank_group->delete();
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }

    /**
     * export
     */
    public function export(Request $request)
    {
        $format = $request->input('format', 'xlsx');

        $qb_time_banks_groups = TimeBankGroup::where('company_id', $this->company->id);
        $request_data = Session::get('time_bank_filter', []);
        $name = $request_data['name'] ?? '';

        $states = [1 => __('other.to_do'), 2 => __('other.in_progress'), 3 => __('other.completed')];

        if ($name) {
            $qb_time_banks_groups = $qb_time_banks_groups
                ->where('name', 'like', '%' . $name . '%')
                ->orWhere('description', 'like', '%' . $name . '%');
        }

        $time_banks_groups = $qb_time_banks_groups->get();

        $filename = "export_time_bank_" . date('Ymd_His');

        // ── XLSX ────────────────────────────────────────────────────────────────
        if ($format === 'xlsx') {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Banque de temps');

            // Styles réutilisables
            $styleHeader = [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
                'fill'      => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => ['argb' => 'FF2E4057']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                                  'color' => ['argb' => 'FFAAAAAA']]],
            ];
            $styleGroup = [
                'font'      => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => ['argb' => 'FF1976D2']],
                'borders'   => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                                  'color' => ['argb' => 'FFAAAAAA']]],
            ];
            $styleSubtask = [
                'fill'    => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                              'startColor' => ['argb' => 'FFF5F5F5']],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                               'color' => ['argb' => 'FFDDDDDD']]],
            ];
            $styleGroupTotal = [
                'font'    => ['bold' => true, 'italic' => true, 'color' => ['argb' => 'FF1976D2']],
                'fill'    => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                              'startColor' => ['argb' => 'FFE3F2FD']],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                               'color' => ['argb' => 'FFAAAAAA']]],
            ];
            $styleTotal = [
                'font'      => ['bold' => true, 'size' => 12, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => ['argb' => 'FF1B5E20']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                                                  'color' => ['argb' => 'FF000000']]],
            ];

            // En-têtes
            $row = 1;
            $cols = ['A' => __('other.task_name'), 'B' => __('other.state'),
                     'C' => __('other.time_spent'), 'D' => __('other.estimated_time'),
                     'E' => __('other.remaining_time'), 'F' => __('other.global_time')];
            foreach ($cols as $col => $label) {
                $sheet->setCellValue($col . $row, $label);
            }
            $sheet->getStyle('A1:F1')->applyFromArray($styleHeader);
            $sheet->getRowDimension(1)->setRowHeight(22);

            $row = 2;
            $grand_total_spent     = 0;
            $grand_total_estimated = 0;
            $grand_total_remaining = 0;
            $grand_total_global    = 0;

            foreach ($time_banks_groups as $group) {
                // ── Ligne tâche parente ──────────────────────────────────────
                $group_spent     = 0;
                $group_estimated = 0;
                $group_global    = (float) $group->global;

                foreach ($group->time_banks as $task) {
                    $group_spent     += (float) $task->spent;
                    $group_estimated += (float) $task->estimated;
                }
                $group_remaining = $group_global - $group_spent;

                $sheet->setCellValue('A' . $row, '▶  ' . $group->name);
                $sheet->setCellValue('B' . $row, $group->description ?? '');
                $sheet->setCellValue('C' . $row, $group_spent);
                $sheet->setCellValue('D' . $row, $group_estimated);
                $sheet->setCellValue('E' . $row, $group_remaining);
                $sheet->setCellValue('F' . $row, $group_global);
                $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray($styleGroup);
                $sheet->getRowDimension($row)->setRowHeight(20);
                $row++;

                // ── Sous-tâches ──────────────────────────────────────────────
                foreach ($group->time_banks as $task) {
                    $task_remaining = (float) $task->estimated - (float) $task->spent;
                    $sheet->setCellValue('A' . $row, '    • ' . $task->name);
                    $sheet->setCellValue('B' . $row, $states[$task->state] ?? '');
                    $sheet->setCellValue('C' . $row, (float) $task->spent);
                    $sheet->setCellValue('D' . $row, (float) $task->estimated);
                    $sheet->setCellValue('E' . $row, $task_remaining);
                    $sheet->setCellValue('F' . $row, '');
                    $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray($styleSubtask);
                    $row++;
                }

                // ── Sous-total groupe ────────────────────────────────────────
                $sheet->setCellValue('A' . $row, '    ' . __('app.total') . ' : ' . $group->name);
                $sheet->setCellValue('B' . $row, '');
                $sheet->setCellValue('C' . $row, $group_spent);
                $sheet->setCellValue('D' . $row, $group_estimated);
                $sheet->setCellValue('E' . $row, $group_remaining);
                $sheet->setCellValue('F' . $row, $group_global);
                $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray($styleGroupTotal);
                $row++;

                // Ligne vide entre groupes
                $row++;

                $grand_total_spent     += $group_spent;
                $grand_total_estimated += $group_estimated;
                $grand_total_remaining += $group_remaining;
                $grand_total_global    += $group_global;
            }

            // ── TOTAL GLOBAL ─────────────────────────────────────────────────
            $sheet->setCellValue('A' . $row, strtoupper(__('app.total')) . ' GLOBAL');
            $sheet->setCellValue('B' . $row, '');
            $sheet->setCellValue('C' . $row, $grand_total_spent);
            $sheet->setCellValue('D' . $row, $grand_total_estimated);
            $sheet->setCellValue('E' . $row, $grand_total_remaining);
            $sheet->setCellValue('F' . $row, $grand_total_global);
            $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray($styleTotal);
            $sheet->getRowDimension($row)->setRowHeight(24);

            // Largeur automatique
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $writer   = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $tempPath = tempnam(sys_get_temp_dir(), 'timebank_') . '.xlsx';
            $writer->save($tempPath);

            return Response::download($tempPath, $filename . '.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend();
        }

        // ── CSV : UTF-8 BOM ──────────────────────────────────────────────────
        $tempPath = tempnam(sys_get_temp_dir(), 'timebank_') . '.csv';
        $handle   = fopen($tempPath, 'w');
        fwrite($handle, "\xEF\xBB\xBF"); // BOM UTF-8

        $sep = ';';
        $line = fn(array $row) => fputcsv($handle, $row, $sep);

        // En-têtes
        $line([
            __('other.task_name'),
            __('other.state'),
            __('other.time_spent'),
            __('other.estimated_time'),
            __('other.remaining_time'),
            __('other.global_time'),
        ]);

        $grand_total_spent     = 0;
        $grand_total_estimated = 0;
        $grand_total_remaining = 0;
        $grand_total_global    = 0;

        foreach ($time_banks_groups as $group) {
            $group_spent     = 0;
            $group_estimated = 0;
            $group_global    = (float) $group->global;

            foreach ($group->time_banks as $task) {
                $group_spent     += (float) $task->spent;
                $group_estimated += (float) $task->estimated;
            }
            $group_remaining = $group_global - $group_spent;

            // Tâche parente
            $line(['>>> ' . strtoupper($group->name), '', $group_spent, $group_estimated, $group_remaining, $group_global]);

            // Sous-tâches
            foreach ($group->time_banks as $task) {
                $line([
                    '    ' . $task->name,
                    $states[$task->state] ?? '',
                    (float) $task->spent,
                    (float) $task->estimated,
                    (float) $task->estimated - (float) $task->spent,
                    '',
                ]);
            }

            // Sous-total
            $line(['--->' . __('app.total') . ' : ' . $group->name, '', $group_spent, $group_estimated, $group_remaining, $group_global]);
            $line([]); // ligne vide

            $grand_total_spent     += $group_spent;
            $grand_total_estimated += $group_estimated;
            $grand_total_remaining += $group_remaining;
            $grand_total_global    += $group_global;
        }

        // Total global
        $line([strtoupper(__('app.total')) . ' GLOBAL', '', $grand_total_spent, $grand_total_estimated, $grand_total_remaining, $grand_total_global]);

        fclose($handle);

        return Response::download($tempPath, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ])->deleteFileAfterSend();
    }
}
