<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Armada;
use App\Models\Pengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['armada','driver']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($r) use ($q) {
                $r->where('nomor_pengiriman', 'like', "%{$q}%")
                  ->orWhere('lokasi_tujuan', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengirimans = $query->orderBy('tanggal_pengiriman','desc')->paginate(15);

        return view('admin.pengiriman', compact('pengirimans'));
    }

    public function create()
    {
        $armadas = Armada::where('status','tersedia')->get();
        $drivers = User::where('role','driver')->get();
        return view('admin.pengiriman_add', compact('armadas','drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_pengiriman' => 'required|string|unique:pengirimans,nomor_pengiriman',
            'tanggal_pengiriman' => 'required|date',
            'lokasi_asal' => 'required|string',
            'lokasi_tujuan' => 'required|string',
            'status' => 'required|in:tertunda,dalam perjalanan,telah tiba',
            'detail_barang' => 'nullable|string',
            'armada_id' => 'required|exists:armadas,id',
            'driver_id' => 'nullable|exists:users,id',
        ]);

        DB::transaction(function() use ($validated) {
            $pengiriman = Pengiriman::create($validated);
            if (!empty($validated['armada_id']) && $validated['status'] !== 'telah tiba') {
                $armada = Armada::find($validated['armada_id']);
                if ($armada) {
                    $armada->update(['status' => 'tidak tersedia']);
                }
            }
        });

        return redirect()->route('admin.pengiriman')->with('success', 'Pengiriman berhasil dibuat');
    }

    public function formLacak()
    {
        return view('admin.pengiriman_lacak');
    }

    public function lacak(Request $request)
    {
        $request->validate(['nomor_pengiriman' => 'required|string']);
        $nomor = $request->nomor_pengiriman;

        $pengiriman = Pengiriman::with(['armada','driver'])
            ->where('nomor_pengiriman', $nomor)
            ->first();

        if (!$pengiriman) {
            return redirect()->back()->with('error', 'Nomor pengiriman tidak ditemukan');
        }

        return view('admin.pengiriman_hasil', compact('pengiriman'));
    }
}
