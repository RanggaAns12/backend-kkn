<?php

namespace Tests\Unit;

use App\Services\ThemeService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Tests\TestCase; // Gunakan Tests\TestCase bawaan Laravel agar Facade berjalan

class ThemeServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // 1. Mocking Config: Pastikan test selalu berjalan dengan parameter ini
        //    Terlepas dari apa isi .env di server lokal / production
        Config::set('theme.start_time', '08:00:00');
        Config::set('theme.end_time', '17:00:00');
        Config::set('theme.timezone', 'Asia/Jakarta');
    }

    public function test_theme_is_fabrikasi_during_working_hours()
    {
        // 2. Time Mocking: Bekukan waktu seolah-olah sekarang jam 10 pagi
        Carbon::setTestNow(Carbon::createFromTime(10, 0, 0, 'Asia/Jakarta'));

        $service = new ThemeService();
        $theme = $service->getCurrentTheme();

        // 3. Assertion: Harusnya mengembalikan 'fabrikasi'
        $this->assertEquals('fabrikasi', $theme);
    }

    public function test_theme_is_renovasi_after_working_hours()
    {
        // 2. Time Mocking: Bekukan waktu seolah-olah sekarang jam 8 malam (20:00)
        Carbon::setTestNow(Carbon::createFromTime(20, 0, 0, 'Asia/Jakarta'));

        $service = new ThemeService();
        $theme = $service->getCurrentTheme();

        // 3. Assertion: Harusnya mengembalikan 'renovasi'
        $this->assertEquals('renovasi', $theme);
    }

    protected function tearDown(): void
    {
        // 4. Reset Mocking Waktu agar test lain tidak terpengaruh (Clean State)
        Carbon::setTestNow();
        
        parent::tearDown();
    }
}
