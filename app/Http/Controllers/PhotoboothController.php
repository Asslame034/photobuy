<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PhotoboothController extends Controller
{
    /**
     * Menampilkan halaman utama photobooth.
     */
    public function index()
    {
        return view('photobooth');
    }

    /**
     * Menyimpan hasil jepretan foto dari format base64 ke storage local Laravel.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        try {
            $imageData = $request->input('image');

            // Format data URL diharapkan: "data:image/png;base64,..." atau "data:image/jpeg;base64,..."
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $extension = strtolower($type[1]); // png, jpg, jpeg, webp
                if ($extension === 'jpeg') {
                    $extension = 'jpg';
                }

                // Ambil data base64 setelah tanda koma
                $base64String = substr($imageData, strpos($imageData, ',') + 1);
                $decodedImage = base64_decode($base64String);

                if ($decodedImage === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal mendekode gambar base64.',
                    ], 422);
                }

                // Buat nama file unik dengan timestamp
                $filename = 'photobooth_' . date('Ymd_His') . '_' . Str::random(8) . '.' . $extension;
                $filePath = 'photos/' . $filename;

                // Pastikan direktori ada dan simpan ke disk public
                Storage::disk('public')->put($filePath, $decodedImage);

                // Buat URL yang dapat diakses publik
                $fileUrl = route('photobooth.show', ['filename' => $filename]);

                return response()->json([
                    'success'  => true,
                    'message'  => 'Foto berhasil disimpan ke server!',
                    'filename' => $filename,
                    'path'     => 'storage/' . $filePath,
                    'url'      => $fileUrl,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Format gambar tidak valid. Pastikan format data URL base64.',
            ], 422);

        } catch (\Exception $e) {
            Log::error('Gagal menyimpan foto photobooth: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menampilkan/mengunduh file foto dari storage secara langsung.
     * Menggunakan binary stream langsung agar kompatibel dengan sistem Windows/XAMPP.
     */
    public function show(string $filename): \Illuminate\Http\Response
    {
        // Sanitasi nama file untuk keamanan directory traversal
        $sanitized = basename($filename);
        $path = 'photos/' . $sanitized;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'Foto tidak ditemukan.');
        }

        $fileContents = Storage::disk('public')->get($path);
        $mimeType = Storage::disk('public')->mimeType($path) ?: 'image/png';

        return response($fileContents, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $sanitized . '"',
            'Cache-Control'       => 'public, max-age=86400',
        ]);
    }
}
