<?php

namespace Tests\Unit;

use App\Services\QrCodeService;
use Tests\TestCase;

class QrCodeServiceTest extends TestCase
{
    public function test_generates_svg_output(): void
    {
        $qr = new QrCodeService();

        $svg = $qr->generateSvg('https://absensi.test/scan/demo-token');

        $this->assertStringContainsString('<svg', $svg);
        $this->assertNotEmpty($svg);
    }

    public function test_generates_unique_tokens(): void
    {
        $qr = new QrCodeService();

        $a = $qr->token();
        $b = $qr->token();

        $this->assertNotSame($a, $b);
        $this->assertSame(32, strlen($a));
    }
}
