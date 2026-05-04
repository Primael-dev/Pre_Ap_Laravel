<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pointage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'manager'])) {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $mois = (int) $request->get('mois', Carbon::now()->month);
        $annee = (int) $request->get('annee', Carbon::now()->year);

        return view('reports.index', compact('mois', 'annee'));
    }

    private function calculerPresences(int $mois, int $annee): array
    {
        $employes = User::where('is_approved', true)->get();
        $data = [];

        foreach ($employes as $emp) {
            $pointages = Pointage::where('employee_id', $emp->id)
                ->whereMonth('date', $mois)
                ->whereYear('date', $annee)
                ->get();

            $dates = $pointages->pluck('date')->unique();
            $jours = 0;
            $heuresTotal = 0;

            foreach ($dates as $date) {
                $arrivee = $pointages->where('type', 'arrivee')->where('date', $date)->first();
                $depart = $pointages->where('type', 'depart')->where('date', $date)->first();

                if ($arrivee && $depart) {
                    $jours++;
                    $diffHeures = Carbon::parse($arrivee->timestamp)
                        ->diffInMinutes(Carbon::parse($depart->timestamp)) / 60;
                    $heuresReelles = $diffHeures - 2;
                    $heuresTotal += max(0, $heuresReelles);
                }
            }

            $data[] = [
                'nom'        => $emp->full_name,
                'department' => $emp->department ?? '—',
                'jours'      => $jours,
                'heures'     => round($heuresTotal, 2),
            ];
        }

        return $data;
    }

    public function exportExcel(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'manager'])) {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $mois = (int) $request->get('mois', Carbon::now()->month);
        $annee = (int) $request->get('annee', Carbon::now()->year);
        $data = $this->calculerPresences($mois, $annee);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle("Presences {$mois}-{$annee}");

        // Headers
        $headers = ['Employé', 'Département', 'Jours travaillés', 'Heures travaillées'];
        $sheet->fromArray($headers, null, 'A1');

        // Style headers
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '111111'],
            ],
        ];
        $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

        // Data
        $row = 2;
        foreach ($data as $line) {
            $sheet->setCellValue("A{$row}", $line['nom']);
            $sheet->setCellValue("B{$row}", $line['department']);
            $sheet->setCellValue("C{$row}", $line['jours']);
            $sheet->setCellValue("D{$row}", $line['heures']);
            $row++;
        }

        // Auto width
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        $filename = "presences_{$mois}_{$annee}.xlsx";
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function exportCsv(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'manager'])) {
            return redirect()->route('dashboard.index')->with('error', 'Accès refusé.');
        }

        $mois = (int) $request->get('mois', Carbon::now()->month);
        $annee = (int) $request->get('annee', Carbon::now()->year);
        $data = $this->calculerPresences($mois, $annee);

        $filename = "presences_{$mois}_{$annee}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Employé', 'Département', 'Jours travaillés', 'Heures travaillées']);
            foreach ($data as $line) {
                fputcsv($handle, [
                    $line['nom'],
                    $line['department'],
                    $line['jours'],
                    $line['heures'],
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}