<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Validation\ValidationException;
use Throwable;

class ImageToolController extends Controller
{
    /**
     * Display Image Resizer.
     */
    public function resizeForm()
    {
        return view('pages.image-tools.resize');
    }

    /**
     * Process and download resized image.
     */
    public function resize(Request $request)
    {
        $request->validate([
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'width' => 'required|integer|min:1|max:8000',
            'height' => 'required|integer|min:1|max:8000',
            'maintain_ratio' => 'nullable|boolean',
        ], [
            'image.required' => 'Please select an image.',
            'image.image' => 'The uploaded file must be a valid image.',
            'image.mimes' => 'Only JPG, JPEG, PNG and WebP images are supported.',
            'image.max' => 'Maximum image size is 10 MB.',
            'width.required' => 'Please enter image width.',
            'height.required' => 'Please enter image height.',
        ]);

        if (!extension_loaded('gd')) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'PHP GD extension is not enabled on the server.']);
        }

        $file = $request->file('image');

        $imageInfo = @getimagesize($file->getRealPath());

        if (!$imageInfo) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Unable to read the uploaded image.']);
        }

        $originalWidth = $imageInfo[0];
        $originalHeight = $imageInfo[1];
        $mimeType = $imageInfo['mime'];

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (!in_array($mimeType, $allowedTypes, true)) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Unsupported image format.']);
        }

        // Prevent excessive image dimensions and memory usage.
        if (
            $originalWidth > 10000 ||
            $originalHeight > 10000 ||
            ($originalWidth * $originalHeight) > 40000000
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'image' => 'Image dimensions are too large. Maximum allowed is 40 megapixels.'
                ]);
        }

        $targetWidth = (int) $request->width;
        $targetHeight = (int) $request->height;

        // Maintain original aspect ratio when enabled.
        if ($request->boolean('maintain_ratio')) {
            $scale = min(
                $targetWidth / $originalWidth,
                $targetHeight / $originalHeight
            );

            $targetWidth = max(1, (int) round($originalWidth * $scale));
            $targetHeight = max(1, (int) round($originalHeight * $scale));
        }

        if (
            $targetWidth > 8000 ||
            $targetHeight > 8000 ||
            ($targetWidth * $targetHeight) > 40000000
        ) {
            return back()
                ->withInput()
                ->withErrors(['width' => 'Requested output dimensions are too large.']);
        }

        $source = null;
        $canvas = null;
        $outputPath = null;

        try {
            $sourceData = file_get_contents($file->getRealPath());

            $source = @imagecreatefromstring($sourceData);

            if (!$source) {
                throw new \RuntimeException('Unable to process this image.');
            }

            $canvas = imagecreatetruecolor(
                $targetWidth,
                $targetHeight
            );

            if (!$canvas) {
                throw new \RuntimeException('Unable to create resized image.');
            }

            // Preserve transparency for PNG and WebP.
            if (in_array($mimeType, ['image/png', 'image/webp'], true)) {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);

                $transparent = imagecolorallocatealpha(
                    $canvas,
                    0,
                    0,
                    0,
                    127
                );

                imagefill($canvas, 0, 0, $transparent);
            } else {
                $white = imagecolorallocate($canvas, 255, 255, 255);
                imagefill($canvas, 0, 0, $white);
            }

            $resized = imagecopyresampled(
                $canvas,
                $source,
                0,
                0,
                0,
                0,
                $targetWidth,
                $targetHeight,
                $originalWidth,
                $originalHeight
            );

            if (!$resized) {
                throw new \RuntimeException('Image resizing failed.');
            }

            $tempDirectory = storage_path('app/temp/image-tools');

            if (!File::exists($tempDirectory)) {
                File::makeDirectory($tempDirectory, 0755, true);
            }

            $extension = match ($mimeType) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };

            $outputPath = $tempDirectory . '/' . Str::uuid() . '.' . $extension;

            $saved = match ($mimeType) {
                'image/jpeg' => imagejpeg($canvas, $outputPath, 90),
                'image/png' => imagepng($canvas, $outputPath, 6),
                'image/webp' => imagewebp($canvas, $outputPath, 85),
                default => false,
            };

            if (!$saved || !file_exists($outputPath)) {
                throw new \RuntimeException('Unable to save resized image.');
            }

            $downloadName = 'resized-' . pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            ) . '.' . $extension;

            return response()
                ->download($outputPath, $downloadName)
                ->deleteFileAfterSend(true);

        } catch (Throwable $e) {

            if ($outputPath && file_exists($outputPath)) {
                @unlink($outputPath);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'image' => 'Something went wrong while resizing the image. Please try another image.'
                ]);

        } finally {

            if ($source) {
                imagedestroy($source);
            }

            if ($canvas) {
                imagedestroy($canvas);
            }
        }
    }


    /**
     * Display Image Compressor.
     */
    public function compressForm()
    {
        return view('pages.image-tools.compress');
    }

    /**
     * Compress uploaded image and return downloadable file.
     */
    public function compress(Request $request)
    {
        $request->validate([
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'quality' => 'required|integer|min:10|max:100',
        ], [
            'image.required' => 'Please select an image.',
            'image.image' => 'Please upload a valid image.',
            'image.mimes' => 'Only JPG, JPEG, PNG and WebP are supported.',
            'image.max' => 'Maximum image size is 10 MB.',
            'quality.required' => 'Please select compression quality.',
            'quality.min' => 'Minimum quality is 10%.',
            'quality.max' => 'Maximum quality is 100%.',
        ]);

        if (!extension_loaded('gd')) {
            return response()->json([
                'message' => 'PHP GD extension is not enabled.'
            ], 500);
        }

        $file = $request->file('image');
        $mimeType = $file->getMimeType();
        $sourcePath = $file->getRealPath();

        $imageInfo = @getimagesize($sourcePath);

        if (!$imageInfo) {
            return response()->json([
                'message' => 'Unable to read the uploaded image.'
            ], 422);
        }

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (!in_array($mimeType, $allowedTypes, true)) {
            return response()->json([
                'message' => 'Unsupported image format.'
            ], 422);
        }

        $originalWidth = $imageInfo[0];
        $originalHeight = $imageInfo[1];

        if (
            $originalWidth > 10000 ||
            $originalHeight > 10000 ||
            ($originalWidth * $originalHeight) > 40000000
        ) {
            return response()->json([
                'message' => 'Image dimensions exceed the 40 megapixel limit.'
            ], 422);
        }

        $quality = (int) $request->quality;

        $source = null;
        $output = null;
        $outputPath = null;

        try {
            $source = @imagecreatefromstring(
                file_get_contents($sourcePath)
            );

            if (!$source) {
                throw new \RuntimeException('Unable to process uploaded image.');
            }

            $output = imagecreatetruecolor(
                $originalWidth,
                $originalHeight
            );

            if (!$output) {
                throw new \RuntimeException('Unable to create output image.');
            }

            // Preserve PNG and WebP transparency.
            if (in_array($mimeType, ['image/png', 'image/webp'], true)) {
                imagealphablending($output, false);
                imagesavealpha($output, true);

                $transparent = imagecolorallocatealpha(
                    $output,
                    0,
                    0,
                    0,
                    127
                );

                imagefill($output, 0, 0, $transparent);

            } else {
                $white = imagecolorallocate($output, 255, 255, 255);
                imagefill($output, 0, 0, $white);
            }

            if (!imagecopy(
                $output,
                $source,
                0,
                0,
                0,
                0,
                $originalWidth,
                $originalHeight
            )) {
                throw new \RuntimeException('Unable to copy image.');
            }

            $tempDirectory = storage_path('app/temp/image-tools');

            if (!\Illuminate\Support\Facades\File::exists($tempDirectory)) {
                \Illuminate\Support\Facades\File::makeDirectory(
                    $tempDirectory,
                    0755,
                    true
                );
            }

            $extension = match ($mimeType) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };

            $outputPath = $tempDirectory . '/' .
                \Illuminate\Support\Str::uuid() . '.' . $extension;

            // Format-specific compression.
            $saved = match ($mimeType) {
                'image/jpeg' => imagejpeg(
                    $output,
                    $outputPath,
                    $quality
                ),

                // PNG is lossless. Quality controls compression effort.
                'image/png' => imagepng(
                    $output,
                    $outputPath,
                    (int) round(($quality / 100) * 9)
                ),

                'image/webp' => imagewebp(
                    $output,
                    $outputPath,
                    $quality
                ),

                default => false,
            };

            if (!$saved || !file_exists($outputPath)) {
                throw new \RuntimeException('Unable to save compressed image.');
            }

            clearstatcache(true, $outputPath);

            $originalSize = $file->getSize();
            $compressedSize = filesize($outputPath);

            $reduction = $originalSize > 0
                ? round((($originalSize - $compressedSize) / $originalSize) * 100, 2)
                : 0;

            $downloadName = 'compressed-' .
                \Illuminate\Support\Str::slug(
                    pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                ) . '.' . $extension;

            return response()
                ->download(
                    $outputPath,
                    $downloadName,
                    [
                        'X-Original-Bytes' => $originalSize,
                        'X-Compressed-Bytes' => $compressedSize,
                        'X-Reduction-Percent' => $reduction,
                        'X-Output-Mime' => $mimeType,
                    ]
                )
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {

            if ($outputPath && file_exists($outputPath)) {
                @unlink($outputPath);
            }

            report($e);

            return response()->json([
                'message' => 'Image compression failed. Please try another image.'
            ], 500);

        } finally {

            if ($source) {
                imagedestroy($source);
            }

            if ($output) {
                imagedestroy($output);
            }
        }
    }


    /**
     * Display Image Converter.
     */
    public function convertForm()
    {
        return view('pages.image-tools.convert');
    }

    /**
     * Convert uploaded image to another format.
     */
    public function convert(Request $request)
    {
        
        $request->validate([
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'format' => 'required|in:jpg,png,webp',
            'quality' => 'required|integer|min:10|max:100',
        ], [
            'image.required' => 'Please select an image.',
            'image.image' => 'Please upload a valid image.',
            'image.mimes' => 'Only JPG, JPEG, PNG and WebP images are supported.',
            'image.max' => 'Maximum image size is 10 MB.',
            'format.required' => 'Please select an output format.',
            'format.in' => 'Invalid output format selected.',
            'quality.required' => 'Please select output quality.',
        ]);
        

        if (!extension_loaded('gd')) {
            return response()->json([
                'message' => 'PHP GD extension is not enabled.'
            ], 500);
        }

        $file = $request->file('image');
        $sourcePath = $file->getRealPath();
       
        $imageInfo = @getimagesize($sourcePath);

        if (!$imageInfo) {
            return response()->json([
                'message' => 'Unable to read the uploaded image.'
            ], 422);
        }

        $mimeType = $imageInfo['mime'];

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (!in_array($mimeType, $allowedTypes, true)) {
            return response()->json([
                'message' => 'Unsupported source image format.'
            ], 422);
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];

        if (
            $width > 10000 ||
            $height > 10000 ||
            ($width * $height) > 40000000
        ) {
            return response()->json([
                'message' => 'Maximum supported image dimensions are 40 megapixels.'
            ], 422);
        }

        $format = $request->input('format');
        $quality = (int) $request->input('quality');

        // Check whether the server supports the requested output format.
        $formatFunctions = [
            'jpg' => function_exists('imagejpeg'),
            'png' => function_exists('imagepng'),
            'webp' => function_exists('imagewebp'),
        ];

        if (!$formatFunctions[$format]) {
            return response()->json([
                'message' => strtoupper($format) . ' conversion is not supported by this PHP GD installation.'
            ], 422);
        }

        $source = null;
        $canvas = null;
        $outputPath = null;

        try {
            $sourceData = file_get_contents($sourcePath);
            $source = @imagecreatefromstring($sourceData);

            if (!$source) {
                throw new \RuntimeException('Unable to decode source image.');
            }

            $canvas = imagecreatetruecolor($width, $height);

            if (!$canvas) {
                throw new \RuntimeException('Unable to create output image.');
            }

            if (in_array($format, ['png', 'webp'], true)) {
                // Preserve transparency.
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);

                $transparent = imagecolorallocatealpha(
                    $canvas,
                    0,
                    0,
                    0,
                    127
                );

                imagefill($canvas, 0, 0, $transparent);

            } else {
                // JPEG does not support transparency.
                $white = imagecolorallocate($canvas, 255, 255, 255);
                imagefill($canvas, 0, 0, $white);
                imagealphablending($canvas, true);
            }

            if (!imagecopy(
                $canvas,
                $source,
                0,
                0,
                0,
                0,
                $width,
                $height
            )) {
                throw new \RuntimeException('Unable to copy image data.');
            }

            $tempDirectory = storage_path('app/temp/image-tools');

            if (!\Illuminate\Support\Facades\File::exists($tempDirectory)) {
                \Illuminate\Support\Facades\File::makeDirectory(
                    $tempDirectory,
                    0755,
                    true
                );
            }

            $outputPath = $tempDirectory . '/' .
                \Illuminate\Support\Str::uuid() . '.' . $format;

            // Save according to requested output format.
            $saved = match ($format) {
                'jpg' => imagejpeg(
                    $canvas,
                    $outputPath,
                    $quality
                ),

                // PNG is lossless; quality controls compression effort.
                'png' => imagepng(
                    $canvas,
                    $outputPath,
                    (int) round((100 - $quality) * 9 / 90)
                ),

                'webp' => imagewebp(
                    $canvas,
                    $outputPath,
                    $quality
                ),

                default => false,
            };

            if (!$saved || !file_exists($outputPath)) {
                throw new \RuntimeException('Unable to save converted image.');
            }

            clearstatcache(true, $outputPath);

            $mimeTypes = [
                'jpg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
            ];

            $originalName = pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            );

            $downloadName = \Illuminate\Support\Str::slug($originalName)
                . '-converted.' . $format;

            return response()
                ->download(
                    $outputPath,
                    $downloadName,
                    [
                        'Content-Type' => $mimeTypes[$format],
                        'X-Output-Mime' => $mimeTypes[$format],
                        'X-Output-Format' => $format,
                    ]
                )
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {

            if ($outputPath && file_exists($outputPath)) {
                @unlink($outputPath);
            }

            report($e);

            return response()->json([
                'message' => 'Image conversion failed. Please try another image.'
            ], 500);

        } finally {

            if ($source) {
                imagedestroy($source);
            }

            if ($canvas) {
                imagedestroy($canvas);
            }
        }
    }

    public function cropForm()
    {
        return view('pages.image-tools.crop');
    }

    public function imageToPdfForm()
    {
        return view('pages.image-tools.image-to-pdf');
    }

    public function convertImagesToPdf(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'images' => ['required', 'array', 'min:1', 'max:15'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'page_size' => ['required', 'in:A4,A5,LETTER,LEGAL'],
            'orientation' => ['required', 'in:portrait,landscape'],
            'margin' => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your selected images and PDF settings.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $imagesHtml = '';

            foreach ($request->file('images') as $file) {
                $mime = $file->getMimeType();
                $imageData = file_get_contents($file->getRealPath());

                // Dompdf does not reliably support WebP.
                // Convert WebP to JPEG using GD before embedding it.
                if ($mime === 'image/webp') {
                    if (!function_exists('imagecreatefromstring') ||
                        !function_exists('imagejpeg')) {
                        return response()->json([
                            'message' => 'Your server needs PHP GD with WebP support to process WebP images. Please upload JPG or PNG images instead.',
                        ], 422);
                    }

                    $source = @imagecreatefromstring($imageData);

                    if (!$source) {
                        return response()->json([
                            'message' => 'Unable to process one of the WebP images.',
                        ], 422);
                    }

                    $width = imagesx($source);
                    $height = imagesy($source);

                    $canvas = imagecreatetruecolor($width, $height);
                    $white = imagecolorallocate($canvas, 255, 255, 255);

                    imagefill($canvas, 0, 0, $white);
                    imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);

                    ob_start();
                    imagejpeg($canvas, null, 92);
                    $imageData = ob_get_clean();

                    imagedestroy($source);
                    imagedestroy($canvas);

                    $mime = 'image/jpeg';
                }

                if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
                    return response()->json([
                        'message' => 'One of the uploaded images has an unsupported format.',
                    ], 422);
                }

                $base64 = base64_encode($imageData);

                $imagesHtml .= '
                    <div class="image-page">
                        <table>
                            <tr>
                                <td>
                                    <img src="data:' . $mime . ';base64,' . $base64 . '">
                                </td>
                            </tr>
                        </table>
                    </div>
                ';
            }

            $pageSize = $request->input('page_size');
            $orientation = $request->input('orientation');
            $margin = (int) $request->input('margin');

            $html = '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        @page {
                            size: ' . $pageSize . ' ' . $orientation . ';
                            margin: ' . $margin . 'mm;
                        }

                        html, body {
                            margin: 0;
                            padding: 0;
                        }

                        .image-page {
                            page-break-after: always;
                        }

                        .image-page:last-child {
                            page-break-after: auto;
                        }

                        table {
                            width: 100%;
                            height: 100%;
                            border-collapse: collapse;
                        }

                        td {
                            width: 100%;
                            height: 100%;
                            text-align: center;
                            vertical-align: middle;
                        }

                        img {
                            max-width: 100%;
                            max-height: 100%;
                        }
                    </style>
                </head>
                <body>
                    ' . $imagesHtml . '
                </body>
                </html>
            ';

            $options = new Options();
            $options->set('isRemoteEnabled', false);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper($pageSize, $orientation);
            $dompdf->render();

            $filename = 'images-' . Str::random(8) . '.pdf';

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Length' => strlen($dompdf->output()),
                'Cache-Control' => 'private, no-store, max-age=0',
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Unable to create the PDF. Please try smaller images or fewer files.',
            ], 500);
        }
    }

    public function passportPhotoForm()
    {
        return view('pages.image-tools.passport-photo');
    }

    public function signatureMaker()
    {
        return view('pages.image-tools.signature-maker');
    }

}
