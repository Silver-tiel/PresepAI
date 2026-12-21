<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PakAiPageController extends Controller
{
    private function sharedContext(): array
    {
        return [
            'restaurantName' => 'Ayam Geprek Mas Beni',
            'ownerName' => 'Beni',
            'pendingAiCount' => 4,
            'periodLabel' => 'Desember 2026',
        ];
    }

    public function dashboard(): View
    {
        return view('pakai.dashboard', array_merge($this->sharedContext(), [
            'kpis' => [
                [
                    'label' => 'Total Penjualan',
                    'value' => 'Rp 18.450.000',
                    'icon' => 'payments',
                    'icon_bg' => 'bg-light-primary-container text-light-on-primary-container',
                    'badge' => '↑ 12,4% vs bulan lalu',
                    'badge_bg' => 'bg-light-primary-container text-light-on-primary-container',
                ],
                [
                    'label' => 'Total Kas Keluar',
                    'value' => 'Rp 9.820.000',
                    'icon' => 'shopping_cart',
                    'icon_bg' => 'bg-light-error-container text-light-on-error-container',
                    'badge' => '↑ 4,1% vs bulan lalu',
                    'badge_bg' => 'bg-light-error-container text-light-on-error-container',
                ],
                [
                    'label' => 'Estimasi Profit Bersih',
                    'value' => 'Rp 8.630.000',
                    'icon' => 'trending_up',
                    'icon_bg' => 'bg-light-primary-container text-light-on-primary-container',
                    'badge' => 'Margin 46,8%',
                    'badge_bg' => 'bg-light-primary-container text-light-on-primary-container',
                ],
                [
                    'label' => 'Total Transaksi',
                    'value' => '412 Invoice',
                    'icon' => 'receipt_long',
                    'icon_bg' => 'bg-light-secondary-container text-light-on-secondary-container',
                    'subtext' => 'Rata-rata Rp 44.780 / nota',
                ],
            ],
            'aiPreviews' => [
                [
                    'title' => 'Bundling: Ayam Geprek Original + Es Jeruk',
                    'impact' => '+18% estimasi profit',
                ],
                [
                    'title' => 'Alternatif Bahan: Cabai Rawit & Minyak',
                    'impact' => 'Hemat Rp 1.500/porsi',
                ],
            ],
            'bestSellers' => [
                ['name' => 'Es Teh Manis', 'qty' => 210, 'pct' => 100],
                ['name' => 'Ayam Geprek Original', 'qty' => 195, 'pct' => 93],
                ['name' => 'Ayam Geprek Sambal Matah', 'qty' => 138, 'pct' => 66],
                ['name' => 'Ayam Geprek Keju Mozza', 'qty' => 96, 'pct' => 46],
            ],
            'worstSellers' => [
                ['name' => 'Jus Alpukat', 'qty' => 14, 'pct' => 18],
                ['name' => 'Tahu Crispy Balado', 'qty' => 19, 'pct' => 25],
                ['name' => 'Tempe Mendoan', 'qty' => 23, 'pct' => 32],
                ['name' => 'Es Milo Cokelat', 'qty' => 28, 'pct' => 38],
            ],
            'ingredientAlerts' => [
                [
                    'name' => 'Minyak Goreng',
                    'badge' => 'Stok Kritis: 2 L / Min 5 L',
                    'badge_bg' => 'bg-light-error-container text-light-on-error-container',
                ],
                [
                    'name' => 'Cabai Rawit Merah',
                    'badge' => 'Harga Naik +22%',
                    'badge_bg' => 'bg-light-error-container text-light-on-error-container',
                ],
                [
                    'name' => 'Ayam Potong',
                    'badge' => 'Stok Menipis: 4 kg',
                    'badge_bg' => 'bg-amber-tint text-light-on-secondary-container',
                ],
            ],
            'recentSales' => [
                ['short_invoice' => 'INV-0042', 'meta' => '14:22 • 3 item', 'total' => 'Rp 53.000'],
                ['short_invoice' => 'INV-0041', 'meta' => '13:55 • 2 item', 'total' => 'Rp 25.000'],
                ['short_invoice' => 'INV-0040', 'meta' => '13:18 • 4 item', 'total' => 'Rp 78.000'],
                ['short_invoice' => 'INV-0039', 'meta' => '12:40 • 1 item', 'total' => 'Rp 18.000'],
            ],
        ]));
    }

    public function transactions(): View
    {
        return view('pakai.transactions', array_merge($this->sharedContext(), [
            'transactions' => [
                [
                    'invoice' => 'INV-20261216-0042',
                    'datetime' => '16 Des 2026, 14:22',
                    'summary' => 'Ayam Geprek Original (2), Es Teh Manis (2), +1 lainnya',
                    'subtotal' => 'Rp 58.000',
                    'discount' => '-Rp 5.000',
                    'has_discount' => true,
                    'grand_total' => 'Rp 53.000',
                    'paid' => 'Rp 100.000',
                    'change' => 'Rp 47.000',
                    'status' => 'Selesai',
                    'cash_sync' => 'Otomatis (Kas Masuk)',
                    'items' => [
                        ['name' => 'Ayam Geprek Original', 'qty_price' => '2 × Rp 18.000', 'total' => 'Rp 36.000'],
                        ['name' => 'Es Teh Manis', 'qty_price' => '2 × Rp 5.000', 'total' => 'Rp 10.000'],
                        ['name' => 'Tahu Tempe Geprek', 'qty_price' => '1 × Rp 12.000', 'total' => 'Rp 12.000'],
                    ],
                ],
                [
                    'invoice' => 'INV-20261216-0041',
                    'datetime' => '16 Des 2026, 13:55',
                    'summary' => 'Ayam Geprek Sambal Matah (1), Es Jeruk Segar (1)',
                    'subtotal' => 'Rp 28.000',
                    'discount' => 'Rp 0',
                    'has_discount' => false,
                    'grand_total' => 'Rp 28.000',
                    'paid' => 'Rp 50.000',
                    'change' => 'Rp 22.000',
                    'status' => 'Selesai',
                    'cash_sync' => 'Otomatis (Kas Masuk)',
                    'items' => [
                        ['name' => 'Ayam Geprek Sambal Matah', 'qty_price' => '1 × Rp 21.000', 'total' => 'Rp 21.000'],
                        ['name' => 'Es Jeruk Segar', 'qty_price' => '1 × Rp 7.000', 'total' => 'Rp 7.000'],
                    ],
                ],
                [
                    'invoice' => 'INV-20261216-0040',
                    'datetime' => '16 Des 2026, 13:18',
                    'summary' => 'Paket Hemat Sore (2)',
                    'subtotal' => 'Rp 50.000',
                    'discount' => '-Rp 6.000',
                    'has_discount' => true,
                    'grand_total' => 'Rp 44.000',
                    'paid' => 'Rp 50.000',
                    'change' => 'Rp 6.000',
                    'status' => 'Selesai',
                    'cash_sync' => 'Otomatis (Kas Masuk)',
                    'items' => [
                        ['name' => 'Paket Hemat Sore', 'qty_price' => '2 × Rp 25.000', 'total' => 'Rp 50.000'],
                    ],
                ],
                [
                    'invoice' => 'INV-20261216-0039',
                    'datetime' => '16 Des 2026, 12:47',
                    'summary' => 'Ayam Geprek Keju Mozza (2), Es Teh Manis (2)',
                    'subtotal' => 'Rp 58.000',
                    'discount' => 'Rp 0',
                    'has_discount' => false,
                    'grand_total' => 'Rp 58.000',
                    'paid' => 'Rp 58.000',
                    'change' => 'Rp 0',
                    'status' => 'Dibatalkan',
                    'cash_sync' => 'Dibatalkan (Void)',
                    'items' => [
                        ['name' => 'Ayam Geprek Keju Mozza', 'qty_price' => '2 × Rp 24.000', 'total' => 'Rp 48.000'],
                        ['name' => 'Es Teh Manis', 'qty_price' => '2 × Rp 5.000', 'total' => 'Rp 10.000'],
                    ],
                ],
            ],
            'cashLedger' => [
                [
                    'date' => '16 Des 2026, 14:22',
                    'category' => 'Penjualan',
                    'note' => 'Invoice INV-20261216-0042',
                    'source' => 'Kasir Otomatis',
                    'type' => 'in',
                    'amount' => 'Rp 53.000',
                ],
                [
                    'date' => '16 Des 2026, 13:55',
                    'category' => 'Penjualan',
                    'note' => 'Invoice INV-20261216-0041',
                    'source' => 'Kasir Otomatis',
                    'type' => 'in',
                    'amount' => 'Rp 28.000',
                ],
                [
                    'date' => '15 Des 2026, 07:30',
                    'category' => 'Belanja Bahan',
                    'note' => 'Restok Cabai Rawit 3 kg & Ayam Potong 10 kg',
                    'source' => 'Input Manual',
                    'type' => 'out',
                    'amount' => 'Rp 536.000',
                ],
                [
                    'date' => '14 Des 2026, 18:10',
                    'category' => 'Operasional',
                    'note' => 'Pembelian gas LPG 12 kg & kemasan dus',
                    'source' => 'Input Manual',
                    'type' => 'out',
                    'amount' => 'Rp 245.000',
                ],
            ],
        ]));
    }

    public function products(): View
    {
        return view('pakai.products', array_merge($this->sharedContext(), [
            'products' => [
                [
                    'name' => 'Ayam Geprek Original',
                    'category' => 'Ayam Geprek',
                    'icon' => 'lunch_dining',
                    'price' => 'Rp 18.000',
                    'hpp' => 'Rp 10.200',
                    'margin' => '43%',
                    'margin_badge' => 'bg-light-primary-container text-light-on-primary-container',
                    'profit_label' => 'Rp 7.800 (43%)',
                    'recipe_items' => [
                        ['name' => 'Ayam Potong Segar', 'qty' => '180 gram', 'cost' => 'Rp 6.300'],
                        [
                            'name' => 'Cabai Rawit Merah',
                            'qty' => '25 gram',
                            'cost' => 'Rp 1.550',
                            'alert' => 'Harga Naik +22% ↑',
                            'alert_bg' => 'bg-light-error-container text-light-on-error-container',
                        ],
                        [
                            'name' => 'Minyak Goreng',
                            'qty' => '40 ml',
                            'cost' => 'Rp 1.160',
                            'alert' => 'Harga Naik +18% ↑',
                            'alert_bg' => 'bg-amber-tint text-light-on-secondary-container',
                        ],
                        ['name' => 'Tepung Bumbu Crispy & Bawang', 'qty' => '45 gram', 'cost' => 'Rp 1.190'],
                    ],
                ],
                [
                    'name' => 'Ayam Geprek Sambal Matah',
                    'category' => 'Ayam Geprek',
                    'icon' => 'local_fire_department',
                    'price' => 'Rp 21.000',
                    'hpp' => 'Rp 11.400',
                    'margin' => '46%',
                    'margin_badge' => 'bg-light-primary-container text-light-on-primary-container',
                    'profit_label' => 'Rp 9.600 (46%)',
                    'recipe_items' => [
                        ['name' => 'Ayam Potong Segar', 'qty' => '180 gram', 'cost' => 'Rp 6.300'],
                        [
                            'name' => 'Cabai Rawit Merah',
                            'qty' => '20 gram',
                            'cost' => 'Rp 1.240',
                            'alert' => 'Harga Naik +22% ↑',
                            'alert_bg' => 'bg-light-error-container text-light-on-error-container',
                        ],
                        ['name' => 'Bawang Merah, Serai & Daun Jeruk', 'qty' => '35 gram', 'cost' => 'Rp 2.700'],
                        ['name' => 'Minyak Goreng', 'qty' => '40 ml', 'cost' => 'Rp 1.160'],
                    ],
                ],
                [
                    'name' => 'Ayam Geprek Keju Mozza',
                    'category' => 'Ayam Geprek',
                    'icon' => 'restaurant',
                    'price' => 'Rp 24.000',
                    'hpp' => 'Rp 14.800',
                    'margin' => '38%',
                    'margin_badge' => 'bg-amber-tint text-light-on-secondary-container',
                    'profit_label' => 'Rp 9.200 (38%)',
                    'recipe_items' => [
                        ['name' => 'Ayam Potong Segar', 'qty' => '180 gram', 'cost' => 'Rp 6.300'],
                        [
                            'name' => 'Keju Mozzarella',
                            'qty' => '45 gram',
                            'cost' => 'Rp 4.275',
                            'alert' => 'Harga Naik +6% ↑',
                            'alert_bg' => 'bg-amber-tint text-light-on-secondary-container',
                        ],
                        ['name' => 'Cabai Rawit Merah', 'qty' => '25 gram', 'cost' => 'Rp 1.550'],
                        ['name' => 'Tepung Crispy & Minyak', 'qty' => '85 gram/ml', 'cost' => 'Rp 2.675'],
                    ],
                ],
                [
                    'name' => 'Es Teh Manis',
                    'category' => 'Minuman',
                    'icon' => 'local_cafe',
                    'price' => 'Rp 5.000',
                    'hpp' => 'Rp 1.200',
                    'margin' => '76%',
                    'margin_badge' => 'bg-light-primary-container text-light-on-primary-container',
                    'profit_label' => 'Rp 3.800 (76%)',
                    'recipe_items' => [
                        ['name' => 'Teh Tubruk Melati', 'qty' => '5 gram', 'cost' => 'Rp 350'],
                        ['name' => 'Gula Pasir', 'qty' => '25 gram', 'cost' => 'Rp 450'],
                        ['name' => 'Es Batu Kristal & Gelas', 'qty' => '1 porsi', 'cost' => 'Rp 400'],
                    ],
                ],
                [
                    'name' => 'Sup Ayam Hangat',
                    'category' => 'Lauk & Tambahan',
                    'icon' => 'soup_kitchen',
                    'price' => 'Rp 16.000',
                    'hpp' => 'Rp 11.200',
                    'margin' => '30%',
                    'margin_badge' => 'bg-light-error-container text-light-on-error-container',
                    'profit_label' => 'Rp 4.800 (30%)',
                    'recipe_items' => [
                        ['name' => 'Ayam Potong Segar', 'qty' => '150 gram', 'cost' => 'Rp 5.250'],
                        ['name' => 'Wortel, Kentang & Seledri', 'qty' => '120 gram', 'cost' => 'Rp 3.450'],
                        ['name' => 'Bumbu Kaldu & Bawang Goreng', 'qty' => '25 gram', 'cost' => 'Rp 2.500'],
                    ],
                ],
            ],
        ]));
    }

    public function ingredients(): View
    {
        return view('pakai.ingredients', array_merge($this->sharedContext(), [
            'ingredients' => [
                [
                    'name' => 'Cabai Rawit Merah',
                    'unit_label' => 'Kilogram',
                    'stock' => '1,5 kg',
                    'min_stock' => '2 kg',
                    'stock_pct' => 60,
                    'stock_text_class' => 'text-light-on-surface',
                    'bar_class' => 'bg-warm-amber',
                    'price' => 'Rp 62.000 / kg',
                    'trend' => '↑ +22%',
                    'trend_badge' => 'bg-light-error-container text-light-on-error-container',
                    'status_label' => 'Stok Menipis (1,5 / 2 kg)',
                    'status_badge' => 'bg-amber-tint text-light-on-secondary-container',
                    'is_critical' => true,
                    'chart_path' => 'M24 72 C80 68, 120 50, 160 46 C200 42, 240 26, 296 16',
                    'months' => ['Okt: Rp 48.000', 'Nov: Rp 54.000', 'Des: Rp 62.000'],
                    'history' => [
                        ['date' => '15 Des 2026', 'price' => 'Rp 62.000 / kg'],
                        ['date' => '18 Nov 2026', 'price' => 'Rp 54.000 / kg'],
                        ['date' => '12 Okt 2026', 'price' => 'Rp 48.000 / kg'],
                    ],
                    'ai_title' => 'Dampak ke 5 Menu Geprek Anda',
                    'ai_body' => 'Kenaikan harga Cabai Rawit menekan margin seluruh menu sambal geprek. Lihat saran alternatif bahan baku dari AI.',
                ],
                [
                    'name' => 'Minyak Goreng',
                    'unit_label' => 'Liter',
                    'stock' => '2 L',
                    'min_stock' => '5 L',
                    'stock_pct' => 35,
                    'stock_text_class' => 'text-light-error',
                    'bar_class' => 'bg-light-error',
                    'price' => 'Rp 29.000 / L',
                    'trend' => '↑ +18%',
                    'trend_badge' => 'bg-light-error-container text-light-on-error-container',
                    'status_label' => 'Stok Kritis (2 / 5 L)',
                    'status_badge' => 'bg-light-error-container text-light-on-error-container',
                    'is_critical' => true,
                    'chart_path' => 'M24 74 C90 66, 130 56, 160 50 C205 40, 250 28, 296 18',
                    'months' => ['Okt: Rp 24.500', 'Nov: Rp 26.500', 'Des: Rp 29.000'],
                    'history' => [
                        ['date' => '14 Des 2026', 'price' => 'Rp 29.000 / L'],
                        ['date' => '20 Nov 2026', 'price' => 'Rp 26.500 / L'],
                        ['date' => '10 Okt 2026', 'price' => 'Rp 24.500 / L'],
                    ],
                    'ai_title' => 'Stok Kritis & Harga Naik +18%',
                    'ai_body' => 'Minyak Goreng terpakai di seluruh menu gorengan. Pertimbangkan pembelian jerigen 18 L untuk hemat hingga Rp 2.500/L.',
                ],
                [
                    'name' => 'Ayam Potong Segar',
                    'unit_label' => 'Kilogram',
                    'stock' => '4 kg',
                    'min_stock' => '5 kg',
                    'stock_pct' => 62,
                    'stock_text_class' => 'text-light-on-surface',
                    'bar_class' => 'bg-warm-amber',
                    'price' => 'Rp 35.000 / kg',
                    'trend' => '0%',
                    'trend_badge' => 'bg-light-surface-variant border border-light-outline text-light-on-surface-variant',
                    'status_label' => 'Stok Menipis (4 / 5 kg)',
                    'status_badge' => 'bg-amber-tint text-light-on-secondary-container',
                    'is_critical' => true,
                    'chart_path' => 'M24 50 C90 50, 130 48, 160 50 C205 52, 250 50, 296 50',
                    'months' => ['Okt: Rp 35.000', 'Nov: Rp 35.000', 'Des: Rp 35.000'],
                    'history' => [
                        ['date' => '15 Des 2026', 'price' => 'Rp 35.000 / kg'],
                        ['date' => '22 Nov 2026', 'price' => 'Rp 35.000 / kg'],
                        ['date' => '14 Okt 2026', 'price' => 'Rp 35.000 / kg'],
                    ],
                    'ai_title' => 'Harga Stabil, Segera Restok',
                    'ai_body' => 'Harga pemasok ayam potong stabil 3 bulan terakhir. Jadwalkan restok besok pagi agar operasional jam makan siang aman.',
                ],
                [
                    'name' => 'Tepung Bumbu Crispy',
                    'unit_label' => 'Kilogram',
                    'stock' => '8 kg',
                    'min_stock' => '3 kg',
                    'stock_pct' => 100,
                    'stock_text_class' => 'text-light-on-surface',
                    'bar_class' => 'bg-light-primary',
                    'price' => 'Rp 16.000 / kg',
                    'trend' => '0%',
                    'trend_badge' => 'bg-light-surface-variant border border-light-outline text-light-on-surface-variant',
                    'status_label' => 'Stok Aman (8 / 3 kg)',
                    'status_badge' => 'bg-light-primary-container text-light-on-primary-container',
                    'is_critical' => false,
                    'chart_path' => 'M24 52 C90 52, 130 52, 160 52 C205 52, 250 52, 296 52',
                    'months' => ['Okt: Rp 16.000', 'Nov: Rp 16.000', 'Des: Rp 16.000'],
                    'history' => [
                        ['date' => '11 Des 2026', 'price' => 'Rp 16.000 / kg'],
                        ['date' => '12 Nov 2026', 'price' => 'Rp 16.000 / kg'],
                        ['date' => '08 Okt 2026', 'price' => 'Rp 16.000 / kg'],
                    ],
                    'ai_title' => 'Stok & Harga Dalam Kondisi Aman',
                    'ai_body' => 'Persediaan tepung bumbu cukup untuk ±7 hari operasional tanpa tekanan margin tambahan.',
                ],
                [
                    'name' => 'Keju Mozzarella',
                    'unit_label' => 'Kilogram',
                    'stock' => '1,8 kg',
                    'min_stock' => '1 kg',
                    'stock_pct' => 84,
                    'stock_text_class' => 'text-light-on-surface',
                    'bar_class' => 'bg-light-primary',
                    'price' => 'Rp 95.000 / kg',
                    'trend' => '↑ +6%',
                    'trend_badge' => 'bg-amber-tint text-light-on-secondary-container',
                    'status_label' => 'Stok Aman (1,8 / 1 kg)',
                    'status_badge' => 'bg-light-primary-container text-light-on-primary-container',
                    'is_critical' => false,
                    'chart_path' => 'M24 62 C90 58, 130 52, 160 48 C205 44, 250 38, 296 34',
                    'months' => ['Okt: Rp 89.500', 'Nov: Rp 92.000', 'Des: Rp 95.000'],
                    'history' => [
                        ['date' => '13 Des 2026', 'price' => 'Rp 95.000 / kg'],
                        ['date' => '16 Nov 2026', 'price' => 'Rp 92.000 / kg'],
                        ['date' => '11 Okt 2026', 'price' => 'Rp 89.500 / kg'],
                    ],
                    'ai_title' => 'Pantau Margin Menu Keju Mozza',
                    'ai_body' => 'Kenaikan 6% menurunkan margin Ayam Geprek Keju Mozza ke 38%. Cek opsi bundling minuman agar profit tetap di atas 45%.',
                ],
            ],
        ]));
    }
}
