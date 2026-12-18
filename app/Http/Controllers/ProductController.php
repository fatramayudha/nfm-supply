<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use App\Models\StockReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $categoryFilter = $request->input('category');
        $statusFilter = $request->input('status');

        $query = Product::with('category');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($categoryFilter !== null && $categoryFilter !== '') {
            $query->where('category_id', $categoryFilter);
        }

        if ($statusFilter === '1' || $statusFilter === '0') {
            $query->where('status', (int) $statusFilter);
        }

        $products = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();
        $activeProducts = Product::where('status', true)->count();
        $inactiveProducts = Product::where('status', false)->count();

        $lowStockCount = Product::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->count();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.index', compact(
            'products',
            'categories',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'lowStockCount',
            'search',
            'categoryFilter',
            'statusFilter'
        ));
    }

    public function create()
    {
        $categories = Category::where('status', true)
            ->orderBy('nama_kategori')
            ->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('status', true),
            ],
            'kode_barang' => 'nullable|string|max:255|unique:products,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga_retail' => 'required|numeric|min:0',
            'harga_reseller_default' => 'nullable|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        if (empty($validated['kode_barang'])) {
            do {
                $kodeBarang = 'PRD-' . strtoupper(Str::random(8));
            } while (Product::where('kode_barang', $kodeBarang)->exists());

            $validated['kode_barang'] = $kodeBarang;
        }

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }

        DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if ($product->stok > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'jenis_pergerakan' => 'masuk',
                    'jumlah' => $product->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $product->stok,
                    'referensi' => 'STOK-AWAL-' . $product->kode_barang,
                    'keterangan' => 'Pencatatan stok awal produk.',
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'tierProductPrices.resellerTier',
        ]);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('nama_kategori')
            ->get();

        return view('products.edit', compact(
            'product',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],
            'kode_barang' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'kode_barang')->ignore($product->id),
            ],
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga_retail' => 'required|numeric|min:0',
            'harga_reseller_default' => 'nullable|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $oldImage = $product->gambar;
        $newImage = null;

        if ($request->hasFile('gambar')) {
            $newImage = $request->file('gambar')
                ->store('products', 'public');

            $validated['gambar'] = $newImage;
        }

        try {
            DB::transaction(function () use ($product, $validated) {

                // Kunci baris produk selama penyesuaian stok.
                $lockedProduct = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Hitung reservasi aktif yang belum kedaluwarsa.
                $reservedStock = StockReservation::where(
                    'product_id',
                    $lockedProduct->id
                )
                    ->where('status', 'aktif')
                    ->where(function ($query) {
                        $query->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    })
                    ->sum('jumlah');

                $newStock = (int) $validated['stok'];
                $oldStock = (int) $lockedProduct->stok;

                // Stok tidak boleh lebih rendah dari jumlah reservasi.
                if ($newStock < $reservedStock) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok tidak dapat diubah menjadi ' .
                            $newStock . ' unit karena terdapat ' .
                            $reservedStock . ' unit yang masih direservasi. ' .
                            'Stok minimum yang diperbolehkan adalah ' .
                            $reservedStock . ' unit.',
                    ]);
                }

                $difference = $newStock - $oldStock;

                $lockedProduct->update($validated);

                // Catat setiap perubahan stok.
                if ($difference !== 0) {
                    StockMovement::create([
                        'product_id' => $lockedProduct->id,
                        'jenis_pergerakan' => 'penyesuaian',
                        'jumlah' => abs($difference),
                        'stok_sebelum' => $oldStock,
                        'stok_sesudah' => $newStock,
                        'referensi' => 'ADJ-' .
                            $lockedProduct->kode_barang . '-' .
                            now()->format('YmdHis'),
                        'keterangan' => 'Penyesuaian stok melalui form edit produk.',
                        'user_id' => auth()->id(),
                    ]);
                }
            });

        } catch (ValidationException $exception) {

            // Hapus gambar baru jika penyimpanan gagal.
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;

        } catch (\Throwable $exception) {

            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        // Hapus gambar lama setelah update berhasil.
        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $hasRelatedData =
            $product->cartItems()->exists() ||
            $product->transactionDetails()->exists() ||
            $product->stockMovements()->exists() ||
            $product->stockReservations()->exists() ||
            $product->tierProductPrices()->exists() ||
            $product->recommendations()->exists() ||
            $product->recommendedIn()->exists();

        if ($hasRelatedData) {
            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena sudah memiliki riwayat atau terhubung dengan data lain. Silakan nonaktifkan produk.'
                );
        }

        $image = $product->gambar;

        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
