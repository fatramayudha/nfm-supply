<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display customer list.
     */
    public function index(Request $request)
    {
        $query = Customer::query()
            ->withCount('transactions');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        $customers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = Customer::count();

        $customersWithTransactions = Customer::has('transactions')->count();

        $totalOrders = DB::table('transactions')
            ->whereNotNull('customer_id')
            ->count();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'customersWithTransactions',
            'totalOrders'
        ));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store new customer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],
            'whatsapp' => [
                'nullable',
                'string',
                'max:20',
            ],
        ]);

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', __('ui.customer_created'));
    }

    /**
     * Show customer detail.
     */
    public function show(Customer $customer)
    {
        $customer->load([
            'transactions' => function ($query) {
                $query->latest();
            },
        ]);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show edit form.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update customer.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'nama_pelanggan' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],
            'whatsapp' => [
                'nullable',
                'string',
                'max:20',
            ],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', __('ui.customer_updated'));
    }

    /**
     * Delete customer.
     */
    public function destroy(Customer $customer)
    {
        if ($customer->transactions()->exists()) {
            return redirect()
                ->route('customers.index')
                ->with('error', __('ui.customer_delete_restricted'));
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', __('ui.customer_deleted'));
    }
}
