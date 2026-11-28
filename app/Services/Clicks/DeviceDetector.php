<?php

namespace App\Services\Clicks;

use App\Enums\Device;
use Illuminate\Http\Request;

class DeviceDetector
{
    public static function detect(Request $r): Device
    {
        if ($r->header('Sec-CH-UA-Mobile') === '?1') {
            return Device::Mobile;
        }
        $ua = (string) $r->userAgent();
        if (preg_match('/ipad|tablet|kindle|silk|playbook|android(?!.*mobile)/i', $ua)) {
            return Device::Tablet;
        }
        if (preg_match('/mobi|iphone|ipod|android|blackberry|opera mini|iemobile/i', $ua)) {
            return Device::Mobile;
        }

        return Device::Desktop;
    }
}
