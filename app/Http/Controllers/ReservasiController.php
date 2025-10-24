<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        return view('reservasi.index');
    }

    public function barcode()
    {
        return view('reservasi.barcode');
    }

    public function uploadBarcodePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = 'barcode_' . time() . '.' . $file->getClientOriginalExtension();
                
                // Create directory if it doesn't exist
                $uploadPath = public_path('uploads/barcode-photos');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                // Move file to upload directory
                $file->move($uploadPath, $filename);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto berhasil disimpan!',
                    'filename' => $filename,
                    'path' => '/uploads/barcode-photos/' . $filename
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan foto: ' . $e->getMessage()
            ], 500);
        }

        return response()->json([
            'success' => false,
            'message' => 'Tidak ada file yang diupload'
        ], 400);
    }
}