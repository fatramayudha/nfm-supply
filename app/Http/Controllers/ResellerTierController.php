<?php

namespace App\Http\Controllers;

use App\Models\ResellerTier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ResellerTierController extends Controller
{
    /**
     * Menampilkan seluruh tier reseller.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $query = ResellerTier::withCount('resellers');

        // Pencarian berdasarkan nama tier
        if ($search !== '') {
            $query->where('nama_tier', 'like', '%' . $search . '%');
        }

        $resellerTiers = $query
            ->orderBy('urutan')
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh tier
        $totalTiers = ResellerTier::count();

        $activeTiers = ResellerTier::where('status', true)->count();

        $inactiveTiers = ResellerTier::where('status', false)->count();

        return view('reseller-tiers.index', compact(
            'resellerTiers',
            'totalTiers',
            'activeTiers',
            'inactiveTiers',
            'search'
        ));
    }

    /**
     * Form tambah tier.
     */
    public function create()
    {
        return view('reseller-tiers.create');
    }

    /**
     * Menyimpan tier baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tier' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'minimal_pembelian' => 'required|numeric|min:0',
            'urutan' => 'required|integer|min:1',
            'status' => 'required|boolean',
        ]);

        ResellerTier::create($validated);

        return redirect()
            ->route('reseller-tiers.index')
            ->with('success', 'Tier reseller berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail tier.
     */
    public function show(ResellerTier $resellerTier)
    {
        $resellerTier->loadCount('resellers');

        return view('reseller-tiers.show', compact('resellerTier'));
    }

    /**
     * Form edit tier.
     */
    public function edit(ResellerTier $resellerTier)
    {
        return view('reseller-tiers.edit', compact('resellerTier'));
    }

    /**
     * Memperbarui tier.
     */
    public function update(Request $request, ResellerTier $resellerTier)
    {
        $validated = $request->validate([
            'nama_tier' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'minimal_pembelian' => 'required|numeric|min:0',
            'urutan' => 'required|integer|min:1',
            'status' => 'required|boolean',
        ]);

        $resellerTier->update($validated);

        return redirect()
            ->route('reseller-tiers.index')
            ->with('success', 'Tier reseller berhasil diperbarui.');
    }

    /**
     * Menghapus tier dengan pemeriksaan relasi.
     */
    public function destroy(ResellerTier $resellerTier)
    {
        // Periksa apakah tier masih digunakan reseller
        if ($resellerTier->resellers()->exists()) {
            return redirect()
                ->route('reseller-tiers.index')
                ->with(
                    'error',
                    'Tier tidak dapat dihapus karena masih digunakan oleh reseller. Silakan nonaktifkan tier.'
                );
        }

        // Periksa apakah tier masih digunakan pada harga produk
        if ($resellerTier->tierProductPrices()->exists()) {
            return redirect()
                ->route('reseller-tiers.index')
                ->with(
                    'error',
                    'Tier tidak dapat dihapus karena masih memiliki pengaturan harga produk.'
                );
        }

        try {
            $resellerTier->delete();

            return redirect()
                ->route('reseller-tiers.index')
                ->with('success', 'Tier reseller berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect()
                ->route('reseller-tiers.index')
                ->with(
                    'error',
                    'Tier tidak dapat dihapus karena masih terhubung dengan data lain.'
                );
        }
    }
}
