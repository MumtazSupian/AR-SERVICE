<!-- Modal Backdrop -->
<div id="transactionModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop Overlay with blur -->
    <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 dark:bg-slate-950/80 backdrop-blur-sm" aria-hidden="true" onclick="closeTransactionModal()"></div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal Panel -->
        <div class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-200/50 dark:border-slate-800 scale-95 opacity-0 duration-300 ease-out" id="modalPanel">
            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/10">
                <h3 class="text-base font-bold text-slate-900 dark:text-slate-100" id="modalTitle">
                    Tambah Transaksi Konsumen
                </h3>
                <button type="button" onclick="closeTransactionModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form id="transactionForm" onsubmit="saveTransaction(event)">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="transactionId">

                <div class="px-6 py-6 space-y-5 max-h-[70vh] overflow-y-auto">
                    <!-- Row 1: Nama Konsumen -->
                    <div>
                        <label for="nama_konsumen" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nama Konsumen *</label>
                        <div class="relative">
                            <input type="text" name="nama_konsumen" id="nama_konsumen" required
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white"
                                   placeholder="Contoh: PK05/25/000125 atau Nama Konsumen">
                        </div>
                    </div>

                    <!-- Row 2: Tgl Bukti 1 & No Bukti 1 -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tgl_bukti_1" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Bukti 1 *</label>
                            <input type="date" name="tgl_bukti_1" id="tgl_bukti_1" required
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white">
                        </div>
                        <div>
                            <label for="no_bukti_1" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">No. Bukti 1 *</label>
                            <input type="text" name="no_bukti_1" id="no_bukti_1" required
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white"
                                   placeholder="Contoh: IA05/25/000014">
                        </div>
                    </div>

                    <!-- Row 3: Saldo Awal, Mutasi Debet, Mutasi Kredit -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50/50 dark:bg-slate-950/40 p-4 rounded-2xl border border-slate-100 dark:border-slate-850">
                        <div>
                            <label for="saldo_awal" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Saldo Awal</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <span class="text-xs font-semibold text-slate-400">Rp</span>
                                </div>
                                <input type="number" name="saldo_awal" id="saldo_awal" min="0" step="any"
                                       class="w-full pl-9 pr-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white calc-trigger"
                                       placeholder="0">
                            </div>
                        </div>
                        <div>
                            <label for="mutasi_debet" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Mutasi Debet</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <span class="text-xs font-semibold text-slate-400">Rp</span>
                                </div>
                                <input type="number" name="mutasi_debet" id="mutasi_debet" min="0" step="any"
                                       class="w-full pl-9 pr-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white calc-trigger"
                                       placeholder="0">
                            </div>
                        </div>
                        <div>
                            <label for="mutasi_kredit" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Mutasi Kredit</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <span class="text-xs font-semibold text-slate-400">Rp</span>
                                </div>
                                <input type="number" name="mutasi_kredit" id="mutasi_kredit" min="0" step="any"
                                       class="w-full pl-9 pr-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white calc-trigger"
                                       placeholder="0">
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Saldo Akhir (AUTOMATIC CALCULATED) -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-950/20 dark:to-indigo-950/20 p-4 rounded-2xl border border-blue-100/50 dark:border-blue-900/20 flex items-center justify-between">
                        <div>
                            <h4 class="text-xs font-bold text-blue-900 dark:text-blue-300 uppercase tracking-wider">Saldo Akhir</h4>
                            <p class="text-[11px] text-blue-700/70 dark:text-blue-400/60 mt-0.5">Saldo Awal + Debet - Kredit</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-indigo-500 dark:text-indigo-400 mr-1">Rp</span>
                            <span class="text-xl font-extrabold text-indigo-900 dark:text-indigo-200 tracking-tight" id="liveSaldoAkhir">0</span>
                        </div>
                    </div>

                    <!-- Row 5: Tgl Bukti 2 & No Bukti 2 (Orange Field) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 dark:border-slate-800 pt-4">
                        <div>
                            <label for="tgl_bukti_2" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Bukti 2 (Mutasi)</label>
                            <input type="date" name="tgl_bukti_2" id="tgl_bukti_2"
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white">
                        </div>
                        <div>
                            <label for="no_bukti_2" class="block text-xs font-semibold text-amber-700 dark:text-amber-400 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                No. Bukti 2 (Orange Field)
                            </label>
                            <input type="text" name="no_bukti_2" id="no_bukti_2"
                                   class="w-full px-3.5 py-2 text-sm bg-amber-50/20 dark:bg-amber-950/10 border border-amber-200 dark:border-amber-900/40 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all dark:text-white placeholder-amber-600/40"
                                   placeholder="Nomor bukti pembayaran / mutasi">
                        </div>
                    </div>

                    <!-- Row 6: Keterangan & No Polisi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="keterangan" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Keterangan</label>
                            <input type="text" name="keterangan" id="keterangan"
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white"
                                   placeholder="Contoh: BUPOT, OR, dll.">
                        </div>
                        <div>
                            <label for="no_polisi" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">No Polisi</label>
                            <input type="text" name="no_polisi" id="no_polisi"
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white"
                                   placeholder="Contoh: B 1234 CDD atau NADIA RAHMAD">
                        </div>
                    </div>

                    <!-- Row 7: No Polis & SPK Asuransi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="no_polis" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">No Polis</label>
                            <input type="text" name="no_polis" id="no_polis"
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white"
                                   placeholder="Nomor polis asuransi">
                        </div>
                        <div>
                            <label for="spk_asuransi" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">SPK Asuransi</label>
                            <input type="text" name="spk_asuransi" id="spk_asuransi"
                                   class="w-full px-3.5 py-2 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white"
                                   placeholder="Nomor SPK Asuransi">
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/10 flex items-center justify-end gap-3.5">
                    <button type="button" onclick="closeTransactionModal()" class="px-4.5 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Batalkan
                    </button>
                    <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg shadow-blue-500/10 rounded-xl transition-all flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Live calculation logic
    const calcTriggers = document.querySelectorAll('.calc-trigger');
    const liveSaldoAkhir = document.getElementById('liveSaldoAkhir');
    
    function calculateLiveSaldoAkhir() {
        const saldoAwal = parseFloat(document.getElementById('saldo_awal').value) || 0;
        const mutasiDebet = parseFloat(document.getElementById('mutasi_debet').value) || 0;
        const mutasiKredit = parseFloat(document.getElementById('mutasi_kredit').value) || 0;
        
        const saldoAkhir = saldoAwal + mutasiDebet - mutasiKredit;
        liveSaldoAkhir.textContent = new Intl.NumberFormat('id-ID').format(saldoAkhir);
    }
    
    calcTriggers.forEach(input => {
        input.addEventListener('input', calculateLiveSaldoAkhir);
    });
</script>
