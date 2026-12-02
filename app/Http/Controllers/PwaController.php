<?php

namespace App\Http\Controllers;

use App\Support\PwaUrl;
use Illuminate\Http\Response;

class PwaController extends Controller
{
    public function manifest()
    {
        $icon192 = PwaUrl::staticUrl('pwa/icon-192.png');
        $icon512 = PwaUrl::staticUrl('pwa/icon-512.png');
        $icon192Mask = PwaUrl::staticUrl('pwa/icon-192-maskable.png');
        $icon512Mask = PwaUrl::staticUrl('pwa/icon-512-maskable.png');
        $startUrl = url('/login');
        $scope = url('/');

        return response()->json([
            'id' => $scope,
            'name' => config('app.company_name') . ' — ' . config('app.name'),
            'short_name' => 'مراسلات أساس',
            'description' => 'منظومة المراسلات الإلكترونية: وثائق، محادثات، تذكيرات وإشعارات',
            'start_url' => $startUrl,
            'scope' => $scope,
            'display' => 'standalone',
            'orientation' => 'any',
            'background_color' => '#12161b',
            'theme_color' => '#12161b',
            'lang' => 'ar',
            'dir' => 'rtl',
            'prefer_related_applications' => false,
            'related_applications' => [[
                'platform' => 'webapp',
                'url' => route('pwa.manifest'),
            ]],
            'icons' => [
                ['src' => $icon192, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => $icon192Mask, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'maskable'],
                ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => $icon512Mask, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], 200, [
            'Content-Type' => 'application/manifest+json; charset=utf-8',
            'Cache-Control' => 'no-cache',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function serviceWorker(): Response
    {
        $staticBase = PwaUrl::staticBase();
        $scope = PwaUrl::scopePath();
        $source = file_get_contents(resource_path('pwa/sw.js'));
        $prelude = 'self.PWA_STATIC_BASE = ' . json_encode($staticBase) . ";\n"
            . 'self.PWA_SCOPE = ' . json_encode($scope) . ";\n";

        return response($prelude . $source, 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Service-Worker-Allowed' => $scope,
            'Cache-Control' => 'no-cache',
        ]);
    }
}
