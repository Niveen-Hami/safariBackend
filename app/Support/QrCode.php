<?php

namespace App\Support;

use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode as Encoder;
use chillerlan\QRCode\QROptions;

class QrCode
{
    public static function svg(string $text): string
    {
        return (new Encoder(new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'drawLightModules' => false,
            'connectPaths' => true,
            'addQuietzone' => false,
        ])))->render($text);
    }
}
