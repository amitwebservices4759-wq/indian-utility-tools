<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use setasign\Fpdi\Fpdi;
use Throwable;

class PdfToolController extends Controller
{
    public function merge(): View
    {
        return view('pages.pdf-tools.merge-pdf');
    }

    public function mergeFiles(Request $request)
    {
        $request->validate([
            'pdf_files' => ['required', 'array', 'min:2', 'max:10'],
            'pdf_files.*' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'pdf_files.required' => 'Please select PDF files.',
            'pdf_files.min' => 'Please select at least 2 PDF files.',
            'pdf_files.max' => 'You can merge a maximum of 10 PDF files.',
            'pdf_files.*.mimes' => 'Only PDF files are allowed.',
            'pdf_files.*.max' => 'Each PDF file must be 20 MB or smaller.',
        ]);

        try {
            $pdf = new Fpdi();

            foreach ($request->file('pdf_files') as $file) {
                $pageCount = $pdf->setSourceFile($file->getRealPath());

                for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
                    $templateId = $pdf->importPage($pageNumber);
                    $pageSize = $pdf->getTemplateSize($templateId);

                    $pdf->AddPage(
                        $pageSize['orientation'],
                        [$pageSize['width'], $pageSize['height']]
                    );

                    $pdf->useTemplate($templateId);
                }
            }

            $mergedPdf = $pdf->Output('S');

            return response($mergedPdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="merged.pdf"',
                'Content-Length' => strlen($mergedPdf),
                'Cache-Control' => 'private, no-store, max-age=0',
            ]);

        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'pdf_files' => 'Unable to merge these PDFs. Check that the files are valid, not password-protected, and try again.',
            ]);
        }
    }
}
