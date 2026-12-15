<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Str;

class QrCodeService
{
    /**
     * Generate an inline SVG string for the given URL.
     */
    public function generateSvg(string $content): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'svgViewBoxSize' => 300,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 5,
            'margin' => (int) config('attendance.qr_margin', 4),
        ]);

        $qr = (new QRCode($options))->render($content);

        return $qr;
    }

    /**
     * Generate a cryptographically secure random token used as a QR payload.
     */
    public function token(): string
    {
        return Str::random(32);
    }
}
