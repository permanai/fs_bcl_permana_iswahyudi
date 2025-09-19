<?php

namespace App\Http\Controllers;

use App\Models\armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    public function index(Request $request)
    {
        $query = armada::query();

        if ($request->filled('jenis')) {
            $query->where('jenis_kendaraan', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($r) use ($q) {
                $r->where('nomor_armada', 'like', "%{$q}%")
                  ->orWhere('jenis_kendaraan', 'like', "%{$q}%");
            });
        }

        $armada = $query->orderBy('id','desc')->paginate(15);

        return view('admin.armada', compact('armada'));
    }

    public function create()
    {
        return view('admin.armada_add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_armada' => 'required|string|unique:armada,nomor_armada',
            'jenis_kendaraan' => 'required|string',
            'status' => 'required|in:tersedia,tidak tersedia',
            'kapasitas_muatan' => 'required|integer|min:0',
        ]);

        armada::create($validated);

        return redirect()->route('admin.armada')->with('success', 'Armada berhasil ditambahkan');
    }

    public function edit(armada $armada)
    {
        return view('admin.armada_edit', compact('armada'));
    }

    public function update(Request $request, Armada $armada)
    {
        $validated = $request->validate([
            'nomor_armada' => 'required|string|unique:armada,nomor_armada,' . $armada->id,
            'jenis_kendaraan' => 'required|string',
            'status' => 'required|in:tersedia,tidak tersedia',
            'kapasitas_muatan' => 'required|integer|min:0',
        ]);

        $armada->update($validated);

        return redirect()->route('admin.armada')->with('success', 'Armada berhasil diperbarui');
    }

    public function destroy(armada $armada)
    {
        $armada->delete();
        return redirect()->route('admin.armada')->with('success', 'Armada dihapus');
    }
}
