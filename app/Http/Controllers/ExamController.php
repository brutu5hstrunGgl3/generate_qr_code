<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::latest()->get();
        return view('exam.index', compact('exams'));
    }

    public function create()
    {
        return view('exam.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link'  => 'required|url',
        ]);

        
        $exam = Exam::create([
            'title' => $request->title,
            'link'  => $request->link,
        ]);

        // // Path simpan QR code
        // $qrCodePath = 'qrcodes/' . $exam->id . '.png';
        // $fullPath   = storage_path('app/public/' . $qrCodePath);

        

        return redirect()->route('exam.index')->with('success', 'Ujian berhasil dibuat dengan QR Code!');
    }

  
    public function showQr($id)
    {
        $exam = Exam::findOrFail($id);
        return view('exam.qr', compact('exam'));
    }
public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        return view('exam.edit', compact('exam'));
    }

    // Update data ujian
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link'  => 'required|url',
        ]);

        $exam = Exam::findOrFail($id);
        $exam->update([
            'title' => $request->title,
            'link'  => $request->link,
        ]);

        // Update ulang QR code-nya
        if (!empty($exam->qr_code_path)) {
            $fullPath = storage_path('app/public/' . $exam->qr_code_path);
            QrCode::format('png')->size(250)->generate($exam->link, $fullPath);
        }

        return redirect()->route('exam.index')
            ->with('success', 'Data ujian berhasil diperbarui!');
    }

    // Hapus ujian + file QR
    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);

        // Hapus QR code dari storage jika ada
        if ($exam->qr_code_path && Storage::disk('public')->exists($exam->qr_code_path)) {
            Storage::disk('public')->delete($exam->qr_code_path);
        }

        // Hapus data ujian
        $exam->delete();

        return redirect()->route('exam.index')
            ->with('success', 'Data ujian dan QR Code berhasil dihapus!');
    }

  
}
