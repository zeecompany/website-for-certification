<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeService
{
    /**
     * Render a QR code as an SVG string (no GD/image extensions needed).
     */
    public function svg(string $content, int $size = 220, int $margin = 2): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, $margin, Fill::uniformColor(
                new \BaconQrCode\Color\Color(255, 255, 255),
                new \BaconQrCode\Color\Color(15, 23, 42),
            )),
            new SvgImageBackEnd(),
        );

        return (new Writer($renderer))->writeString($content);
    }

    /**
     * Verification URL for a certificate, used as the QR payload.
     */
    public function verificationUrl(string $uuid): string
    {
        return rtrim(config('app.url'), '/').'/verify/'.$uuid;
    }
}