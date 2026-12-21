<?php

namespace Tests\Feature;

use Tests\TestCase;

class PakAiPagesTest extends TestCase
{
    public function test_dashboard_page_renders_with_kpis_and_navigation(): void
    {
        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Dashboard Ringkasan')
            ->assertSee('Selamat Datang, Beni')
            ->assertSee('Ayam Geprek Mas Beni')
            ->assertSee('Total Penjualan')
            ->assertSee('Rp 18.450.000')
            ->assertSee('Rekomendasi AI Menunggu Persetujuan')
            ->assertSee('4 / 5 Slot Pending')
            ->assertSee('Performa Menu Bulan Ini');
    }

    public function test_transactions_page_renders_table_and_detail_drawer(): void
    {
        $this->get('/transactions')
            ->assertStatus(200)
            ->assertSee('Riwayat Transaksi &amp; Arus Kas', false)
            ->assertSee('INV-20261216-0042')
            ->assertSee('Detail Transaksi')
            ->assertSee('Rincian Produk Dibeli')
            ->assertSee('Buku Arus Kas (Masuk &amp; Keluar)', false);
    }

    public function test_products_page_renders_catalog_and_recipe_drawer(): void
    {
        $this->get('/products')
            ->assertStatus(200)
            ->assertSee('Produk, Resep &amp; Bahan Baku', false)
            ->assertSee('Ayam Geprek Original')
            ->assertSee('Estimasi HPP (Resep)')
            ->assertSee('Kelola Resep — Ayam Geprek Original')
            ->assertSee('Simpan Perubahan Resep');
    }

    public function test_ingredients_page_renders_stock_table_and_price_history_panel(): void
    {
        $this->get('/ingredients')
            ->assertStatus(200)
            ->assertSee('Stok Bahan Baku &amp; Riwayat Harga', false)
            ->assertSee('Cabai Rawit Merah')
            ->assertSee('Grafik Perubahan Harga 3 Bulan Terakhir')
            ->assertSee('Catatan Pembelian Terakhir')
            ->assertSee('Dampak ke 5 Menu Geprek Anda');
    }
}
