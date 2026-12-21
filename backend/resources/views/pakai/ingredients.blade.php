<x-layouts.app
    title="Produk, Resep & Bahan Baku"
    active-nav="products"
    :pending-ai-count="$pendingAiCount"
    :restaurant-name="$restaurantName"
    :owner-name="$ownerName"
>
    <x-slot:headerActions>
        <a
            href="{{ url('/cuanjujur#ingredients') }}"
            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-lg bg-light-primary text-light-on-primary text-[15px] leading-5 font-semibold hover:bg-emerald-teal-hover active:scale-[0.98] transition-all duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
        >
            + Tambah Bahan Baku
        </a>
    </x-slot:headerActions>

    {{-- Top Sub-Tab Navigation --}}
    <div role="tablist" aria-label="Kelola Produk dan Bahan" class="flex items-center gap-8 border-b border-light-outline">
        <a
            href="{{ route('pakai.products') }}"
            role="tab"
            aria-selected="false"
            class="pb-3.5 border-b-2 border-transparent text-light-on-surface-variant hover:text-light-on-surface text-[15px] leading-5 font-semibold transition-colors duration-150"
        >
            Produk &amp; Resep Menu
        </a>
        <a
            href="{{ route('pakai.ingredients') }}"
            role="tab"
            aria-selected="true"
            class="pb-3.5 border-b-2 border-light-primary text-light-primary text-[15px] leading-5 font-semibold"
        >
            Stok Bahan Baku &amp; Riwayat Harga
        </a>
    </div>

    {{-- Top Soft Red/Amber Alert Banner --}}
    <div role="alert" class="rounded-2xl bg-light-error-container border border-light-outline px-6 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2.5 text-light-on-error-container">
            <span class="material-symbols-outlined text-[20px] text-light-error shrink-0" aria-hidden="true">warning</span>
            <p class="text-[14px] leading-5">
                2 bahan baku berada di bawah stok minimum (Minyak Goreng, Ayam Potong) dan 2 bahan mengalami lonjakan harga &gt;15% (Cabai Rawit, Minyak Goreng).
            </p>
        </div>
        <button
            id="btn-filter-critical"
            type="button"
            onclick="toggleCriticalFilter()"
            class="px-4 py-1.5 rounded-lg bg-light-surface border border-light-outline text-light-on-surface hover:bg-light-surface-variant text-[13px] font-semibold shrink-0 cursor-pointer transition-colors duration-150"
        >
            Filter Stok Kritis
        </button>
    </div>

    {{-- TWO-COLUMN SPLIT CONTENT (65% Left Table / 35% Right Price History Detail Panel) --}}
    <section class="grid grid-cols-1 lg:grid-cols-[65fr_35fr] gap-6 items-start">
        {{-- LEFT TABLE (65%) --}}
        <div class="bg-light-surface border border-light-outline rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-variant border-b border-light-outline text-light-on-surface-variant">
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Nama Bahan</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Stok Saat Ini</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Stok Min.</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Harga Terkini</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Tren Harga</th>
                            <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline">
                        @foreach ($ingredients as $index => $ing)
                            @php $isSelected = $index === 0; @endphp
                            <tr
                                data-ing-index="{{ $index }}"
                                data-critical="{{ $ing['is_critical'] ? '1' : '0' }}"
                                class="ing-row transition-colors duration-150 {{ $isSelected ? 'bg-primary-tint' : 'hover:bg-light-surface-variant' }}"
                            >
                                <td class="py-3.5 px-4">
                                    <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface">{{ $ing['name'] }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col gap-1 w-28">
                                        <span class="text-[12px] leading-4 font-semibold tabular-nums {{ $ing['stock_text_class'] }}">{{ $ing['stock'] }}</span>
                                        <div class="w-full h-1.5 rounded-full bg-light-surface-variant overflow-hidden">
                                            <div class="h-full rounded-full {{ $ing['bar_class'] }}" style="width: {{ $ing['stock_pct'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-[14px] leading-5 text-light-on-surface-variant tabular-nums">{{ $ing['min_stock'] }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface tabular-nums">{{ $ing['price'] }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold tabular-nums {{ $ing['trend_badge'] }}">
                                        {{ $ing['trend'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <button
                                        type="button"
                                        onclick="selectIngredient({{ $index }})"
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

        {{-- RIGHT DETAIL PANEL (35% — Riwayat Harga) --}}
        @php $firstIng = $ingredients[0]; @endphp
        <aside class="bg-light-surface border border-light-outline rounded-2xl p-6 flex flex-col gap-6">
            {{-- Header --}}
            <header class="flex flex-col gap-3 pb-4 border-b border-light-outline">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex flex-col">
                        <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">Riwayat Harga</span>
                        <h2 id="ing-panel-name" class="text-[18px] leading-[26px] font-semibold text-light-on-surface">{{ $firstIng['name'] }}</h2>
                        <span id="ing-panel-unit" class="text-[14px] leading-5 text-light-on-surface-variant">Satuan: {{ $firstIng['unit_label'] }}</span>
                    </div>
                    <span id="ing-panel-status" class="inline-flex px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold tabular-nums shrink-0 {{ $firstIng['status_badge'] }}">
                        {{ $firstIng['status_label'] }}
                    </span>
                </div>
                <a
                    href="{{ url('/cuanjujur#ingredients') }}"
                    class="w-full py-2 px-4 rounded-lg bg-light-surface border border-light-outline text-center text-[13px] font-semibold text-light-on-surface hover:bg-light-surface-variant transition-colors duration-150"
                >
                    Update Stok &amp; Harga
                </a>
            </header>

            {{-- Line Chart: Grafik Perubahan Harga 3 Bulan Terakhir --}}
            <div class="flex flex-col gap-2">
                <h3 class="text-[13px] leading-[18px] font-semibold text-light-on-surface">
                    Grafik Perubahan Harga 3 Bulan Terakhir
                </h3>
                <div class="p-4 rounded-xl bg-light-surface-variant border border-light-outline flex flex-col gap-1.5">
                    <svg viewBox="0 0 320 96" class="w-full h-24" role="img" aria-label="Grafik perubahan harga 3 bulan terakhir">
                        <line x1="0" y1="20" x2="320" y2="20" stroke="#E2E8F0" stroke-dasharray="4 4" />
                        <line x1="0" y1="50" x2="320" y2="50" stroke="#E2E8F0" stroke-dasharray="4 4" />
                        <line x1="0" y1="80" x2="320" y2="80" stroke="#E2E8F0" stroke-dasharray="4 4" />
                        <path id="ing-chart-path" d="{{ $firstIng['chart_path'] }}" fill="none" stroke="#BA1A1A" stroke-width="2.5" stroke-linecap="round" />
                        <circle cx="24" cy="72" r="4" fill="#FFFFFF" stroke="#BA1A1A" stroke-width="2" />
                        <circle cx="160" cy="46" r="4" fill="#FFFFFF" stroke="#BA1A1A" stroke-width="2" />
                        <circle cx="296" cy="16" r="5" fill="#BA1A1A" stroke="#FFFFFF" stroke-width="2" />
                    </svg>
                    <div id="ing-chart-labels" class="flex items-center justify-between text-[12px] leading-4 font-semibold text-light-on-surface-variant tabular-nums">
                        <span>{{ $firstIng['months'][0] }}</span>
                        <span>{{ $firstIng['months'][1] }}</span>
                        <span class="text-light-error">{{ $firstIng['months'][2] }}</span>
                    </div>
                </div>
            </div>

            {{-- Compact History Log Table --}}
            <div class="flex flex-col gap-2">
                <h3 class="text-[13px] leading-[18px] font-semibold text-light-on-surface">Catatan Pembelian Terakhir</h3>
                <div id="ing-history-log" class="divide-y divide-light-outline border border-light-outline rounded-xl px-4">
                    @foreach ($firstIng['history'] as $row)
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-[14px] text-light-on-surface-variant tabular-nums">{{ $row['date'] }}</span>
                            <span class="text-[13px] font-semibold text-light-on-surface tabular-nums">{{ $row['price'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Highlighted Indigo AI Recommendation Card --}}
            <div class="rounded-2xl bg-light-tertiary-container border border-tertiary-border p-4 flex flex-col gap-2.5">
                <div class="flex items-center gap-1.5 text-light-on-tertiary-container">
                    <span class="material-symbols-outlined text-[18px] text-light-tertiary" aria-hidden="true">auto_awesome</span>
                    <h4 id="ing-ai-title" class="text-[15px] leading-5 font-semibold">{{ $firstIng['ai_title'] }}</h4>
                </div>
                <p id="ing-ai-body" class="text-[14px] leading-5 text-light-on-tertiary-container">
                    {{ $firstIng['ai_body'] }}
                </p>
                <a
                    href="{{ url('/cuanjujur#chat') }}"
                    class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-light-tertiary text-light-on-tertiary text-[13px] font-semibold hover:opacity-95 transition-opacity duration-150"
                >
                    <span>Lihat Alternatif Bahan di Chatbot →</span>
                </a>
            </div>
        </aside>
    </section>

    @push('scripts')
        <script>
            var INGREDIENTS_DATA = @json($ingredients);
            var onlyCritical = false;

            function selectIngredient(index) {
                var ing = INGREDIENTS_DATA[index];
                if (!ing) return;

                document.querySelectorAll('.ing-row').forEach(function (row) {
                    var isMatch = Number(row.getAttribute('data-ing-index')) === index;
                    row.classList.toggle('bg-primary-tint', isMatch);
                    row.classList.toggle('hover:bg-light-surface-variant', !isMatch);
                });

                document.getElementById('ing-panel-name').textContent = ing.name;
                document.getElementById('ing-panel-unit').textContent = 'Satuan: ' + ing.unit_label;

                var statusEl = document.getElementById('ing-panel-status');
                statusEl.textContent = ing.status_label;
                statusEl.className = 'inline-flex px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold tabular-nums shrink-0 ' + ing.status_badge;

                document.getElementById('ing-chart-path').setAttribute('d', ing.chart_path);
                document.getElementById('ing-chart-labels').innerHTML =
                    '<span>' + ing.months[0] + '</span>' +
                    '<span>' + ing.months[1] + '</span>' +
                    '<span class="text-light-error">' + ing.months[2] + '</span>';

                document.getElementById('ing-history-log').innerHTML = ing.history.map(function (row) {
                    return '<div class="py-2.5 flex items-center justify-between">' +
                        '<span class="text-[14px] text-light-on-surface-variant tabular-nums">' + row.date + '</span>' +
                        '<span class="text-[13px] font-semibold text-light-on-surface tabular-nums">' + row.price + '</span>' +
                    '</div>';
                }).join('');

                document.getElementById('ing-ai-title').textContent = ing.ai_title;
                document.getElementById('ing-ai-body').textContent = ing.ai_body;
            }

            function toggleCriticalFilter() {
                onlyCritical = !onlyCritical;
                var btn = document.getElementById('btn-filter-critical');
                btn.textContent = onlyCritical ? 'Tampilkan Semua Bahan' : 'Filter Stok Kritis';
                btn.classList.toggle('bg-light-primary', onlyCritical);
                btn.classList.toggle('text-light-on-primary', onlyCritical);
                btn.classList.toggle('bg-light-surface', !onlyCritical);
                btn.classList.toggle('text-light-on-surface', !onlyCritical);

                document.querySelectorAll('.ing-row').forEach(function (row) {
                    var isCrit = row.getAttribute('data-critical') === '1';
                    row.classList.toggle('hidden', onlyCritical && !isCrit);
                });
            }
        </script>
    @endpush
</x-layouts.app>
