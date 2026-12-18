<?php

namespace App\Http\Controllers;

use App\Models\Reseller;
use App\Models\ResellerTier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ResellerController extends Controller
{
    /**
     * Menampilkan daftar reseller, pencarian, filter, dan statistik.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $tierFilter = $request->input('tier');
        $statusFilter = $request->input('status');

        $query = Reseller::with('resellerTier');

        // Pencarian nama, kode, toko, email, dan nomor HP
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_reseller', 'like', "%{$search}%")
                    ->orWhere('kode_reseller', 'like', "%{$search}%")
                    ->orWhere('nama_toko', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan tier
        if ($tierFilter !== null && $tierFilter !== '') {
            $query->where('reseller_tier_id', $tierFilter);
        }

        // Filter berdasarkan status
        if ($statusFilter === '1' || $statusFilter === '0') {
            $query->where('status', (int) $statusFilter);
        }

        $resellers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh reseller
        $totalResellers = Reseller::count();

        $activeResellers = Reseller::where('status', true)->count();

        $inactiveResellers = Reseller::where('status', false)->count();

        // Data tier untuk pilihan filter
        $resellerTiers = ResellerTier::orderBy('urutan')->get();

        return view('resellers.index', compact(
            'resellers',
            'resellerTiers',
            'totalResellers',
            'activeResellers',
            'inactiveResellers',
            'search',
            'tierFilter',
            'statusFilter'
        ));
    }

    /**
     * Form tambah reseller.
     */
    public function create()
    {
        $resellerTiers = ResellerTier::where('status', true)
            ->orderBy('urutan')
            ->get();

        return view('resellers.create', compact('resellerTiers'));
    }

    /**
     * Menyimpan reseller baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reseller_tier_id' => [
                'required',
                'integer',
                Rule::exists('reseller_tiers', 'id')
                    ->where('status', true),
            ],
            'nama_reseller' => 'required|string|max:255',
            'nama_toko' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|boolean',
        ]);

        // Membuat kode reseller yang unik
        do {
            $kodeReseller = 'RS-' . strtoupper(Str::random(8));
        } while (Reseller::where('kode_reseller', $kodeReseller)->exists());

        $validated['kode_reseller'] = $kodeReseller;

        Reseller::create($validated);

        return redirect()
            ->route('resellers.index')
            ->with('success', 'Reseller berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail reseller.
     */
    public function show(Reseller $reseller)
    {
        $reseller->load('resellerTier');

        $reseller->loadCount('transactions');

        return view('resellers.show', compact('reseller'));
    }

    /**
     * Form edit reseller.
     */
    public function edit(Reseller $reseller)
    {
        // Tier aktif ditampilkan, termasuk tier lama milik reseller
        $resellerTiers = ResellerTier::where('status', true)
            ->orWhere('id', $reseller->reseller_tier_id)
            ->orderBy('urutan')
            ->get();

        return view('resellers.edit', compact(
            'reseller',
            'resellerTiers'
        ));
    }

    /**
     * Memperbarui data reseller.
     */
    public function update(Request $request, Reseller $reseller)
    {
        $validated = $request->validate([
            'reseller_tier_id' => [
                'required',
                'integer',
                Rule::exists('reseller_tiers', 'id')
                    ->where(function ($query) use ($reseller) {
                        $query->where('status', true)
                            ->orWhere('id', $reseller->reseller_tier_id);
                    }),
            ],
            'nama_reseller' => 'required|string|max:255',
            'nama_toko' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|boolean',
        ]);

        $reseller->update($validated);

        return redirect()
            ->route('resellers.index')
            ->with('success', 'Data reseller berhasil diperbarui.');
    }

    /**
     * Menghapus reseller dengan perlindungan transaksi.
     */
    public function destroy(Reseller $reseller)
    {
        // Reseller yang memiliki transaksi tidak boleh dihapus
        if ($reseller->transactions()->exists()) {
            return redirect()
                ->route('resellers.index')
                ->with(
                    'error',
                    'Reseller tidak dapat dihapus karena masih memiliki riwayat transaksi. Silakan nonaktifkan reseller.'
                );
        }

        try {
            $reseller->delete();

            return redirect()
                ->route('resellers.index')
                ->with('success', 'Data reseller berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect()
                ->route('resellers.index')
                ->with(
                    'error',
                    'Data reseller tidak dapat dihapus karena masih terhubung dengan data lain.'
                );
        }
    }
}