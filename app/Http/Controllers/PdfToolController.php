<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use Illuminate\View\View;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;
use setasign\Fpdi\PdfReader\PdfReader;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Throwable;
use ZipArchive;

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

    public function split()
    {
        return view('pages.pdf-tools.split-pdf');
    }

    public function splitFiles(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes' => 'Only PDF files are allowed.',
            'pdf_file.max' => 'The PDF file must be 20 MB or smaller.',
        ]);

        $tempDirectory = storage_path(
            'app/private/pdf-split/' . uniqid('split_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $uploadedPath = $request->file('pdf_file')->getRealPath();

            // Get total pages.
            $source = new Fpdi();
            $totalPages = $source->setSourceFile($uploadedPath);

            if ($totalPages < 2) {
                throw new \RuntimeException(
                    'This PDF contains only one page. At least two pages are required.'
                );
            }

            $zipPath = $tempDirectory . '/split-pdf.zip';

            $zip = new ZipArchive();

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Unable to create ZIP file.');
            }

            // Create one PDF for every page.
            for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++) {
                $pagePdf = new Fpdi();

                $pagePdf->setSourceFile($uploadedPath);

                $templateId = $pagePdf->importPage($pageNumber);
                $pageSize = $pagePdf->getTemplateSize($templateId);

                $pagePdf->AddPage(
                    $pageSize['orientation'],
                    [$pageSize['width'], $pageSize['height']]
                );

                $pagePdf->useTemplate($templateId);

                $pagePath = $tempDirectory . '/page-' . $pageNumber . '.pdf';

                $pagePdf->Output('F', $pagePath);

                $zip->addFile(
                    $pagePath,
                    'page-' . $pageNumber . '.pdf'
                );
            }

            $zip->close();

            // Remove temporary PDFs; only the ZIP is needed for download.
            foreach (glob($tempDirectory . '/page-*.pdf') as $pageFile) {
                @unlink($pageFile);
            }

            // Clean the remaining temporary directory after the response.
            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($zipPath, 'split-pdf.zip')
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            report($exception);

            File::deleteDirectory($tempDirectory);

            return back()->withErrors([
                'pdf_file' => config('app.debug')
                    ? 'PDF Error: ' . $exception->getMessage()
                    : 'Unable to split this PDF. Please check the file and try again.',
            ]);
        }
    }

    public function compress()
    {
        return view('pages.pdf-tools.compress-pdf');
    }

    public function compressFile(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'quality'  => ['required', 'in:low,recommended,high'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes'    => 'Only PDF files are allowed.',
            'pdf_file.max'      => 'Maximum PDF file size is 20 MB.',
            'quality.required'  => 'Please select compression quality.',
            'quality.in'        => 'Invalid compression option.',
        ]);

        $tempDirectory = storage_path(
            'app/private/pdf-compress/' . uniqid('compress_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $inputPath  = $request->file('pdf_file')->getRealPath();
            $outputPath = $tempDirectory . '/compressed.pdf';

            // Re-render every page through FPDI to strip redundant objects,
            // metadata, and embedded thumbnails — a pure-PHP compression pass.
            $pdf = new Fpdi();
            $pdf->SetCompression(true);
            $totalPages = $pdf->setSourceFile($inputPath);

            for ($page = 1; $page <= $totalPages; $page++) {
                $tpl      = $pdf->importPage($page);
                $pageSize = $pdf->getTemplateSize($tpl);

                $pdf->AddPage(
                    $pageSize['orientation'],
                    [$pageSize['width'], $pageSize['height']]
                );

                $pdf->useTemplate($tpl);
            }

            $pdf->Output('F', $outputPath);

            if (!file_exists($outputPath) || filesize($outputPath) === 0) {
                throw new \RuntimeException('The compressed PDF is empty.');
            }

            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'compressed.pdf', [
                    'Content-Type'  => 'application/pdf',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            report($exception);

            File::deleteDirectory($tempDirectory);

            return back()->withInput()->withErrors([
                'pdf_file' => config('app.debug')
                    ? 'PDF Error: ' . $exception->getMessage()
                    : 'Unable to compress this PDF. Please try another file.',
            ]);
        }
    }

    public function pdfToWord()
    {
        return view('pages.pdf-tools.pdf-to-word');
    }

    public function convertToWord(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes'    => 'Only PDF files are allowed.',
            'pdf_file.max'      => 'Maximum PDF file size is 20 MB.',
        ]);

        $tempDirectory = storage_path(
            'app/private/pdf-to-word/' . uniqid('convert_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $inputPath  = $request->file('pdf_file')->getRealPath();
            $outputPath = $tempDirectory . '/converted.docx';

            // Use PdfReader directly to extract text — no FPDI subclass needed.
            $reader     = new PdfReader(new \setasign\Fpdi\PdfParser\PdfParser(
                StreamReader::createByFile($inputPath)
            ));
            $totalPages = $reader->getPageCount();

            $phpWord   = new PhpWord();
            $section   = $phpWord->addSection();
            $fontStyle = ['size' => 11, 'name' => 'Arial'];

            for ($page = 1; $page <= $totalPages; $page++) {
                $text = $reader->getPage($page)->getContentStream();
                $text = $this->extractTextFromStream($text);

                if ($page > 1) {
                    $section->addPageBreak();
                }

                foreach (explode("\n", $text) as $line) {
                    $line = trim($line);
                    if ($line !== '') {
                        $section->addText(htmlspecialchars($line, ENT_XML1), $fontStyle);
                    } else {
                        $section->addTextBreak();
                    }
                }
            }

            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($outputPath);

            if (!file_exists($outputPath) || filesize($outputPath) === 0) {
                throw new \RuntimeException('The generated Word file is empty.');
            }

            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'converted-document.docx', [
                    'Content-Type'  => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            report($exception);

            File::deleteDirectory($tempDirectory);

            return back()->withErrors([
                'pdf_file' => config('app.debug')
                    ? 'Conversion Error: ' . $exception->getMessage()
                    : 'Unable to convert this PDF. Please try another file.',
            ]);
        }
    }

    private function extractTextFromStream(string $content): string
    {
        $text = '';

        // Extract text between BT...ET blocks.
        preg_match_all('/BT(.*?)ET/s', $content, $blocks);

        foreach ($blocks[1] as $block) {
            // Match Tj, TJ, and ' operators.
            preg_match_all('/\(([^)]*)\)\s*(?:Tj|\')|\[([^\]]*)\]\s*TJ/', $block, $matches);

            foreach ($matches[0] as $match) {
                if (preg_match('/\(([^)]*)\)/', $match, $m)) {
                    $text .= $m[1];
                } elseif (preg_match('/\[(.*)\]\s*TJ/s', $match, $m)) {
                    preg_match_all('/\(([^)]*)\)/', $m[1], $parts);
                    $text .= implode('', $parts[1]);
                }
            }

            $text .= "\n";
        }

        return $text;
    }

    public function wordToPdf()
    {
        return view('pages.pdf-tools.word-to-pdf');
    }

    public function convertWordToPdf(Request $request)
    {
        $request->validate([
            'word_file' => ['required', 'file', 'mimes:doc,docx', 'max:20480'],
        ], [
            'word_file.required' => 'Please select a Word document.',
            'word_file.mimes'    => 'Only DOC and DOCX files are allowed.',
            'word_file.max'      => 'Maximum file size is 20 MB.',
        ]);

        $tempDirectory = storage_path(
            'app/private/word-to-pdf/' . uniqid('convert_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $file      = $request->file('word_file');
            $extension = strtolower($file->getClientOriginalExtension());
            $inputPath = $tempDirectory . '/document.' . $extension;
            $outputPath = $tempDirectory . '/document.pdf';

            $file->move($tempDirectory, 'document.' . $extension);

            // Load the Word document and extract text using PhpWord.
            $phpWord  = IOFactory::load($inputPath);
            $pdf      = new \FPDF();
            $pdf->SetMargins(15, 15, 15);
            $pdf->SetAutoPageBreak(true, 15);
            $pdf->AddPage();
            $pdf->SetFont('Helvetica', '', 11);

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    $this->writePdfElement($pdf, $element);
                }
            }

            $pdf->Output('F', $outputPath);

            if (!file_exists($outputPath) || filesize($outputPath) === 0) {
                throw new \RuntimeException('Generated PDF is empty.');
            }

            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'converted-document.pdf', [
                    'Content-Type'  => 'application/pdf',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            report($exception);

            File::deleteDirectory($tempDirectory);

            return back()->withErrors([
                'word_file' => config('app.debug')
                    ? 'Conversion Error: ' . $exception->getMessage()
                    : 'Unable to convert this Word document. Please try another file.',
            ]);
        }
    }

    private function writePdfElement(\FPDF $pdf, $element): void
    {
        if ($element instanceof \PhpOffice\PhpWord\Element\TextRun ||
            $element instanceof \PhpOffice\PhpWord\Element\Paragraph) {
            $line = '';
            foreach ($element->getElements() as $child) {
                if ($child instanceof \PhpOffice\PhpWord\Element\Text) {
                    $line .= $child->getText();
                }
            }
            $pdf->MultiCell(0, 6, $this->safeText($line), 0, 'L');
            return;
        }

        if ($element instanceof \PhpOffice\PhpWord\Element\Text) {
            $pdf->MultiCell(0, 6, $this->safeText($element->getText()), 0, 'L');
            return;
        }

        if ($element instanceof \PhpOffice\PhpWord\Element\Title) {
            $pdf->SetFont('Helvetica', 'B', 14);
            $titleText = $element->getText();
            if (is_string($titleText)) {
                $pdf->MultiCell(0, 8, $this->safeText($titleText), 0, 'L');
            }
            $pdf->SetFont('Helvetica', '', 11);
            return;
        }

        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
            foreach ($element->getRows() as $row) {
                $rowText = '';
                foreach ($row->getCells() as $cell) {
                    foreach ($cell->getElements() as $cellEl) {
                        if ($cellEl instanceof \PhpOffice\PhpWord\Element\TextRun ||
                            $cellEl instanceof \PhpOffice\PhpWord\Element\Paragraph) {
                            foreach ($cellEl->getElements() as $t) {
                                if ($t instanceof \PhpOffice\PhpWord\Element\Text) {
                                    $rowText .= $t->getText() . '  ';
                                }
                            }
                        } elseif ($cellEl instanceof \PhpOffice\PhpWord\Element\Text) {
                            $rowText .= $cellEl->getText() . '  ';
                        }
                    }
                    $rowText .= ' | ';
                }
                $pdf->MultiCell(0, 6, $this->safeText(rtrim($rowText, ' | ')), 0, 'L');
            }
            $pdf->Ln(3);
            return;
        }

        if ($element instanceof \PhpOffice\PhpWord\Element\PageBreak) {
            $pdf->AddPage();
        }
    }

    private function safeText(string $text): string
    {
        // Convert UTF-8 to ISO-8859-1 for FPDF compatibility.
        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text) ?: '';
    }

    public function pdfToJpg()
    {
        return view('pages.pdf-tools.pdf-to-jpg');
    }

    
    public function convertPdfToJpg(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes' => 'Only PDF files are allowed.',
            'pdf_file.max' => 'Maximum PDF file size is 20 MB.',
        ]);

        $tempDirectory = storage_path(
            'app/private/pdf-to-jpg/' . uniqid('convert_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            // Save uploaded PDF in temporary directory.
            $inputPath = $tempDirectory . '/source.pdf';

            $request->file('pdf_file')->move(
                $tempDirectory,
                'source.pdf'
            );

            // Ghostscript will generate actual JPG images.
            $outputPattern = $tempDirectory . '/page-%03d.jpg';

            $ghostscript = config('pdf.ghostscript_path', 'gs');

            $process = new Process([
                $ghostscript,
                '-dSAFER',
                '-dBATCH',
                '-dNOPAUSE',
                '-sDEVICE=jpeg',
                '-r150',
                '-dJPEGQ=85',
                '-dTextAlphaBits=4',
                '-dGraphicsAlphaBits=4',
                '-sOutputFile=' . $outputPattern,
                $inputPath,
            ]);

            $process->setTimeout(180);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \RuntimeException(
                    'Ghostscript error: ' . $process->getErrorOutput()
                );
            }

            // Get only generated JPG files.
            $images = glob($tempDirectory . '/page-*.jpg');

            if (empty($images)) {
                throw new \RuntimeException(
                    'No JPG images were generated.'
                );
            }

            // Verify every image is a genuine JPEG.
            foreach ($images as $imagePath) {
                $signature = file_get_contents($imagePath, false, null, 0, 3);

                if ($signature !== "\xFF\xD8\xFF") {
                    throw new \RuntimeException(
                        'Invalid JPG generated: ' . basename($imagePath)
                    );
                }
            }

            // Create ZIP file.
            $zipPath = $tempDirectory . '/pdf-to-jpg.zip';

            $zip = new ZipArchive();

            if ($zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            ) !== true) {
                throw new \RuntimeException('Unable to create ZIP file.');
            }

            foreach ($images as $index => $imagePath) {
                $added = $zip->addFile(
                    $imagePath,
                    'page-' . ($index + 1) . '.jpg'
                );

                if (!$added) {
                    $zip->close();

                    throw new \RuntimeException(
                        'Unable to add JPG image to ZIP.'
                    );
                }
            }

            if (!$zip->close()) {
                throw new \RuntimeException('Unable to finalize ZIP file.');
            }

            if (!file_exists($zipPath) || filesize($zipPath) === 0) {
                throw new \RuntimeException('Generated ZIP file is empty.');
            }

            // Remove temporary files after response.
            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($zipPath, 'pdf-to-jpg-images.zip', [
                    'Content-Type' => 'application/zip',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            report($exception);

            File::deleteDirectory($tempDirectory);

            return back()->withErrors([
                'pdf_file' => config('app.debug')
                    ? 'Conversion Error: ' . $exception->getMessage()
                    : 'Unable to convert this PDF. Please try again.',
            ]);
        }
    }

    public function jpgToPdf()
    {
        return view('pages.pdf-tools.jpg-to-pdf');
    }

    public function convertJpgToPdf(Request $request)
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg', 'max:10240'],
        ], [
            'images.required' => 'Please select at least one JPG image.',
            'images.min' => 'Please select at least one JPG image.',
            'images.max' => 'You can upload a maximum of 20 images.',
            'images.*.mimes' => 'Only JPG and JPEG images are allowed.',
            'images.*.max' => 'Each image must be smaller than 10 MB.',
        ]);

        $tempDirectory = storage_path(
            'app/private/jpg-to-pdf/' . uniqid('convert_', true)
        );

        try {
            \Illuminate\Support\Facades\File::makeDirectory(
                $tempDirectory,
                0755,
                true
            );

            $pdf = new \FPDF('P', 'mm', 'A4');
            $pdf->SetMargins(8, 8, 8);
            $pdf->SetAutoPageBreak(false);

            foreach ($request->file('images') as $index => $image) {
                $imagePath = $image->getRealPath();

                $imageInfo = getimagesize($imagePath);

                if (!$imageInfo) {
                    throw new \RuntimeException(
                        'Unable to read image ' . ($index + 1) . '.'
                    );
                }

                $imageWidth = $imageInfo[0];
                $imageHeight = $imageInfo[1];

                // Use landscape for wider images and portrait for taller images.
                $orientation = $imageWidth > $imageHeight ? 'L' : 'P';

                $pageWidth = $orientation === 'L' ? 297 : 210;
                $pageHeight = $orientation === 'L' ? 210 : 297;

                $margin = 8;
                $availableWidth = $pageWidth - ($margin * 2);
                $availableHeight = $pageHeight - ($margin * 2);

                // Fit image inside the A4 page without stretching it.
                $scale = min(
                    $availableWidth / $imageWidth,
                    $availableHeight / $imageHeight
                );

                $renderWidth = $imageWidth * $scale;
                $renderHeight = $imageHeight * $scale;

                // Center image on the page.
                $x = ($pageWidth - $renderWidth) / 2;
                $y = ($pageHeight - $renderHeight) / 2;

                $pdf->AddPage($orientation, 'A4');

                $pdf->Image(
                    $imagePath,
                    $x,
                    $y,
                    $renderWidth,
                    $renderHeight,
                    'JPG'
                );
            }

            $outputPath = $tempDirectory . '/converted-images.pdf';

            $pdf->Output('F', $outputPath);

            if (!file_exists($outputPath) || filesize($outputPath) === 0) {
                throw new \RuntimeException('PDF generation failed.');
            }

            register_shutdown_function(function () use ($tempDirectory) {
                \Illuminate\Support\Facades\File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'jpg-to-pdf.pdf', [
                    'Content-Type' => 'application/pdf',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDirectory);

            report($exception);

            return back()->withInput()->with(
                'error',
                'Conversion failed: ' . $exception->getMessage()
            );
        }
    }

    public function rotatePdf()
    {
        return view('pages.pdf-tools.rotate-pdf');
    }

    public function rotatePdfFile(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'rotation' => ['required', 'integer', 'in:90,180,270'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes' => 'Only PDF files are allowed.',
            'pdf_file.max' => 'The PDF file must not exceed 20 MB.',
            'rotation.required' => 'Please select a rotation angle.',
            'rotation.in' => 'Select 90, 180, or 270 degrees.',
        ]);

        $tempDirectory = storage_path(
            'app/private/rotate-pdf/' . uniqid('rotate_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $inputPath = $tempDirectory . '/original.pdf';
            $outputPath = $tempDirectory . '/rotated.pdf';

            $request->file('pdf_file')->move($tempDirectory, 'original.pdf');

            $ghostscript = config('pdf.ghostscript_path', 'gs');

            // Create a dedicated temporary directory for Ghostscript.
            $gsTempDirectory = $tempDirectory . '/gs-temp';

            File::makeDirectory($gsTempDirectory, 0755, true);

            if (!is_writable($gsTempDirectory)) {
                throw new \RuntimeException(
                    'Ghostscript temporary directory is not writable.'
                );
            }

            $environment = getenv();

            if (!is_array($environment)) {
                $environment = [];
            }

            $environment['TEMP'] = $gsTempDirectory;
            $environment['TMP'] = $gsTempDirectory;
            $environment['TMPDIR'] = $gsTempDirectory;

            // Ghostscript page orientation:
            // 90 degrees  = landscape
            // 180 degrees = reverse portrait
            // 270 degrees = reverse landscape
            $orientation = [
                90 => 1,
                180 => 2,
                270 => 3,
            ][(int) $request->rotation];

            $process = new \Symfony\Component\Process\Process([
                $ghostscript,
                '-dSAFER',
                '-dBATCH',
                '-dNOPAUSE',
                '-sDEVICE=pdfwrite',
                '-dCompatibilityLevel=1.4',
                '-dAutoRotatePages=/None',
                '-sOutputFile=' . $outputPath,
                '-c',
                '<</Orientation ' . $orientation . '>> setpagedevice',
                '-f',
                $inputPath,
            ]);

            $process->setEnv($environment);
            $process->setTimeout(180);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \RuntimeException(
                    'Ghostscript error: ' . $process->getErrorOutput()
                );
            }

            if (!file_exists($outputPath) || filesize($outputPath) === 0) {
                throw new \RuntimeException('Rotated PDF could not be generated.');
            }

            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'rotated-pdf.pdf', [
                    'Content-Type' => 'application/pdf',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            File::deleteDirectory($tempDirectory);

            report($exception);

            return back()->withInput()->with(
                'error',
                'PDF rotation failed: ' . $exception->getMessage()
            );
        }
    }


    public function protectPdf()
    {
        return view('pages.pdf-tools.protect-pdf');
    }

    public function protectPdfFile(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'password' => [
                'required',
                'string',
                'min:4',
                'max:32',
                'regex:/^[A-Za-z0-9_.@-]+$/',
            ],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes' => 'Only PDF files are allowed.',
            'pdf_file.max' => 'The PDF file must not exceed 20 MB.',
            'password.required' => 'Please enter a password.',
            'password.min' => 'Password must contain at least 4 characters.',
            'password.max' => 'Password cannot exceed 32 characters.',
            'password.regex' => 'Use only letters, numbers, underscore, dot, @ or hyphen.',
            'password_confirmation.same' => 'The passwords do not match.',
        ]);

        $tempDirectory = storage_path(
            'app/private/protect-pdf/' . uniqid('protect_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $inputPath = $tempDirectory . '/original.pdf';
            $outputPath = $tempDirectory . '/protected.pdf';

            $request->file('pdf_file')->move($tempDirectory, 'original.pdf');

            $ghostscript = config('pdf.ghostscript_path', 'gs');

            // Generate a separate owner password, never expose it to the user.
            $ownerPassword = bin2hex(random_bytes(16));
            $userPassword = $request->input('password');

            $environment = getenv();

            if (!is_array($environment)) {
                $environment = [];
            }

            // Give Ghostscript a writable temporary directory.
            $gsTempDirectory = $tempDirectory . '/gs-temp';

            File::makeDirectory($gsTempDirectory, 0755, true);

            $environment['TEMP'] = $gsTempDirectory;
            $environment['TMP'] = $gsTempDirectory;
            $environment['TMPDIR'] = $gsTempDirectory;

            $process = new \Symfony\Component\Process\Process([
                $ghostscript,
                '-dSAFER',
                '-dBATCH',
                '-dNOPAUSE',
                '-sDEVICE=pdfwrite',
                '-dCompatibilityLevel=1.4',
                '-dEncryptionR=3',
                '-dKeyLength=128',
                '-sOwnerPassword=' . $ownerPassword,
                '-sUserPassword=' . $userPassword,
                '-sOutputFile=' . $outputPath,
                $inputPath,
            ]);

            $process->setEnv($environment);
            $process->setTimeout(180);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \RuntimeException(
                    'Ghostscript error: ' . $process->getErrorOutput()
                );
            }

            if (!file_exists($outputPath) || filesize($outputPath) === 0) {
                throw new \RuntimeException(
                    'Protected PDF could not be generated.'
                );
            }

            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'protected-pdf.pdf', [
                    'Content-Type' => 'application/pdf',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            File::deleteDirectory($tempDirectory);

            report($exception);

            return back()->withInput()->with(
                'error',
                'PDF protection failed: ' . $exception->getMessage()
            );
        }
    }


    public function unlockPdf()
    {
        return view('pages.pdf-tools.unlock-pdf');
    }

    public function unlockPdfFile(Request $request)
    {
        $request->validate([
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'password' => ['required', 'string', 'max:128'],
        ], [
            'pdf_file.required' => 'Please select a PDF file.',
            'pdf_file.mimes' => 'Only PDF files are allowed.',
            'pdf_file.max' => 'The PDF file must not exceed 20 MB.',
            'password.required' => 'Please enter the PDF password.',
        ]);

        $tempDirectory = storage_path(
            'app/private/unlock-pdf/' . uniqid('unlock_', true)
        );

        try {
            File::makeDirectory($tempDirectory, 0755, true);

            $inputPath = $tempDirectory . '/original.pdf';
            $outputPath = $tempDirectory . '/unlocked.pdf';
            $gsTempDirectory = $tempDirectory . '/gs-temp';

            File::makeDirectory($gsTempDirectory, 0755, true);

            $request->file('pdf_file')->move($tempDirectory, 'original.pdf');

            $environment = getenv();

            if (!is_array($environment)) {
                $environment = [];
            }

            $environment['TEMP'] = $gsTempDirectory;
            $environment['TMP'] = $gsTempDirectory;
            $environment['TMPDIR'] = $gsTempDirectory;

            $ghostscript = config('pdf.ghostscript_path', 'gs');

            $process = new \Symfony\Component\Process\Process([
                $ghostscript,
                '-dSAFER',
                '-dBATCH',
                '-dNOPAUSE',
                '-sDEVICE=pdfwrite',
                '-dCompatibilityLevel=1.4',
                '-dAutoRotatePages=/None',
                '-sPDFPassword=' . $request->input('password'),
                '-sOutputFile=' . $outputPath,
                $inputPath,
            ]);

            $process->setEnv($environment);
            $process->setTimeout(180);
            $process->run();

            if (
                !$process->isSuccessful() ||
                !file_exists($outputPath) ||
                filesize($outputPath) === 0
            ) {
                throw new \RuntimeException(
                    'Unable to unlock the PDF. Check your password and try again.'
                );
            }

            // Confirm the generated output is a PDF.
            $signature = file_get_contents($outputPath, false, null, 0, 5);

            if ($signature !== '%PDF-') {
                throw new \RuntimeException(
                    'The generated file is not a valid PDF.'
                );
            }

            register_shutdown_function(function () use ($tempDirectory) {
                File::deleteDirectory($tempDirectory);
            });

            return response()
                ->download($outputPath, 'unlocked-pdf.pdf', [
                    'Content-Type' => 'application/pdf',
                    'Cache-Control' => 'private, no-store, max-age=0',
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $exception) {
            File::deleteDirectory($tempDirectory);

            report($exception);

            return back()->withInput()->with(
                'error',
                'PDF unlocking failed. Check your password and try again.'
            );
        }
    }



}
