<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CuanJujur\HybridAnalyzer;
use Database\Seeders\CuanJujurSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HybridAnalyzerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CuanJujurSeeder::class);
        $this->actingAs(User::factory()->create());
        config(['cuanjujur.key' => 'test-key', 'cuanjujur.model' => 'gemini-3.5-flash-lite']);
    }

    public function test_hybrid_analyzer_menggabungkan_data_toko_dan_riset_internet(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'role' => 'model',
                        'parts' => [['text' => 'Di pasaran Indonesia, Chicken Nanban umumnya paling tinggi (Rp28.000-Rp38.000), diikuti Ayam Geprek Mozzarella (Rp23.000-Rp30.000), lalu Ayam Goreng Sambal Matah (Rp18.000-Rp25.000).']],
                    ],
                    'groundingMetadata' => [
                        'groundingChunks' => [
                            ['web' => ['title' => 'Riset Harga Menu Ayam UMKM', 'uri' => 'https://example.com/harga-ayam']],
                        ],
                    ],
                ]],
            ]),
        ]);

        $analyzer = app(HybridAnalyzer::class);
        $result = $analyzer->analyze(
            'perbandingan harga jual menu ayam kekinian',
            ['Ayam Goreng Sambal Matah', 'Ayam Geprek Mozzarella', 'Chicken Nanban'],
            'Mana yang harga jualnya lebih tinggi?'
        );

        $this->assertTrue($result['store_data']['has_store_menus']);
        $this->assertTrue($result['internet_data']['available']);
        $this->assertTrue($result['internet_data']['grounded']);
        $this->assertStringContainsString('Chicken Nanban', $result['internet_data']['summary']);
        $this->assertSame('https://example.com/harga-ayam', $result['internet_data']['sources'][0]['uri']);

        Http::assertSent(function (Request $req) {
            return isset($req['tools'][0]['google_search']);
        });
    }

    public function test_chat_perbandingan_memanggil_tool_analyze_market_and_store(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'role' => 'model',
                            'parts' => [[
                                'functionCall' => [
                                    'name' => 'analyze_market_and_store',
                                    'args' => [
                                        'topic' => 'perbandingan harga jual menu ayam kekinian',
                                        'items' => ['Ayam Goreng Sambal Matah', 'Ayam Geprek Mozzarella', 'Chicken Nanban'],
                                        'question' => 'Mana yang harga jualnya lebih tinggi?',
                                    ],
                                ],
                            ]],
                        ],
                    ]],
                ])
                ->push([
                    'candidates' => [[
                        'content' => [
                            'role' => 'model',
                            'parts' => [['text' => 'Riset internet: Chicken Nanban rata-rata Rp30.000-Rp38.000 (tertinggi), Ayam Geprek Mozzarella Rp24.000-Rp30.000, Ayam Sambal Matah Rp20.000-Rp25.000.']],
                        ],
                    ]],
                ])
                ->push([
                    'candidates' => [[
                        'content' => [
                            'role' => 'model',
                            'parts' => [['text' => 'Berdasarkan riset pasar internet, Chicken Nanban memiliki harga jual tertinggi (Rp30.000–Rp38.000), diikuti Ayam Geprek Mozzarella dan Ayam Goreng Sambal Matah.']],
                        ],
                    ]],
                ]),
        ]);

        $this->from('/cuanjujur')
            ->post('/cuanjujur/chat', ['message' => 'cb bandingkan ketiga tersebut mana yang harga jualnya lebih tinggi'])
            ->assertRedirect('/cuanjujur');

        $this->assertDatabaseHas('cj_agent_logs', ['tool' => 'analyze_market_and_store']);
        $this->get('/cuanjujur')
            ->assertSee('Chicken Nanban memiliki harga jual tertinggi');
    }
}
