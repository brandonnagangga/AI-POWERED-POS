<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\AiPrediction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIPredictionService
{
    /**
     * Predict sales for a specific product on a given date
     */
    public function predictProductSales(Product $product, Carbon $date): array
    {
        // Get historical sales data for the product
        $historicalData = $this->getHistoricalSalesData($product, $date);
        
        // Calculate basic predictions using statistical methods
        $prediction = $this->calculateStatisticalPrediction($historicalData, $date);
        
        // Enhance with external factors (weather, events, etc.)
        $enhancedPrediction = $this->enhanceWithExternalFactors($prediction, $date);
        
        // Store prediction in database
        $this->storePrediction($product, $date, $enhancedPrediction);
        
        return $enhancedPrediction;
    }
    
    /**
     * Get sales predictions for all products for today
     */
    public function getTodaysPredictions(): array
    {
        $today = Carbon::today();
        $predictions = [];
        
        $products = Product::where('is_active', true)->get();
        
        foreach ($products as $product) {
            $predictions[] = $this->predictProductSales($product, $today);
        }
        
        return $predictions;
    }
    
    /**
     * Get inventory restock suggestions based on AI predictions
     */
    public function getRestockSuggestions(): array
    {
        $suggestions = [];
        $products = Product::where('is_active', true)->get();
        
        foreach ($products as $product) {
            $suggestion = $this->calculateRestockSuggestion($product);
            if ($suggestion['should_restock']) {
                $suggestions[] = $suggestion;
            }
        }
        
        // Sort by urgency (lowest stock ratio first)
        usort($suggestions, function($a, $b) {
            return $a['stock_ratio'] <=> $b['stock_ratio'];
        });
        
        return $suggestions;
    }
    
    /**
     * Get best-selling predictions for today
     */
    public function getBestSellerPredictions(): array
    {
        $today = Carbon::today();
        $predictions = AiPrediction::with('product')
            ->where('prediction_date', $today)
            ->orderBy('predicted_sales', 'desc')
            ->limit(5)
            ->get();
            
        if ($predictions->isEmpty()) {
            // Generate predictions if none exist
            $this->getTodaysPredictions();
            $predictions = AiPrediction::with('product')
                ->where('prediction_date', $today)
                ->orderBy('predicted_sales', 'desc')
                ->limit(5)
                ->get();
        }
        
        return $predictions->toArray();
    }
    
    /**
     * Get historical sales data for a product
     */
    private function getHistoricalSalesData(Product $product, Carbon $targetDate): array
    {
        $endDate = $targetDate->copy()->subDay();
        $startDate = $endDate->copy()->subDays(90); // Last 90 days
        
        $salesData = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sale_items.product_id', $product->id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(sales.created_at) as sale_date'),
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('DAYOFWEEK(sales.created_at) as day_of_week'),
                DB::raw('HOUR(sales.created_at) as hour_of_day')
            )
            ->groupBy('sale_date', 'day_of_week', 'hour_of_day')
            ->orderBy('sale_date')
            ->get()
            ->toArray();
            
        return $salesData;
    }
    
    /**
     * Calculate statistical prediction based on historical data
     */
    private function calculateStatisticalPrediction(array $historicalData, Carbon $targetDate): array
    {
        if (empty($historicalData)) {
            return [
                'predicted_sales' => 0,
                'confidence_score' => 0.1,
                'factors' => ['reason' => 'No historical data available']
            ];
        }
        
        // Group by day of week
        $dayOfWeekData = [];
        foreach ($historicalData as $data) {
            $dayOfWeek = $data['day_of_week'];
            if (!isset($dayOfWeekData[$dayOfWeek])) {
                $dayOfWeekData[$dayOfWeek] = [];
            }
            $dayOfWeekData[$dayOfWeek][] = $data['total_quantity'];
        }
        
        // Calculate average for target day of week
        $targetDayOfWeek = $targetDate->dayOfWeek + 1; // MySQL DAYOFWEEK is 1-7, Carbon is 0-6
        
        if (isset($dayOfWeekData[$targetDayOfWeek])) {
            $avgSales = array_sum($dayOfWeekData[$targetDayOfWeek]) / count($dayOfWeekData[$targetDayOfWeek]);
            $confidence = min(0.9, count($dayOfWeekData[$targetDayOfWeek]) / 10); // Higher confidence with more data points
        } else {
            // Fallback to overall average
            $allSales = array_column($historicalData, 'total_quantity');
            $avgSales = array_sum($allSales) / count($allSales);
            $confidence = 0.3;
        }
        
        // Apply trend analysis (simple linear trend)
        $trend = $this->calculateTrend($historicalData);
        $predictedSales = max(0, round($avgSales + $trend));
        
        return [
            'predicted_sales' => $predictedSales,
            'confidence_score' => $confidence,
            'factors' => [
                'historical_average' => round($avgSales, 2),
                'trend' => round($trend, 2),
                'day_of_week' => $targetDate->format('l'),
                'data_points' => count($historicalData)
            ]
        ];
    }
    
    /**
     * Calculate trend from historical data
     */
    private function calculateTrend(array $historicalData): float
    {
        if (count($historicalData) < 2) {
            return 0;
        }
        
        $n = count($historicalData);
        $sumX = 0;
        $sumY = 0;
        $sumXY = 0;
        $sumX2 = 0;
        
        foreach ($historicalData as $i => $data) {
            $x = $i + 1;
            $y = $data['total_quantity'];
            
            $sumX += $x;
            $sumY += $y;
            $sumXY += $x * $y;
            $sumX2 += $x * $x;
        }
        
        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        
        return $slope;
    }
    
    /**
     * Enhance prediction with external factors
     */
    private function enhanceWithExternalFactors(array $prediction, Carbon $date): array
    {
        $factors = $prediction['factors'];
        $adjustedSales = $prediction['predicted_sales'];
        $adjustedConfidence = $prediction['confidence_score'];
        
        // Weekend boost for certain products
        if ($date->isWeekend()) {
            $adjustedSales *= 1.15; // 15% boost on weekends
            $factors['weekend_boost'] = true;
        }
        
        // Holiday effects (simplified)
        if ($this->isHoliday($date)) {
            $adjustedSales *= 0.7; // 30% reduction on holidays
            $factors['holiday_effect'] = true;
        }
        
        // Weather effects (mock data - in real implementation, integrate with weather API)
        $weatherEffect = $this->getWeatherEffect($date);
        $adjustedSales *= $weatherEffect['multiplier'];
        $factors['weather'] = $weatherEffect['condition'];
        
        // Seasonal adjustments
        $seasonalMultiplier = $this->getSeasonalMultiplier($date);
        $adjustedSales *= $seasonalMultiplier;
        $factors['seasonal_multiplier'] = $seasonalMultiplier;
        
        return [
            'predicted_sales' => max(0, round($adjustedSales)),
            'confidence_score' => min(1.0, $adjustedConfidence),
            'factors' => $factors
        ];
    }
    
    /**
     * Check if date is a holiday (simplified)
     */
    private function isHoliday(Carbon $date): bool
    {
        $holidays = [
            '01-01', // New Year's Day
            '07-04', // Independence Day
            '12-25', // Christmas
        ];
        
        return in_array($date->format('m-d'), $holidays);
    }
    
    /**
     * Get weather effect (mock implementation)
     */
    private function getWeatherEffect(Carbon $date): array
    {
        // In a real implementation, integrate with weather API
        $conditions = ['sunny', 'rainy', 'cloudy', 'snowy'];
        $condition = $conditions[array_rand($conditions)];
        
        $multipliers = [
            'sunny' => 1.1,
            'rainy' => 0.9,
            'cloudy' => 1.0,
            'snowy' => 0.8
        ];
        
        return [
            'condition' => $condition,
            'multiplier' => $multipliers[$condition]
        ];
    }
    
    /**
     * Get seasonal multiplier
     */
    private function getSeasonalMultiplier(Carbon $date): float
    {
        $month = $date->month;
        
        // Coffee shop seasonal patterns
        $multipliers = [
            1 => 0.9,  // January - post-holiday slowdown
            2 => 0.95, // February
            3 => 1.0,  // March
            4 => 1.05, // April - spring pickup
            5 => 1.1,  // May
            6 => 1.15, // June - summer peak
            7 => 1.2,  // July - summer peak
            8 => 1.15, // August
            9 => 1.1,  // September - back to school
            10 => 1.05, // October
            11 => 1.1,  // November - holiday season
            12 => 1.15  // December - holiday season
        ];
        
        return $multipliers[$month] ?? 1.0;
    }
    
    /**
     * Store prediction in database
     */
    private function storePrediction(Product $product, Carbon $date, array $prediction): void
    {
        AiPrediction::updateOrCreate(
            [
                'product_id' => $product->id,
                'prediction_date' => $date->toDateString()
            ],
            [
                'predicted_sales' => $prediction['predicted_sales'],
                'confidence_score' => $prediction['confidence_score'],
                'factors' => $prediction['factors']
            ]
        );
    }
    
    /**
     * Calculate restock suggestion for a product
     */
    private function calculateRestockSuggestion(Product $product): array
    {
        $today = Carbon::today();
        $nextWeekPredictions = [];
        
        // Get predictions for next 7 days
        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            $prediction = AiPrediction::where('product_id', $product->id)
                ->where('prediction_date', $date->toDateString())
                ->first();
                
            if (!$prediction) {
                $predictionData = $this->predictProductSales($product, $date);
                $nextWeekPredictions[] = $predictionData['predicted_sales'];
            } else {
                $nextWeekPredictions[] = $prediction->predicted_sales;
            }
        }
        
        $totalPredictedSales = array_sum($nextWeekPredictions);
        $currentStock = $product->stock_quantity;
        $stockRatio = $currentStock / max(1, $totalPredictedSales);
        
        $shouldRestock = $stockRatio < 1.5; // Restock if less than 1.5 weeks of inventory
        $urgency = $stockRatio < 0.5 ? 'high' : ($stockRatio < 1.0 ? 'medium' : 'low');
        
        $suggestedQuantity = max(0, ceil($totalPredictedSales * 2) - $currentStock); // 2 weeks supply
        
        return [
            'product' => $product,
            'current_stock' => $currentStock,
            'predicted_weekly_sales' => $totalPredictedSales,
            'stock_ratio' => $stockRatio,
            'should_restock' => $shouldRestock,
            'urgency' => $urgency,
            'suggested_quantity' => $suggestedQuantity,
            'days_until_stockout' => $currentStock > 0 ? ceil($currentStock / (array_sum($nextWeekPredictions) / 7)) : 0
        ];
    }
    
    /**
     * Update actual sales data and calculate prediction accuracy
     */
    public function updateActualSales(Carbon $date): void
    {
        $predictions = AiPrediction::where('prediction_date', $date->toDateString())->get();
        
        foreach ($predictions as $prediction) {
            $actualSales = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->where('sale_items.product_id', $prediction->product_id)
                ->where('sales.status', 'completed')
                ->whereDate('sales.created_at', $date)
                ->sum('sale_items.quantity');
                
            $prediction->update(['actual_sales' => $actualSales]);
            $prediction->calculateAccuracy();
        }
    }
}
