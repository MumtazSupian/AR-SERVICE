@forelse($transactions as $tx)
    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 transition-colors duration-150 text-[13px]"
        data-id="{{ $tx->id }}">
        <td class="px-3 py-3 text-center text-slate-500 font-medium whitespace-nowrap">
            {{ $transactions instanceof \Illuminate\Pagination\LengthAwarePaginator ? $transactions->firstItem() + $loop->index : $loop->index + 1 }}
        </td>
        <td class="px-4 py-3 font-semibold text-slate-900 dark:text-slate-100 whitespace-nowrap">
            {{ $tx->nama_konsumen }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap">
            {{ $tx->tgl_bukti_1 ? $tx->tgl_bukti_1->format('d F Y') : '-' }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap">
            {{ $tx->no_bukti_1 }}
        </td>
        <td class="px-4 py-3 text-right text-slate-900 dark:text-slate-100 font-medium whitespace-nowrap">
            {{ $tx->saldo_awal > 0 ? number_format($tx->saldo_awal, 0, ',', '.') : '-' }}
        </td>
        <td class="px-4 py-3 text-right text-emerald-600 dark:text-emerald-400 font-medium whitespace-nowrap">
            {{ $tx->mutasi_debet > 0 ? number_format($tx->mutasi_debet, 0, ',', '.') : '-' }}
        </td>
        <td class="px-4 py-3 text-right text-rose-600 dark:text-rose-400 font-medium whitespace-nowrap">
            {{ $tx->mutasi_kredit > 0 ? number_format($tx->mutasi_kredit, 0, ',', '.') : '-' }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap">
            {{ $tx->tgl_bukti_2 ? $tx->tgl_bukti_2->format('d F Y') : '-' }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap font-medium">
            {{ $tx->no_bukti_2 ?? '-' }}
        </td>
        <td
            class="px-4 py-3 text-right text-slate-900 dark:text-slate-100 font-bold bg-slate-50/50 dark:bg-slate-800/10 whitespace-nowrap">
            {{ number_format($tx->saldo_akhir, 0, ',', '.') }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap max-w-xs truncate"
            title="{{ $tx->keterangan }}">
            @if ($tx->keterangan)
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ str_contains(strtoupper($tx->keterangan), 'BUPOT') ? 'bg-amber-50 text-amber-700 dark:bg-amber-900/20 dark:text-amber-300' : 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300' }}">
                    {{ $tx->keterangan }}
                </span>
            @else
                -
            @endif
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap font-mono text-xs">
            {{ $tx->no_polisi ?? '-' }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap font-mono text-xs">
            {{ $tx->no_polis ?? '-' }}
        </td>
        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 whitespace-nowrap font-mono text-xs">
            {{ $tx->spk_asuransi ?? '-' }}
        </td>
        <td class="px-3 py-3 text-center whitespace-nowrap">
            <div class="flex items-center justify-center gap-1.5">
                <button onclick="editTransaction({{ $tx->id }})"
                    class="p-2 text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                    title="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                </button>
                <button onclick="deleteTransaction({{ $tx->id }})"
                    class="p-2 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                    title="Delete">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                </button>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="16" class="px-4 py-8 text-center text-slate-400 dark:text-slate-500 font-medium">
            <div class="flex flex-col items-center justify-center gap-2">
                <svg class="w-8 h-8 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0V9a2 2 0 00-2-2H6a2 2 0 00-2 2v4m16 4h-2.586a1 1 0 01-.707-.293l-2.414-2.414a1 1 0 00-.707-.293H10.586a1 1 0 00-.707.293L7.464 16.707a1 1 0 01-.707.293H4M4 17V9">
                    </path>
                </svg>
                <span>Tidak ada data transaksi ditemukan.</span>
            </div>
        </td>
    </tr>
@endforelse
