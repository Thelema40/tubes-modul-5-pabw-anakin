<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\BuatLaporan;

class BuatLaporanController extends Controller
{
    public function form()
    {
        return view('buatlaporan');
    }

    public function simpan(Request $request){
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'notelp' => 'required|string|max:50',
            'date' => 'required|date',
            'time' => 'required',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:10240',
            'deskripsi' => 'required|string',
        ]);

        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('uploads', 'public');
        }

        BuatLaporan::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'notelp' => $validated['notelp'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'foto' => $path,
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()->route('laporansaya')->with('success', 'Laporan berhasil dikirim.');
    }

    public function index()
    {
        $laporans = BuatLaporan::all();
        return view('laporansaya', ['buatlaporan' => $laporans]);
    }
}
