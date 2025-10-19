<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => config('app.name', 'AI POS System'),
            'tax_rate' => Cache::get('tax_rate', 8.5),
            'currency' => Cache::get('currency', 'USD'),
            'receipt_footer' => Cache::get('receipt_footer', 'Thank you for your business!'),
            'ai_predictions_enabled' => Cache::get('ai_predictions_enabled', true),
            'auto_restock_alerts' => Cache::get('auto_restock_alerts', true),
            'low_stock_threshold' => Cache::get('low_stock_threshold', 5),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'currency' => 'required|string|max:3',
            'receipt_footer' => 'nullable|string|max:500',
            'ai_predictions_enabled' => 'boolean',
            'auto_restock_alerts' => 'boolean',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);

        // Store settings in cache
        Cache::put('tax_rate', $request->tax_rate);
        Cache::put('currency', $request->currency);
        Cache::put('receipt_footer', $request->receipt_footer);
        Cache::put('ai_predictions_enabled', $request->boolean('ai_predictions_enabled'));
        Cache::put('auto_restock_alerts', $request->boolean('auto_restock_alerts'));
        Cache::put('low_stock_threshold', $request->low_stock_threshold);

        return redirect()->route('settings.index')
            ->with('success', 'Settings updated successfully.');
    }
}
