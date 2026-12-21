<x-layouts.app
    title="Riwayat Transaksi & Arus Kas"
    active-nav="transactions"
    :pending-ai-count="$pendingAiCount"
    :restaurant-name="$restaurantName"
    :owner-name="$ownerName"
>
    <x-slot:headerActions>
        <a
            href="{{ url('/cuanjujur#cash') }}"
            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-lg bg-light-primary text-light-on-primary text-[15px] leading-5 font-semibold hover:bg-emerald-teal-hover active:scale-[0.98] transition-all duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
        >
            + Catat Kas Baru
        </a>
    </x-slot:headerActions>

    {{-- Top Segmented Tab Bar --}}
    <div role="tablist" aria-label="Jenis Riwayat" class="flex items-center gap-8 border-b border-light-outline">
        <button
            id="tab-sales"
            type="button"
            role="tab"
            aria-selected="true"
            onclick="switchHistoryTab('sales')"
            class="pb-3.5 border-b-2 border-light-primary text-light-primary text-[15px] leading-5 font-semibold cursor-pointer transition-colors duration-150"
        >
            Riwayat Transaksi Penjualan
        </button>
        <button
            id="tab-cashflow"
            type="button"
            role="tab"
            aria-selected="false"
            onclick="switchHistoryTab('cashflow')"
            class="pb-3.5 border-b-2 border-transparent text-light-on-surface-variant hover:text-light-on-surface text-[15px] leading-5 font-semibold cursor-pointer transition-colors duration-150"
        >
            Buku Arus Kas (Masuk &amp; Keluar)
        </button>
    </div>

    {{-- TAB 1: RIWAYAT TRANSAKSI PENJUALAN --}}
    <div id="panel-sales" class="flex flex-col gap-6">
        {{-- Filter Toolbar --}}
        <div class="bg-light-surface border border-light-outline rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 flex-1">
                <div class="relative flex items-center min-w-[240px] flex-1 max-w-sm">
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        id="tx-search"
                        type="search"
                        oninput="filterTransactions()"
                        placeholder="Cari nomor invoice atau nama menu..."
                        aria-label="Cari nomor invoice atau nama menu"
                        class="w-full pl-10 pr-4 py-2 rounded-lg bg-light-surface-variant border border-light-outline text-[14px] leading-5 text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                    >
                </div>

                <button
                    type="button"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-light-surface border border-light-outline text-light-on-surface hover:bg-light-surface-variant text-[13px] leading-[18px] font-semibold tabular-nums cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">calendar_today</span>
                    <span>01 Des – 16 Des 2026</span>
                </button>

                <select
                    id="tx-status"
                    onchange="filterTransactions()"
                    aria-label="Filter Status Transaksi"
                    class="px-3.5 py-2 rounded-lg bg-light-surface border border-light-outline text-[13px] leading-[18px] font-semibold text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                >
                    <option value="semua">Status: Semua</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <a
                href="{{ url('/cuanjujur/export/cash') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-light-surface border border-light-outline text-light-on-surface hover:bg-light-surface-variant text-[13px] leading-[18px] font-semibold transition-colors duration-150"
            >
                <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">download</span>
                <span>Ekspor Laporan</span>
            </a>
        </div>

        {{-- Sales History Table --}}
        <div class="bg-light-surface border border-light-outline rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-variant border-b border-light-outline text-light-on-surface-variant">
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">No. Invoice</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Tanggal &amp; Jam</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Produk Dibeli</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Subtotal</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Diskon</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Grand Total</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Status</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tx-table-body" class="divide-y divide-light-outline">
                        @foreach ($transactions as $index => $tx)
                            @php $isSelected = $index === 0; @endphp
                            <tr
                                data-tx-index="{{ $index }}"
                                data-search="{{ strtolower($tx['invoice'] . ' ' . $tx['summary']) }}"
                                data-status="{{ strtolower($tx['status']) }}"
                                class="tx-row transition-colors duration-150 {{ $isSelected ? 'bg-primary-tint' : 'hover:bg-light-surface-variant' }}"
                            >
                                <td class="py-3.5 px-4">
                                    <span class="text-[13px] leading-[18px] font-semibold tabular-nums {{ $isSelected ? 'text-light-primary' : 'text-light-on-surface' }}">
                                        {{ $tx['invoice'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-[14px] leading-5 text-light-on-surface-variant tabular-nums">{{ $tx['datetime'] }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-[14px] leading-5 text-light-on-surface">{{ $tx['summary'] }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="text-[14px] leading-5 text-light-on-surface tabular-nums">{{ $tx['subtotal'] }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="text-[14px] leading-5 tabular-nums {{ $tx['has_discount'] ? 'text-light-primary' : 'text-light-on-surface-variant' }}">
                                        {{ $tx['discount'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface tabular-nums">{{ $tx['grand_total'] }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold {{ $tx['status'] === 'Selesai' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-error-container text-light-on-error-container' }}">
                                        {{ $tx['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <button
                                        type="button"
                                        onclick="openTxDrawer({{ $index }})"
                                        class="text-[13px] leading-[18px] font-semibold text-light-primary hover:text-emerald-teal-hover cursor-pointer"
                                    >
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 2: BUKU ARUS KAS (MASUK & KELUAR) --}}
    <div id="panel-cashflow" class="hidden flex flex-col gap-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col gap-1.5">
                <span class="text-[13px] font-semibold text-light-on-surface-variant">Total Kas Masuk</span>
                <span class="text-[24px] leading-8 font-bold text-light-primary tabular-nums">Rp 18.450.000</span>
            </article>
            <article class="bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col gap-1.5">
                <span class="text-[13px] font-semibold text-light-on-surface-variant">Total Kas Keluar</span>
                <span class="text-[24px] leading-8 font-bold text-light-error tabular-nums">Rp 9.820.000</span>
            </article>
            <article class="bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col gap-1.5">
                <span class="text-[13px] font-semibold text-light-on-surface-variant">Saldo Kas Bersih</span>
                <span class="text-[24px] leading-8 font-bold text-light-on-surface tabular-nums">Rp 8.630.000</span>
            </article>
        </div>

        <div class="bg-light-surface border border-light-outline rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-variant border-b border-light-outline text-light-on-surface-variant">
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Tanggal</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Kategori</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Keterangan</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Sumber</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline">
                        @foreach ($cashLedger as $entry)
                            <tr class="hover:bg-light-surface-variant transition-colors duration-150">
                                <td class="py-3.5 px-4 text-[14px] text-light-on-surface-variant tabular-nums">{{ $entry['date'] }}</td>
                                <td class="py-3.5 px-4 text-[13px] font-semibold text-light-on-surface">{{ $entry['category'] }}</td>
                                <td class="py-3.5 px-4 text-[14px] text-light-on-surface">{{ $entry['note'] }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[12px] font-semibold {{ $entry['source'] === 'Kasir Otomatis' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-surface-variant border border-light-outline text-light-on-surface-variant' }}">
                                        {{ $entry['source'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right text-[14px] font-semibold tabular-nums {{ $entry['type'] === 'in' ? 'text-light-primary' : 'text-light-error' }}">
                                    {{ $entry['type'] === 'in' ? '+' : '-' }}{{ $entry['amount'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- RIGHT SLIDE-OVER DETAIL DRAWER (420px wide) --}}
    <x-slot:drawers>
        @php $firstTx = $transactions[0]; @endphp
        <aside
            id="detail-drawer"
            aria-label="Detail Transaksi"
            class="fixed top-0 right-0 w-full max-w-[420px] h-screen bg-light-surface border-l border-light-outline shadow-2xl p-6 flex flex-col justify-between gap-6 z-40 overflow-y-auto"
        >
            <div class="flex flex-col gap-6">
                {{-- Drawer Header --}}
                <header class="flex items-start justify-between gap-4 pb-4 border-b border-light-outline">
                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">Detail Transaksi</span>
                        <div class="flex items-center gap-2">
                            <h2 id="drawer-invoice" class="text-[18px] leading-[26px] font-semibold text-light-on-surface tabular-nums">{{ $firstTx['invoice'] }}</h2>
                            <span id="drawer-status-pill" class="inline-flex px-2.5 py-1 rounded-full bg-light-primary-container text-light-on-primary-container text-[12px] leading-4 font-semibold">
                                {{ $firstTx['status'] }}
                            </span>
                        </div>
                    </div>
                    <button
                        type="button"
                        onclick="closeTxDrawer()"
                        aria-label="Tutup panel detail"
                        class="p-1.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-variant hover:text-light-on-surface cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </header>

                {{-- Compact Metadata Grid --}}
                <div class="grid grid-cols-1 gap-2 p-4 rounded-xl bg-light-surface-variant border border-light-outline">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[14px] text-light-on-surface-variant">Waktu</span>
                        <span id="drawer-datetime" class="text-[13px] font-semibold text-light-on-surface tabular-nums">{{ $firstTx['datetime'] }} WIB</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[14px] text-light-on-surface-variant">Sinkron Buku Kas</span>
                        <span id="drawer-sync" class="text-[13px] font-semibold text-light-primary">{{ $firstTx['cash_sync'] }}</span>
                    </div>
                </div>

                {{-- Itemized Product List --}}
                <div class="flex flex-col gap-2.5">
                    <h3 class="text-[15px] leading-5 font-semibold text-light-on-surface">Rincian Produk Dibeli</h3>
                    <div id="drawer-items" class="divide-y divide-light-outline border border-light-outline rounded-xl px-4">
                        @foreach ($firstTx['items'] as $item)
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div class="flex flex-col">
                                    <span class="text-[13px] font-semibold text-light-on-surface">{{ $item['name'] }}</span>
                                    <span class="text-[13px] text-light-on-surface-variant tabular-nums">{{ $item['qty_price'] }}</span>
                                </div>
                                <span class="text-[13px] font-semibold text-light-on-surface tabular-nums">{{ $item['total'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payment Breakdown Box --}}
                <div class="bg-light-surface-variant border border-light-outline rounded-xl p-4 flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[14px] text-light-on-surface-variant">Subtotal</span>
                        <span id="drawer-subtotal" class="text-[13px] font-semibold text-light-on-surface tabular-nums">{{ $firstTx['subtotal'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[14px] text-light-on-surface-variant">Diskon</span>
                        <span id="drawer-discount" class="text-[13px] font-semibold text-light-primary tabular-nums">{{ $firstTx['discount'] }}</span>
                    </div>
                    <div class="border-t border-light-outline my-1"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-[18px] font-semibold text-light-on-surface">Grand Total</span>
                        <span id="drawer-grand-total" class="text-[18px] font-semibold text-light-on-surface tabular-nums">{{ $firstTx['grand_total'] }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-[14px] text-light-on-surface-variant">Jumlah Bayar</span>
                        <span id="drawer-paid" class="text-[13px] font-semibold text-light-on-surface tabular-nums">{{ $firstTx['paid'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[14px] text-light-on-surface-variant">Kembalian</span>
                        <span id="drawer-change" class="text-[13px] font-semibold text-light-primary tabular-nums">{{ $firstTx['change'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Drawer Footer Buttons --}}
            <footer class="grid grid-cols-2 gap-2.5 pt-4 border-t border-light-outline">
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-light-surface border border-light-outline text-light-on-surface hover:bg-light-surface-variant text-[13px] font-semibold cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">print</span>
                    <span>Cetak Ulang Struk</span>
                </button>
                <button
                    type="button"
                    onclick="closeTxDrawer(); switchHistoryTab('cashflow')"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-light-primary text-light-on-primary hover:bg-emerald-teal-hover text-[13px] font-semibold cursor-pointer"
                >
                    <span>Lihat di Buku Kas</span>
                </button>
            </footer>
        </aside>
    </x-slot:drawers>

    @push('scripts')
        <script>
            var TRANSACTIONS_DATA = @json($transactions);

            function closeTxDrawer() {
                var drawer = document.getElementById('detail-drawer');
                if (drawer) drawer.classList.add('hidden');
            }

            function openTxDrawer(index) {
                var tx = TRANSACTIONS_DATA[index];
                if (!tx) return;

                document.querySelectorAll('.tx-row').forEach(function (row) {
                    var isMatch = Number(row.getAttribute('data-tx-index')) === index;
                    row.classList.toggle('bg-primary-tint', isMatch);
                    row.classList.toggle('hover:bg-light-surface-variant', !isMatch);
                });

                document.getElementById('drawer-invoice').textContent = tx.invoice;
                var pill = document.getElementById('drawer-status-pill');
                pill.textContent = tx.status;
                pill.className = 'inline-flex px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold ' +
                    (tx.status === 'Selesai' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-error-container text-light-on-error-container');
                document.getElementById('drawer-datetime').textContent = tx.datetime + ' WIB';
                document.getElementById('drawer-sync').textContent = tx.cash_sync;
                document.getElementById('drawer-subtotal').textContent = tx.subtotal;
                document.getElementById('drawer-discount').textContent = tx.discount;
                document.getElementById('drawer-grand-total').textContent = tx.grand_total;
                document.getElementById('drawer-paid').textContent = tx.paid;
                document.getElementById('drawer-change').textContent = tx.change;

                var itemsEl = document.getElementById('drawer-items');
                itemsEl.innerHTML = tx.items.map(function (item) {
                    return '<div class="py-3.5 flex items-center justify-between gap-3">' +
                        '<div class="flex flex-col">' +
                            '<span class="text-[13px] font-semibold text-light-on-surface">' + item.name + '</span>' +
                            '<span class="text-[13px] text-light-on-surface-variant tabular-nums">' + item.qty_price + '</span>' +
                        '</div>' +
                        '<span class="text-[13px] font-semibold text-light-on-surface tabular-nums">' + item.total + '</span>' +
                    '</div>';
                }).join('');

                var drawer = document.getElementById('detail-drawer');
                if (drawer) drawer.classList.remove('hidden');
            }

            function switchHistoryTab(tab) {
                var isSales = tab === 'sales';
                document.getElementById('panel-sales').classList.toggle('hidden', !isSales);
                document.getElementById('panel-cashflow').classList.toggle('hidden', isSales);

                var tabSales = document.getElementById('tab-sales');
                var tabCash = document.getElementById('tab-cashflow');
                tabSales.setAttribute('aria-selected', isSales ? 'true' : 'false');
                tabCash.setAttribute('aria-selected', isSales ? 'false' : 'true');

                tabSales.className = 'pb-3.5 border-b-2 text-[15px] leading-5 font-semibold cursor-pointer transition-colors duration-150 ' +
                    (isSales ? 'border-light-primary text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-on-surface');
                tabCash.className = 'pb-3.5 border-b-2 text-[15px] leading-5 font-semibold cursor-pointer transition-colors duration-150 ' +
                    (!isSales ? 'border-light-primary text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-on-surface');

                if (!isSales) closeTxDrawer();
            }

            function filterTransactions() {
                var q = (document.getElementById('tx-search').value || '').toLowerCase().trim();
                var st = document.getElementById('tx-status').value;
                document.querySelectorAll('.tx-row').forEach(function (row) {
                    var matchQ = !q || row.getAttribute('data-search').indexOf(q) !== -1;
                    var matchSt = st === 'semua' || row.getAttribute('data-status') === st;
                    row.classList.toggle('hidden', !(matchQ && matchSt));
                });
            }
        </script>
    @endpush
</x-layouts.app>
