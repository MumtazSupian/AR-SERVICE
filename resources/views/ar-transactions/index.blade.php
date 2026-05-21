<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AR Service - Manajemen Piutang Konsumen</title>

    <!-- Meta SEO -->
    <meta name="description"
        content="Sistem Informasi AR Service - Kelola data piutang konsumen secara akurat, modern, dan real-time.">

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Scripts & Styles via Vite / Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        /* Custom smooth scrollbar for premium look */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(241, 245, 249, 1);
        }

        .dark ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 1);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(203, 213, 225, 1);
            border-radius: 9999px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: rgba(51, 65, 85, 1);
            border-radius: 9999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 1);
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: rgba(71, 85, 105, 1);
        }

        /* Balanced table spacing */
        #arTable th,
        #arTable td {
            padding: 1rem 0.9rem !important;
        }

        #arTable thead th {
            padding-top: 0.95rem !important;
            padding-bottom: 0.95rem !important;
        }

        #arTable tbody td {
            padding-top: 0.85rem !important;
            padding-bottom: 0.85rem !important;
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-slate-950 transition-colors duration-200">
    <div class="flex flex-col h-screen">
        <!-- Main Navbar -->
        <nav class="sticky top-0 z-40 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 h-16 flex-shrink-0">
            <div class="max-w-full px-8 xl:px-12">
                <div class="flex items-center justify-between h-16">
                    <!-- Sidebar Toggle + Logo / Brand -->
                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer" title="Toggle Sidebar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-xl overflow-hidden bg-slate-900 shadow-sm">
                                <img src="{{ asset('assets/suzuki-icon.jpeg') }}" alt="Suzuki Icon"
                                    class="w-full h-full object-cover">
                            </div>
                            <div>
                                <span
                                    class="text-base font-extrabold font-display text-slate-900 dark:text-white tracking-tight">AR
                                    SERVICE</span>
                                <span
                                    class="block text-[10px] text-slate-500 dark:text-slate-400 font-medium -mt-1 tracking-wider uppercase">Piutang
                                    Konsumen</span>
                            </div>
                        </div>
                    </div>

                    <!-- Theme Toggle & Quick Actions -->
                    <div class="flex items-center gap-4">
                        <!-- Dark Mode Toggle Button -->
                        <button onclick="toggleDarkMode()"
                            class="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                            title="Ubah Tema">
                            <!-- Sun Icon -->
                            <svg id="sunIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l-.707.707M12 8a4 4 0 100 8 4 4 0 000-8z">
                                </path>
                            </svg>
                            <!-- Moon Icon -->
                            <svg id="moonIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar + Main Content Wrapper -->
        <div class="flex flex-1 overflow-hidden">
            <!-- Sidebar Backdrop Mobile -->
            <div id="sidebarBackdrop" class="hidden fixed inset-0 bg-black/50 z-20 lg:hidden" onclick="toggleSidebar()"></div>

            <!-- Sidebar -->
            <aside id="sidebar" class="fixed lg:static left-0 top-16 lg:top-0 h-[calc(100vh-4rem)] w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 overflow-y-auto z-30 lg:z-0 -translate-x-full lg:translate-x-0 transition-transform duration-300 flex-shrink-0">
                <nav class="p-6 space-y-2">
                    <!-- Dashboard -->
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors group">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-slate-700 dark:group-hover:text-slate-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l4-4m0 0l4 4m-4-4V5"></path>
                        </svg>
                        <span class="font-semibold text-sm whitespace-nowrap">Dashboard</span>
                    </a>

                    <!-- BP (Bill Payment) -->
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors group">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-slate-700 dark:group-hover:text-slate-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-semibold text-sm whitespace-nowrap">BP</span>
                    </a>

                    <!-- GR (Goods Receipt) with Dropdown -->
                    <div class="group">
                        <button onclick="toggleGrDropdown()" class="w-full flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-slate-700 dark:group-hover:text-slate-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-semibold text-sm flex-1 whitespace-nowrap">GR</span>
                            <svg id="grDropdownIcon" class="w-4 h-4 text-slate-500 transform transition-transform flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="grDropdown" class="hidden pl-4 space-y-1 mt-1">
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 flex-shrink-0"></span>
                                <span class="whitespace-nowrap">CINERE</span>
                            </a>
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 flex-shrink-0"></span>
                                <span class="whitespace-nowrap">JATIASIH</span>
                            </a>
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 flex-shrink-0"></span>
                                <span class="whitespace-nowrap">CIANJUR</span>
                            </a>
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 flex-shrink-0"></span>
                                <span class="whitespace-nowrap">CIAWI</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto">
                <div class="max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
            <!-- Title Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black font-display tracking-tight text-slate-900 dark:text-white">
                        Rekapitulasi Piutang</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola data saldo awal, mutasi,
                        rekonsiliasi GL, dan saldo akhir konsumen secara instan.</p>
                </div>
                <!-- Server Time Widget -->
                <div
                    class="hidden sm:flex items-center gap-4 px-5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800 rounded-2xl shadow-sm text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span>Waktu Server: <span id="serverTime">{{ now()->format('d F Y, H:i') }}</span> WIB</span>
                </div>
            </div>

            <!-- 2. CONTROL PANEL (SEARCH, LIMIT, ADD BUTTON) -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800 rounded-3xl p-6 shadow-sm flex flex-col md:flex-row items-center justify-between gap-5">
                <!-- Search bar with keyboard shortcut -->
                <div class="relative w-full md:max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="h-4.5 w-4.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="searchInput" oninput="handleSearch(this.value)"
                        class="w-full pl-10 pr-14 py-3 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:text-white placeholder-slate-400"
                        placeholder="Cari konsumen, no. bukti, plat/no. polisi, polis...">
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none hidden sm:flex">
                        <span
                            class="px-1.5 py-0.5 text-[9px] font-bold text-slate-400 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg shadow-2xs">Ctrl
                            + K</span>
                    </div>
                </div>

                <!-- Page limits and "Add" Button -->
                <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                    <!-- Limit Select -->
                    <div class="flex items-center gap-2">
                        <span
                            class="text-xs text-slate-400 font-semibold whitespace-nowrap hidden sm:inline">Tampilkan:</span>
                        <select id="limitSelect" onchange="handleLimitChange(this.value)"
                            class="px-4 py-2.5 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 dark:text-slate-300 font-semibold cursor-pointer">
                            <option value="25">25 Baris</option>
                            <option value="50" selected>50 Baris</option>
                            <option value="100">100 Baris</option>
                            <option value="all">Semua Data</option>
                        </select>
                    </div>

                    <!-- Add Transaction Button -->
                    <button onclick="openAddModal()"
                        class="px-6 py-3 text-sm font-semibold text-white bg-slate-800 hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 rounded-xl transition-colors flex items-center gap-2 cursor-pointer whitespace-nowrap">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Tambah Data
                    </button>
                </div>
            </div>

            <!-- 3. MAIN INTERACTIVE DATA TABLE -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800 rounded-3xl overflow-hidden shadow-sm">
                <!-- Overflow container with responsive design -->
                <div class="overflow-x-auto w-full">
                    <table class="w-full table-auto border-collapse" id="arTable">
                        <!-- Double Header to match photo exact columns -->
                        <thead>
                            <!-- Header Row 1 -->
                            <tr
                                class="bg-slate-800 dark:bg-slate-950 border-b border-slate-700 dark:border-slate-800 text-[11px] font-bold text-white uppercase tracking-wider text-center">
                                <th class="w-12 px-3 py-3.5 border-r border-slate-700 dark:border-slate-700"
                                    rowspan="2">No</th>
                                <th class="w-40 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700 cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors"
                                    rowspan="2" onclick="handleSort('nama_konsumen')">
                                    <div class="flex items-center justify-center gap-1">
                                        Nama Konsumen
                                        <span id="sort-nama_konsumen" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="w-28 px-3.5 py-3 border-r border-slate-100 dark:border-slate-800 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                    rowspan="2" onclick="handleSort('tgl_bukti_1')">
                                    <div class="flex items-center justify-center gap-1">
                                        Tgl. Bukti
                                        <span id="sort-tgl_bukti_1" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="w-28 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700 cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors"
                                    rowspan="2" onclick="handleSort('no_bukti_1')">
                                    <div class="flex items-center justify-center gap-1">
                                        No. Bukti
                                        <span id="sort-no_bukti_1" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="w-24 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700 cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors text-right"
                                    rowspan="2" onclick="handleSort('saldo_awal')">
                                    <div class="flex items-center justify-end gap-1">
                                        Saldo Awal
                                        <span id="sort-saldo_awal" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="px-3.5 py-2 border-r border-b border-slate-700 dark:border-slate-700"
                                    colspan="2">Mutasi</th>
                                <th class="w-28 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700 cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors"
                                    rowspan="2" onclick="handleSort('tgl_bukti_2')">
                                    <div class="flex items-center justify-center gap-1">
                                        Tgl. Bukti
                                        <span id="sort-tgl_bukti_2" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <!-- Orange background field same as photo -->
                                <th class="w-28 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700 bg-slate-700 dark:bg-slate-800 text-white cursor-pointer hover:bg-slate-600 dark:hover:bg-slate-700 transition-colors"
                                    rowspan="2" onclick="handleSort('no_bukti_2')">
                                    <div class="flex items-center justify-center gap-1">
                                        No. Bukti
                                        <span id="sort-no_bukti_2" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="w-24 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700 cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors text-right"
                                    rowspan="2" onclick="handleSort('saldo_akhir')">
                                    <div class="flex items-center justify-end gap-1">
                                        Saldo Akhir
                                        <span id="sort-saldo_akhir" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="w-28 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700"
                                    rowspan="2">Keterangan</th>
                                <th class="w-36 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700"
                                    rowspan="2">No Polisi</th>
                                <th class="w-24 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700"
                                    rowspan="2">No Polis</th>
                                <th class="w-36 px-3.5 py-3 border-r border-slate-700 dark:border-slate-700"
                                    rowspan="2">SPK Asuransi</th>
                                <th class="w-20 px-3 py-3 border-r border-slate-700 dark:border-slate-700"
                                    rowspan="2">Aksi</th>

                            </tr>
                            <!-- Header Row 2 for Mutasi child headers -->
                            <tr
                                class="bg-slate-800 dark:bg-slate-950 border-b border-slate-700 dark:border-slate-800 text-[10px] font-bold text-white uppercase tracking-wider text-center">
                                <th class="w-28 px-3.5 py-2 border-r border-slate-700 dark:border-slate-700 text-right cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors"
                                    onclick="handleSort('mutasi_debet')">
                                    <div class="flex items-center justify-end gap-1">
                                        Debet
                                        <span id="sort-mutasi_debet" class="text-[9px]"></span>
                                    </div>
                                </th>
                                <th class="w-28 px-3.5 py-2 border-r border-slate-700 dark:border-slate-700 text-right cursor-pointer hover:bg-slate-700 dark:hover:bg-slate-700 transition-colors"
                                    onclick="handleSort('mutasi_kredit')">
                                    <div class="flex items-center justify-end gap-1">
                                        Kredit
                                        <span id="sort-mutasi_kredit" class="text-[9px]"></span>
                                    </div>
                                </th>
                            </tr>
                        </thead>

                        <!-- Table Body rows -->
                        <tbody id="tableBody" class="divide-y divide-slate-100 dark:divide-slate-800">
                            @include('ar-transactions.partials.table-rows')
                        </tbody>

                        <!-- Table Footer (Reconciliation bottom panel same as photo) -->
                        <tfoot
                            class="border-t-2 border-slate-300 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40 text-[13px] font-bold">
                            <!-- 1. Row TOTAL -->
                            <tr class="border-b border-slate-250 dark:border-slate-850">
                                <td class="px-3 py-3.5 text-center text-slate-400"></td>
                                <td
                                    class="px-4 py-3.5 text-slate-900 dark:text-white uppercase tracking-wider font-extrabold">
                                    Total</td>
                                <td class="px-4 py-3.5"></td>
                                <td class="px-4 py-3.5"></td>
                                <!-- Saldo Awal Total -->
                                <td class="px-4 py-3.5 text-right text-slate-900 dark:text-white whitespace-nowrap"
                                    id="totalSaldoAwal">
                                    {{ number_format($totals['saldo_awal'], 0, ',', '.') }}
                                </td>
                                <!-- Mutasi Debet Total -->
                                <td class="px-4 py-3.5 text-right text-emerald-600 dark:text-emerald-400 whitespace-nowrap"
                                    id="totalMutasiDebet">
                                    {{ number_format($totals['mutasi_debet'], 0, ',', '.') }}
                                </td>
                                <!-- Mutasi Kredit Total -->
                                <td class="px-4 py-3.5 text-right text-rose-600 dark:text-rose-400 whitespace-nowrap"
                                    id="totalMutasiKredit">
                                    {{ number_format($totals['mutasi_kredit'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5"></td>
                                <td class="px-4 py-3.5"></td>
                                <!-- Saldo Akhir Total -->
                                <td class="px-4 py-3.5 text-right text-indigo-700 dark:text-indigo-400 font-extrabold whitespace-nowrap"
                                    id="totalSaldoAkhir">
                                    {{ number_format($totals['saldo_akhir'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5" colspan="5"></td>
                            </tr>

                            <!-- 2. Row GL (General Ledger - Dynamic Reconciliation Input) -->
                            <tr class="border-b border-slate-250 dark:border-slate-850">
                                <td class="px-3 py-3.5 text-center text-slate-400"></td>
                                <td
                                    class="px-4 py-3.5 text-slate-900 dark:text-white uppercase tracking-wider font-extrabold">
                                    GL</td>
                                <td class="px-4 py-3.5"></td>
                                <td class="px-4 py-3.5"></td>
                                <!-- Saldo Awal GL (same as total) -->
                                <td class="px-4 py-3.5 text-right text-slate-900 dark:text-white whitespace-nowrap font-medium"
                                    id="glSaldoAwal">
                                    {{ number_format($totals['saldo_awal'], 0, ',', '.') }}
                                </td>
                                <!-- Mutasi Debet GL (same as total) -->
                                <td class="px-4 py-3.5 text-right text-emerald-600 dark:text-emerald-400 whitespace-nowrap font-medium"
                                    id="glMutasiDebet">
                                    {{ number_format($totals['mutasi_debet'], 0, ',', '.') }}
                                </td>
                                <!-- Mutasi Kredit GL (same as total) -->
                                <td class="px-4 py-3.5 text-right text-rose-600 dark:text-rose-400 whitespace-nowrap font-medium"
                                    id="glMutasiKredit">
                                    {{ number_format($totals['mutasi_kredit'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5"></td>
                                <td
                                    class="px-4 py-3.5 text-slate-600 dark:text-slate-400 whitespace-nowrap font-medium">
                                    -</td>
                                <!-- Saldo Akhir GL in box -->
                                <td class="px-4 py-3.5 text-right text-indigo-600 dark:text-indigo-400 font-extrabold whitespace-nowrap"
                                    id="glValueDisplay">
                                    {{ number_format($totals['saldo_akhir'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5" colspan="6"></td>
                            </tr>

                            <!-- 3. Row SELISIH -->
                            <tr class="bg-slate-50/30 dark:bg-slate-800/20">
                                <td class="px-3 py-3.5 text-center text-slate-400"></td>
                                <td
                                    class="px-4 py-3.5 text-slate-900 dark:text-white uppercase tracking-wider font-extrabold">
                                    SELISIH</td>
                                <td class="px-4 py-3.5"></td>
                                <td class="px-4 py-3.5"></td>
                                <!-- Selisih Saldo Awal -->
                                <td class="px-4 py-3.5 text-right text-slate-500 dark:text-slate-500 whitespace-nowrap font-medium"
                                    id="selisihSaldoAwal">
                                    -
                                </td>
                                <!-- Selisih Mutasi Debet -->
                                <td class="px-4 py-3.5 text-right text-slate-500 dark:text-slate-500 whitespace-nowrap font-medium"
                                    id="selisihMutasiDebet">
                                    -
                                </td>
                                <!-- Selisih Mutasi Kredit -->
                                <td class="px-4 py-3.5 text-right text-slate-500 dark:text-slate-500 whitespace-nowrap font-medium"
                                    id="selisihMutasiKredit">
                                    -
                                </td>
                                <td class="px-4 py-3.5"></td>
                                <td class="px-4 py-3.5"></td>
                                <!-- Selisih Saldo Akhir -->
                                <td class="px-4 py-3.5 text-right text-slate-500 dark:text-slate-500 whitespace-nowrap font-medium"
                                    id="selisihValue">
                                    -
                                </td>
                                <td class="px-4 py-3.5" colspan="6"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Modern dynamic Pagination Footer -->
                @if ($transactions instanceof \Illuminate\Pagination\LengthAwarePaginator && $transactions->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between"
                        id="paginationContainer">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modals & Toasts Component Imports -->
    @include('ar-transactions.partials.form-modal')

    <!-- Success Floating Toast Component -->
    <div id="toast"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4.5 py-3 rounded-2xl bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-2xl transition-all duration-300 transform translate-y-10 opacity-0 pointer-events-none">
        <div class="flex items-center justify-center w-6 h-6 rounded-full bg-emerald-500 text-white font-bold text-xs">
            ✓
        </div>
        <span class="text-xs font-semibold" id="toastMessage">Transaksi konsumen berhasil disimpan.</span>
    </div>

    <!-- Confirm Delete Modal Backdrop -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-slate-900/60 dark:bg-slate-950/80 backdrop-blur-sm"
                aria-hidden="true" onclick="closeDeleteModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200/50 dark:border-slate-800 scale-95 opacity-0 duration-300 ease-out"
                id="deletePanel">
                <div class="px-6 pt-6 pb-4">
                    <div class="sm:flex sm:items-start">
                        <div
                            class="mx-auto flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-xl bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white" id="deleteModalTitle">
                                Hapus Transaksi Konsumen
                            </h3>
                            <div class="mt-2">
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Apakah Anda yakin ingin menghapus data transaksi konsumen <strong
                                        id="deleteConsName" class="text-slate-800 dark:text-slate-200"></strong>?
                                    Tindakan ini bersifat permanen.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="px-6 py-4 bg-slate-50/50 dark:bg-slate-800/10 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl cursor-pointer">
                        Batalkan
                    </button>
                    <button type="button" id="confirmDeleteBtn"
                        class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-sm transition-all cursor-pointer">
                        Hapus Permanen
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN JAVASCRIPT LOGIC -->
    <script>
        // Global variables for search, paginate & sorting states
        let searchTimeout = null;
        let currentSearch = '';
        let currentSortBy = 'id';
        let currentSortOrder = 'asc';
        let currentLimit = '50';
        let deleteTxId = null;

        // Dark Mode Configuration
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.getElementById('sunIcon').classList.remove('hidden');
            document.getElementById('moonIcon').classList.add('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            document.getElementById('sunIcon').classList.add('hidden');
            document.getElementById('moonIcon').classList.remove('hidden');
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            if (isDark) {
                localStorage.setItem('theme', 'dark');
                document.getElementById('sunIcon').classList.remove('hidden');
                document.getElementById('moonIcon').classList.add('hidden');
            } else {
                localStorage.setItem('theme', 'light');
                document.getElementById('sunIcon').classList.add('hidden');
                document.getElementById('moonIcon').classList.remove('hidden');
            }
        }

        // Toggle Sidebar Visibility on Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        // Toggle GR Dropdown Menu
        function toggleGrDropdown() {
            const dropdown = document.getElementById('grDropdown');
            const icon = document.getElementById('grDropdownIcon');
            dropdown.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        // Live Clock Widget Refresh
        setInterval(() => {
            const options = {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('serverTime').textContent = new Date().toLocaleDateString('id-ID', options) +
                ' WIB';
        }, 60000);

        // Fetch transactions with full AJAX support
        function fetchTransactions(page = 1) {
            const url = new URL(window.location.origin + '/ar-transactions');
            url.searchParams.set('search', currentSearch);
            url.searchParams.set('sort_by', currentSortBy);
            url.searchParams.set('sort_order', currentSortOrder);
            url.searchParams.set('per_page', currentLimit);
            url.searchParams.set('page', page);

            // Fetch AJAX Request
            fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Update table body
                    document.getElementById('tableBody').innerHTML = data.html;

                    // Update summary footer
                    document.getElementById('totalSaldoAwal').textContent = new Intl.NumberFormat('id-ID').format(data
                        .totals.saldo_awal);
                    document.getElementById('totalMutasiDebet').textContent = new Intl.NumberFormat('id-ID').format(data
                        .totals.mutasi_debet);
                    document.getElementById('totalMutasiKredit').textContent = new Intl.NumberFormat('id-ID').format(
                        data.totals.mutasi_kredit);
                    document.getElementById('totalSaldoAkhir').textContent = new Intl.NumberFormat('id-ID').format(data
                        .totals.saldo_akhir);

                    // Update metrics cards
                    document.getElementById('metricSaldoAkhir').textContent = 'Rp ' + new Intl.NumberFormat('id-ID')
                        .format(data.totals.saldo_akhir);
                    document.getElementById('metricMutasiDebet').textContent = 'Rp ' + new Intl.NumberFormat('id-ID')
                        .format(data.totals.mutasi_debet);
                    document.getElementById('metricMutasiKredit').textContent = 'Rp ' + new Intl.NumberFormat('id-ID')
                        .format(data.totals.mutasi_kredit);

                    // Update pagination
                    const pagContainer = document.getElementById('paginationContainer');
                    if (pagContainer) {
                        if (data.pagination) {
                            pagContainer.style.display = 'flex';
                            pagContainer.innerHTML = data.pagination;
                            // Bind pagination click events
                            bindPaginationEvents();
                        } else {
                            pagContainer.style.display = 'none';
                        }
                    }

                    // Update difference reconciliation
                    calculateDifference();
                })
                .catch(error => console.error('Gagal mengambil data:', error));
        }

        // Live reconciliation panel calculation
        function calculateDifference() {
            const totalSaldoAkhir = parseFloat(document.getElementById('totalSaldoAkhir').textContent.replace(/\./g, '')
                .replace(/,/g, '.')) || 0;
            const glValueElement = document.getElementById('glValueDisplay');

            // Get GL value from element (or use total as default)
            let glValue = totalSaldoAkhir;
            if (glValueElement) {
                const glText = glValueElement.textContent.trim();
                glValue = parseFloat(glText.replace(/\./g, '').replace(/,/g, '.')) || totalSaldoAkhir;
            }

            // Calculate difference
            const difference = totalSaldoAkhir - glValue;

            // Update Selisih values
            const selisihSaldoAwal = document.getElementById('selisihSaldoAwal');
            const selisihMutasiDebet = document.getElementById('selisihMutasiDebet');
            const selisihMutasiKredit = document.getElementById('selisihMutasiKredit');
            const selisihValue = document.getElementById('selisihValue');

            if (difference === 0) {
                if (selisihSaldoAwal) selisihSaldoAwal.textContent = '-';
                if (selisihMutasiDebet) selisihMutasiDebet.textContent = '-';
                if (selisihMutasiKredit) selisihMutasiKredit.textContent = '-';
                if (selisihValue) selisihValue.textContent = '-';
            } else {
                const formattedDiff = new Intl.NumberFormat('id-ID').format(Math.abs(difference));
                const displayDiff = difference > 0 ? `+${formattedDiff}` : `-${formattedDiff}`;

                if (selisihSaldoAwal) selisihSaldoAwal.innerHTML =
                    `<span class="text-rose-600 dark:text-rose-400">${displayDiff}</span>`;
                if (selisihMutasiDebet) selisihMutasiDebet.innerHTML =
                    `<span class="text-rose-600 dark:text-rose-400">${displayDiff}</span>`;
                if (selisihMutasiKredit) selisihMutasiKredit.innerHTML =
                    `<span class="text-rose-600 dark:text-rose-400">${displayDiff}</span>`;
                if (selisihValue) selisihValue.innerHTML =
                    `<span class="text-rose-600 dark:text-rose-400">${displayDiff}</span>`;
            }
        }

        // Search trigger with bounce input limit
        function handleSearch(val) {
            clearTimeout(searchTimeout);
            currentSearch = val;
            searchTimeout = setTimeout(() => {
                fetchTransactions(1);
            }, 300);
        }

        // Page Limits modifier
        function handleLimitChange(val) {
            currentLimit = val;
            fetchTransactions(1);
        }

        // Table sorting dynamic logic
        function handleSort(column) {
            if (currentSortBy === column) {
                currentSortOrder = currentSortOrder === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortBy = column;
                currentSortOrder = 'asc';
            }

            // Remove indicators from all headers
            const indicators = document.querySelectorAll('[id^="sort-"]');
            indicators.forEach(ind => ind.textContent = '');

            // Set current header indicator
            const currentInd = document.getElementById('sort-' + column);
            if (currentInd) {
                currentInd.textContent = currentSortOrder === 'asc' ? ' ▲' : ' ▼';
            }

            fetchTransactions(1);
        }

        // Bind clicks to AJAX pagination buttons dynamically
        function bindPaginationEvents() {
            const links = document.querySelectorAll('#paginationContainer a');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = new URL(this.href);
                    const page = url.searchParams.get('page');
                    fetchTransactions(page);
                });
            });
        }

        // Show toast premium custom card
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMessage').textContent = message;
            toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');

            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
            }, 4000);
        }

        // Edit GL Value function
        function editGLValue() {
            const glInput = document.getElementById('glInputValue');
            const currentValue = parseInt(glInput.value) || 0;

            const newValue = prompt('Masukkan nilai GL Saldo Akhir:', new Intl.NumberFormat('id-ID').format(currentValue));

            if (newValue !== null && newValue.trim() !== '') {
                // Remove formatting and parse
                const cleanValue = parseInt(newValue.replace(/\./g, '').replace(/,/g, '')) || 0;
                glInput.value = cleanValue;

                // Update display with formatted value
                const glValueDisplay = document.getElementById('glValueDisplay');
                glValueDisplay.textContent = new Intl.NumberFormat('id-ID').format(cleanValue);

                // Recalculate difference
                calculateDifference();
            }
        }

        // Modal Action logic
        const modal = document.getElementById('transactionModal');
        const modalPanel = document.getElementById('modalPanel');

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Transaksi Konsumen';
            document.getElementById('transactionForm').reset();
            document.getElementById('transactionId').value = '';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('liveSaldoAkhir').textContent = '0';

            // Set date Bukti 1 as today's date
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tgl_bukti_1').value = today;

            modal.classList.remove('hidden');
            setTimeout(() => {
                modalPanel.classList.remove('scale-95', 'opacity-0');
            }, 50);
        }

        function openEditModal(id) {
            fetch(`/ar-transactions/${id}`)
                .then(res => res.json())
                .then(tx => {
                    document.getElementById('modalTitle').textContent = 'Edit Transaksi Konsumen';
                    document.getElementById('transactionId').value = tx.id;
                    document.getElementById('formMethod').value = 'PUT';

                    document.getElementById('nama_konsumen').value = tx.nama_konsumen;
                    document.getElementById('tgl_bukti_1').value = tx.tgl_bukti_1 ? tx.tgl_bukti_1.substring(0, 10) :
                        '';
                    document.getElementById('no_bukti_1').value = tx.no_bukti_1;
                    document.getElementById('saldo_awal').value = parseFloat(tx.saldo_awal) || 0;
                    document.getElementById('mutasi_debet').value = parseFloat(tx.mutasi_debet) || 0;
                    document.getElementById('mutasi_kredit').value = parseFloat(tx.mutasi_kredit) || 0;
                    document.getElementById('tgl_bukti_2').value = tx.tgl_bukti_2 ? tx.tgl_bukti_2.substring(0, 10) :
                        '';
                    document.getElementById('no_bukti_2').value = tx.no_bukti_2 || '';
                    document.getElementById('keterangan').value = tx.keterangan || '';
                    document.getElementById('no_polisi').value = tx.no_polisi || '';
                    document.getElementById('no_polis').value = tx.no_polis || '';
                    document.getElementById('spk_asuransi').value = tx.spk_asuransi || '';

                    // Trigger live calculator
                    calculateLiveSaldoAkhir();

                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        modalPanel.classList.remove('scale-95', 'opacity-0');
                    }, 50);
                })
                .catch(error => console.error('Gagal mengambil data untuk edit:', error));
        }

        function closeTransactionModal() {
            modalPanel.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 250);
        }

        // Save (Submit Form logic using AJAX)
        function saveTransaction(e) {
            e.preventDefault();
            const form = document.getElementById('transactionForm');
            const formData = new FormData(form);
            const id = document.getElementById('transactionId').value;

            const isEdit = id !== '';
            const url = isEdit ? `/ar-transactions/${id}` : '/ar-transactions';

            fetch(url, {
                    method: 'POST', // Form handles PUT internally with spoofing
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        closeTransactionModal();
                        showToast(data.message);

                        // Fetch list fresh data
                        fetchTransactions();

                        // If add mode, update total metrics
                        if (!isEdit) {
                            const currentTotal = parseInt(document.getElementById('metricTotalTx').textContent) || 0;
                            document.getElementById('metricTotalTx').textContent = currentTotal + 1;
                        }
                    }
                })
                .catch(err => console.error('Gagal menyimpan:', err));
        }

        // Delete confirmation logic
        const deleteModal = document.getElementById('deleteModal');
        const deletePanel = document.getElementById('deletePanel');

        function confirmDelete(id, name) {
            deleteTxId = id;
            document.getElementById('deleteConsName').textContent = name;
            deleteModal.classList.remove('hidden');
            setTimeout(() => {
                deletePanel.classList.remove('scale-95', 'opacity-0');
            }, 50);
        }

        function closeDeleteModal() {
            deletePanel.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                deleteModal.classList.add('hidden');
            }, 250);
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!deleteTxId) return;

            fetch(`/ar-transactions/${deleteTxId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        closeDeleteModal();
                        showToast(data.message);

                        // Fetch list fresh data
                        fetchTransactions();

                        // Update total metric count card
                        const currentTotal = parseInt(document.getElementById('metricTotalTx').textContent) ||
                            0;
                        if (currentTotal > 0) {
                            document.getElementById('metricTotalTx').textContent = currentTotal - 1;
                        }
                    }
                })
                .catch(err => console.error('Gagal menghapus:', err));
        });

        // Initialize Keyboard shortcut Ctrl+K to search field
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });

        // Initial setup on load
        window.addEventListener('DOMContentLoaded', () => {
            bindPaginationEvents();
            calculateDifference();

            // Close sidebar when a link is clicked on mobile
            const sidebarLinks = document.querySelectorAll('#sidebar a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        document.getElementById('sidebar').classList.add('-translate-x-full');
                    }
                });
            });
        });
    </script>
</body>

</html>
