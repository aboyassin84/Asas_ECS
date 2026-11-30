<?php

namespace App\Http\Controllers;

class AppearanceController extends Controller
{
    public function index()
    {
        $themes = [
            'gold' => ['name' => 'ذهبي أساس', 'accent' => '#d4a856', 'navy' => '#12161b'],
            'ocean' => ['name' => 'أزرق بحري', 'accent' => '#3aa0c8', 'navy' => '#0b3d5c'],
            'forest' => ['name' => 'أخضر غامق', 'accent' => '#5aa36c', 'navy' => '#143322'],
            'wine' => ['name' => 'عنابي', 'accent' => '#c45b6a', 'navy' => '#3a1520'],
            'graphite' => ['name' => 'رمادي فحمي', 'accent' => '#8b95a3', 'navy' => '#1c2026'],
        ];

        $sounds = [
            'classic' => 'رنين كلاسيكي',
            'bell' => 'جرس ثلاثي',
            'urgent' => 'تنبيه عاجل',
            'digital' => 'نغمة رقمية',
            'calm' => 'نغمة هادئة',
        ];

        return view('settings.appearance', compact('themes', 'sounds'));
    }
}
