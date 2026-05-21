<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ArTransaction;

class ArTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ArTransaction::query();

        // Search Filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_konsumen', 'like', "%{$search}%")
                  ->orWhere('no_bukti_1', 'like', "%{$search}%")
                  ->orWhere('no_bukti_2', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('no_polisi', 'like', "%{$search}%")
                  ->orWhere('no_polis', 'like', "%{$search}%")
                  ->orWhere('spk_asuransi', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Get total summary of current query (before pagination)
        $totals = [
            'saldo_awal' => (double) $query->sum('saldo_awal'),
            'mutasi_debet' => (double) $query->sum('mutasi_debet'),
            'mutasi_kredit' => (double) $query->sum('mutasi_kredit'),
            'saldo_akhir' => (double) $query->sum('saldo_akhir'),
        ];

        // Pagination
        $perPage = $request->get('per_page', 50);
        if ($perPage === 'all') {
            $transactions = $query->get();
        } else {
            $transactions = $query->paginate((int) $perPage)->withQueryString();
        }

        if ($request->ajax()) {
            return response()->json([
                'html' => view('ar-transactions.partials.table-rows', compact('transactions', 'totals'))->render(),
                'totals' => $totals,
                'pagination' => $perPage !== 'all' ? (string) $transactions->links() : ''
            ]);
        }

        return view('ar-transactions.index', compact('transactions', 'totals', 'sortBy', 'sortOrder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_konsumen' => 'required|string|max:255',
            'tgl_bukti_1' => 'required|date',
            'no_bukti_1' => 'required|string|max:255',
            'saldo_awal' => 'nullable|numeric|min:0',
            'mutasi_debet' => 'nullable|numeric|min:0',
            'mutasi_kredit' => 'nullable|numeric|min:0',
            'tgl_bukti_2' => 'nullable|date',
            'no_bukti_2' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'no_polisi' => 'nullable|string|max:255',
            'no_polis' => 'nullable|string|max:255',
            'spk_asuransi' => 'nullable|string|max:255',
        ]);

        // Replace empty inputs with 0 for numeric fields
        $validated['saldo_awal'] = $validated['saldo_awal'] ?? 0.00;
        $validated['mutasi_debet'] = $validated['mutasi_debet'] ?? 0.00;
        $validated['mutasi_kredit'] = $validated['mutasi_kredit'] ?? 0.00;

        $transaction = ArTransaction::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi konsumen berhasil ditambahkan.',
                'transaction' => $transaction
            ]);
        }

        return redirect()->route('ar-transactions.index')
            ->with('success', 'Transaksi konsumen berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ArTransaction $arTransaction)
    {
        return response()->json($arTransaction);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ArTransaction $arTransaction)
    {
        $validated = $request->validate([
            'nama_konsumen' => 'required|string|max:255',
            'tgl_bukti_1' => 'required|date',
            'no_bukti_1' => 'required|string|max:255',
            'saldo_awal' => 'nullable|numeric|min:0',
            'mutasi_debet' => 'nullable|numeric|min:0',
            'mutasi_kredit' => 'nullable|numeric|min:0',
            'tgl_bukti_2' => 'nullable|date',
            'no_bukti_2' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'no_polisi' => 'nullable|string|max:255',
            'no_polis' => 'nullable|string|max:255',
            'spk_asuransi' => 'nullable|string|max:255',
        ]);

        $validated['saldo_awal'] = $validated['saldo_awal'] ?? 0.00;
        $validated['mutasi_debet'] = $validated['mutasi_debet'] ?? 0.00;
        $validated['mutasi_kredit'] = $validated['mutasi_kredit'] ?? 0.00;

        $arTransaction->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi konsumen berhasil diperbarui.',
                'transaction' => $arTransaction
            ]);
        }

        return redirect()->route('ar-transactions.index')
            ->with('success', 'Transaksi konsumen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ArTransaction $arTransaction)
    {
        $arTransaction->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi konsumen berhasil dihapus.'
            ]);
        }

        return redirect()->route('ar-transactions.index')
            ->with('success', 'Transaksi konsumen berhasil dihapus.');
    }
}
