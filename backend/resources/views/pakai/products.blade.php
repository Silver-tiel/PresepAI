<x-layouts.app
    title="Produk, Resep & Bahan Baku"
    active-nav="products"
    :pending-ai-count="$pendingAiCount"
    :restaurant-name="$restaurantName"
    :owner-name="$ownerName"
>
    <x-slot:headerActions>
        <a
            href="{{ url('/cuanjujur#menus') }}"
            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-lg bg-light-primary text-light-on-primary text-[15px] leading-5 font-semibold hover:bg-emerald-teal-hover active:scale-[0.98] transition-all duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
        >
            + Tambah Produk
        </a>
    </x-slot:headerActions>

    {{-- Top Sub-Tab Navigation --}}
    <div role="tablist" aria-label="Kelola Produk dan Bahan" class="flex items-center gap-8 border-b border-light-outline">
        <a
            href="{{ route('pakai.products') }}"
            role="tab"
            aria-selected="true"
            class="pb-3.5 border-b-2 border-light-primary text-light-primary text-[15px] leading-5 font-semibold"
        >
            Produk &amp; Resep Menu
        </a>
        <a
            href="{{ route('pakai.ingredients') }}"
            role="tab"
            aria-selected="false"
            class="pb-3.5 border-b-2 border-transparent text-light-on-surface-variant hover:text-light-on-surface text-[15px] leading-5 font-semibold transition-colors duration-150"
        >
            Stok Bahan Baku &amp; Riwayat Harga
        </a>
    </div>

    {{-- Toolbar --}}
    <div class="bg-light-surface border border-light-outline rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 flex-1">
            {{-- Search --}}
            <div class="relative flex items-center min-w-[220px] max-w-xs flex-1">
                <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                <input
                    id="product-search"
                    type="search"
                    oninput="filterProducts()"
                    placeholder="Cari menu..."
                    aria-label="Cari menu"
                    class="w-full pl-10 pr-4 py-2 rounded-lg bg-light-surface-variant border border-light-outline text-[14px] leading-5 text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                >
            </div>

            {{-- Category Pills --}}
            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter kategori produk">
                @foreach (['Semua', 'Ayam Geprek', 'Minuman', 'Lauk & Tambahan'] as $cat)
                    @php $isAll = $cat === 'Semua'; @endphp
                    <button
                        type="button"
                        data-cat="{{ $cat }}"
                        onclick="selectCategory(this, '{{ $cat }}')"
                        class="cat-pill px-3.5 py-1.5 rounded-full text-[13px] leading-[18px] font-semibold cursor-pointer transition-colors duration-150 {{ $isAll ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-variant border border-light-outline text-light-on-surface-variant hover:text-light-on-surface' }}"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <button
            type="button"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-light-surface border border-light-outline text-light-on-surface hover:bg-light-surface-variant text-[13px] leading-[18px] font-semibold cursor-pointer transition-colors duration-150"
        >
            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">category</span>
            <span>Kelola Kategori</span>
        </button>
    </div>

    {{-- Products Table --}}
    <div class="bg-light-surface border border-light-outline rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-variant border-b border-light-outline text-light-on-surface-variant">
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Produk</th>
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Kategori</th>
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Harga Jual</th>
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Estimasi HPP (Resep)</th>
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Margin</th>
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold">Status</th>
                        <th class="py-3.5 px-4 text-[12px] leading-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline">
                    @foreach ($products as $index => $product)
                        @php $isSelected = $index === 0; @endphp
                        <tr
                            data-prod-index="{{ $index }}"
                            data-name="{{ strtolower($product['name']) }}"
                            data-category="{{ $product['category'] }}"
                            class="prod-row transition-colors duration-150 {{ $isSelected ? 'bg-primary-tint' : 'hover:bg-light-surface-variant' }}"
                        >
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-lg bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0 overflow-hidden">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $product['icon'] }}</span>
                                    </span>
                                    <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface">{{ $product['name'] }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-[14px] leading-5 text-light-on-surface-variant">{{ $product['category'] }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <span class="text-[13px] leading-[18px] font-semibold text-light-on-surface tabular-nums">{{ $product['price'] }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <span class="text-[14px] leading-5 text-light-on-surface-variant tabular-nums">{{ $product['hpp'] }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[12px] leading-4 font-semibold tabular-nums {{ $product['margin_badge'] }}">
                                    {{ $product['margin'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <button
                                    type="button"
                                    onclick="toggleProductActive(this)"
                                    role="switch"
                                    aria-checked="true"
                                    aria-label="Status {{ $product['name'] }} aktif"
                                    class="inline-flex items-center w-10 h-5 rounded-full bg-light-primary p-0.5 justify-end cursor-pointer transition-colors duration-150"
                                >
                                    <span class="w-4 h-4 rounded-full bg-light-surface"></span>
                                </button>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <button
                                    type="button"
                                    onclick="openRecipeDrawer({{ $index }})"
                                    class="text-[13px] leading-[18px] font-semibold text-light-primary hover:text-emerald-teal-hover cursor-pointer"
                                >
                                    Atur Resep
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIGHT SLIDE-OVER RECIPE DRAWER (430px wide) --}}
    <x-slot:drawers>
        @php $firstProduct = $products[0]; @endphp
        <aside
            id="recipe-drawer"
            aria-label="Kelola Resep {{ $firstProduct['name'] }}"
            class="fixed top-0 right-0 w-full max-w-[430px] h-screen bg-light-surface border-l border-light-outline shadow-2xl p-6 flex flex-col justify-between gap-4 z-40 overflow-y-auto"
        >
            <div class="flex flex-col gap-4">
                {{-- Drawer Top Title + Close --}}
                <div class="flex items-center justify-between gap-2">
                    <span id="recipe-drawer-kicker" class="text-[13px] leading-[18px] font-semibold text-light-on-surface-variant">
                        Kelola Resep — {{ $firstProduct['name'] }}
                    </span>
                    <button
                        type="button"
                        onclick="closeRecipeDrawer()"
                        aria-label="Tutup laci resep"
                        class="p-1.5 rounded-lg text-light-on-surface-variant hover:bg-light-surface-variant hover:text-light-on-surface cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                {{-- Product Header --}}
                <header class="flex items-center gap-4 pb-4 border-b border-light-outline">
                    <span class="w-14 h-14 rounded-xl bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                        <span id="recipe-drawer-icon" class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $firstProduct['icon'] }}</span>
                    </span>
                    <div class="flex flex-col gap-0.5">
                        <h2 id="recipe-drawer-name" class="text-[18px] leading-[26px] font-semibold text-light-on-surface">{{ $firstProduct['name'] }}</h2>
                        <span id="recipe-drawer-price" class="text-[13px] leading-[18px] font-semibold text-light-primary tabular-nums">Harga Jual: {{ $firstProduct['price'] }}</span>
                    </div>
                </header>

                {{-- Cost Summary Strip --}}
                <div class="grid grid-cols-2 gap-3 p-4 rounded-xl bg-light-surface-variant border border-light-outline">
                    <div class="flex flex-col">
                        <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">Total HPP/Porsi</span>
                        <span id="recipe-drawer-hpp" class="text-[15px] leading-5 font-semibold text-light-on-surface tabular-nums">{{ $firstProduct['hpp'] }}</span>
                    </div>
                    <div class="flex flex-col border-l border-light-outline pl-4">
                        <span class="text-[12px] leading-4 font-semibold text-light-on-surface-variant">Estimasi Laba</span>
                        <span id="recipe-drawer-profit" class="text-[15px] leading-5 font-semibold text-light-primary tabular-nums">{{ $firstProduct['profit_label'] }}</span>
                    </div>
                </div>

                {{-- Recipe Ingredients List --}}
                <div class="flex flex-col gap-2.5">
                    <h3 class="text-[15px] leading-5 font-semibold text-light-on-surface">Komposisi Resep</h3>
                    <div id="recipe-drawer-items" class="divide-y divide-light-outline border border-light-outline rounded-xl bg-light-surface-variant">
                        @foreach ($firstProduct['recipe_items'] as $item)
                            <div class="p-3 flex items-center justify-between gap-2">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[13px] font-semibold text-light-on-surface">{{ $item['name'] }}</span>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="text-[13px] text-light-on-surface-variant tabular-nums">{{ $item['qty'] }}</span>
                                        @if (!empty($item['alert']))
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums {{ $item['alert_bg'] }}">
                                                {{ $item['alert'] }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <span class="text-[13px] font-semibold text-light-on-surface tabular-nums shrink-0">{{ $item['cost'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Dashed Add Ingredient Button --}}
                    <a
                        href="{{ url('/cuanjujur#menus') }}"
                        class="w-full py-2.5 px-4 rounded-xl border border-dashed border-light-outline-variant text-center text-[13px] font-semibold text-light-primary hover:bg-primary-tint transition-colors duration-150"
                    >
                        + Tambah Bahan Baku ke Resep
                    </a>
                </div>
            </div>

            {{-- Bottom AI Tip + Footer CTA --}}
            <div class="flex flex-col gap-3">
                <a
                    href="{{ url('/cuanjujur#chat') }}"
                    class="p-3.5 rounded-xl bg-light-tertiary-container border border-tertiary-border flex items-start gap-2.5 hover:opacity-95 transition-opacity duration-150"
                >
                    <span class="material-symbols-outlined text-[18px] text-light-tertiary shrink-0" aria-hidden="true">auto_awesome</span>
                    <span class="text-[13px] leading-5 text-light-on-tertiary-container">
                        Harga Cabai Rawit &amp; Minyak Goreng naik bulan ini. Cek rekomendasi bahan alternatif di AI Chatbot →
                    </span>
                </a>

                <button
                    type="button"
                    onclick="closeRecipeDrawer()"
                    class="w-full inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-lg bg-light-primary text-light-on-primary text-[15px] leading-5 font-semibold hover:bg-emerald-teal-hover active:scale-[0.98] transition-all duration-150 cursor-pointer"
                >
                    Simpan Perubahan Resep
                </button>
            </div>
        </aside>
    </x-slot:drawers>

    @push('scripts')
        <script>
            var PRODUCTS_DATA = @json($products);
            var activeCategory = 'Semua';

            function closeRecipeDrawer() {
                var drawer = document.getElementById('recipe-drawer');
                if (drawer) drawer.classList.add('hidden');
            }

            function openRecipeDrawer(index) {
                var prod = PRODUCTS_DATA[index];
                if (!prod) return;

                document.querySelectorAll('.prod-row').forEach(function (row) {
                    var isMatch = Number(row.getAttribute('data-prod-index')) === index;
                    row.classList.toggle('bg-primary-tint', isMatch);
                    row.classList.toggle('hover:bg-light-surface-variant', !isMatch);
                });

                document.getElementById('recipe-drawer-kicker').textContent = 'Kelola Resep — ' + prod.name;
                document.getElementById('recipe-drawer-icon').textContent = prod.icon;
                document.getElementById('recipe-drawer-name').textContent = prod.name;
                document.getElementById('recipe-drawer-price').textContent = 'Harga Jual: ' + prod.price;
                document.getElementById('recipe-drawer-hpp').textContent = prod.hpp;
                document.getElementById('recipe-drawer-profit').textContent = prod.profit_label;

                document.getElementById('recipe-drawer-items').innerHTML = prod.recipe_items.map(function (item) {
                    var badge = item.alert
                        ? '<span class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums ' + item.alert_bg + '">' + item.alert + '</span>'
                        : '';
                    return '<div class="p-3 flex items-center justify-between gap-2">' +
                        '<div class="flex flex-col gap-1">' +
                            '<span class="text-[13px] font-semibold text-light-on-surface">' + item.name + '</span>' +
                            '<div class="flex flex-wrap items-center gap-1.5">' +
                                '<span class="text-[13px] text-light-on-surface-variant tabular-nums">' + item.qty + '</span>' +
                                badge +
                            '</div>' +
                        '</div>' +
                        '<span class="text-[13px] font-semibold text-light-on-surface tabular-nums shrink-0">' + item.cost + '</span>' +
                    '</div>';
                }).join('');

                var drawer = document.getElementById('recipe-drawer');
                if (drawer) drawer.classList.remove('hidden');
            }

            function selectCategory(btn, cat) {
                activeCategory = cat;
                document.querySelectorAll('.cat-pill').forEach(function (pill) {
                    var selected = pill.getAttribute('data-cat') === cat;
                    pill.className = 'cat-pill px-3.5 py-1.5 rounded-full text-[13px] leading-[18px] font-semibold cursor-pointer transition-colors duration-150 ' +
                        (selected ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-variant border border-light-outline text-light-on-surface-variant hover:text-light-on-surface');
                });
                filterProducts();
            }

            function filterProducts() {
                var q = (document.getElementById('product-search').value || '').toLowerCase().trim();
                document.querySelectorAll('.prod-row').forEach(function (row) {
                    var matchQ = !q || row.getAttribute('data-name').indexOf(q) !== -1;
                    var matchCat = activeCategory === 'Semua' || row.getAttribute('data-category') === activeCategory;
                    row.classList.toggle('hidden', !(matchQ && matchCat));
                });
            }

            function toggleProductActive(btn) {
                var checked = btn.getAttribute('aria-checked') === 'true';
                btn.setAttribute('aria-checked', checked ? 'false' : 'true');
                btn.classList.toggle('bg-light-primary', !checked);
                btn.classList.toggle('justify-end', !checked);
                btn.classList.toggle('bg-light-outline-variant', checked);
                btn.classList.toggle('justify-start', checked);
            }
        </script>
    @endpush
</x-layouts.app>
