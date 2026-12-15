<?php

namespace Tests\Unit;

use App\Services\WhatsAppService;
use PHPUnit\Framework\TestCase;

class WhatsAppServiceTest extends TestCase
{
    private WhatsAppService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new WhatsAppService();
    }

    public function test_normalizes_leading_zero_phone(): void
    {
        $this->assertSame('628123456789', $this->service->phoneForWa('08123456789'));
    }

    public function test_normalizes_stripped_phone(): void
    {
        $this->assertSame('628123456789', $this->service->phoneForWa('8123456789'));
    }

    public function test_keeps_existing_country_code(): void
    {
        $this->assertSame('628123456789', $this->service->phoneForWa('628123456789'));
    }

    public function test_strips_formatting(): void
    {
        $this->assertSame('628123456789', $this->service->phoneForWa('+62 812-345-6789'));
    }

    public function test_builds_wa_link_with_encoded_message(): void
    {
        $link = $this->service->buildLink('08123456789', 'Halo, ini pesan');

        $this->assertStringStartsWith('https://wa.me/628123456789?text=', $link);
        $this->assertStringContainsString('Halo%2C%20ini%20pesan', $link);
    }
}
