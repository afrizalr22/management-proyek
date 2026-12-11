<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\WorkCompletionReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class WorkCompletionReportPdfController extends Controller
{
    public function __invoke(
        WorkCompletionReport $report,
        string $mode
    ) {
        $pdf = Pdf::loadView('pdf.work-completion-report', [
            'report' => $report,
            'data' => $report->document_data,
        ])->setPaper('a4');

        $filename = str_replace(
            '/',
            '-',
            $report->report_number
        ) . '.pdf';

        return $mode === 'download'
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }

    public function signed(
        WorkCompletionReport $report,
        string $mode
    ) {
        abort_unless(
            in_array($mode, ['preview', 'download'], true),
            404
        );

        $path = $report->signed_pdf_path;

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404,
            'BAPP bertanda tangan tidak ditemukan.'
        );

        $absolutePath = Storage::disk('local')->path($path);

        $filename = str_replace(
            '/',
            '-',
            $report->report_number
        ) . '-signed.pdf';

        if ($mode === 'download') {
            return response()->download(
                $absolutePath,
                $filename,
                [
                    'Content-Type' => 'application/pdf',
                ]
            );
        }

        return response()->file(
            $absolutePath,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]
        );
    }
}