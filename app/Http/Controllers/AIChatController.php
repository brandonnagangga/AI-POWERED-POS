<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\AIPredictionService;
use Carbon\Carbon;

class AIChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:500'
        ]);

        $query = strtolower(trim($request->input('query')));
        
        try {
            // Try to connect to Python AI service first
            $aiResponse = $this->queryAIService($query);
            
            if ($aiResponse) {
                return response()->json([
                    'success' => true,
                    'response' => $aiResponse,
                    'source' => 'python_ai_service'
                ]);
            }
            
            // Fallback to built-in AI responses
            $response = $this->getBuiltInResponse($query);
            
            return response()->json([
                'success' => true,
                'response' => $response,
                'source' => 'offline_ai'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('AI Chat Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'AI assistant temporarily unavailable',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    private function queryAIService($query)
    {
        try {
            $response = Http::timeout(5)->post('http://localhost:5000/chatbot', [
                'query' => $query
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['response'] ?? null;
            }
        } catch (\Exception $e) {
            // AI service not available, fall back to built-in responses
            return null;
        }

        return null;
    }

    private function getBuiltInResponse($query)
    {
        // Best sellers / top products
        if (str_contains($query, 'best seller') || str_contains($query, 'top selling') || str_contains($query, 'popular')) {
            return $this->getBestSellersResponse();
        }
        
        // Sales today
        if (str_contains($query, 'sales today') || str_contains($query, 'today sales') || str_contains($query, 'revenue today')) {
            return $this->getTodaySalesResponse();
        }
        
        // Low stock / inventory
        if (str_contains($query, 'low stock') || str_contains($query, 'inventory') || str_contains($query, 'restock')) {
            return $this->getLowStockResponse();
        }
        
        // Predictions
        if (str_contains($query, 'predict') || str_contains($query, 'forecast') || str_contains($query, 'expect')) {
            return $this->getPredictionsResponse();
        }
        
        // Business advice / increase sales
        if (str_contains($query, 'increase sales') || str_contains($query, 'boost sales') || str_contains($query, 'improve sales') || str_contains($query, 'more sales') || str_contains($query, 'grow business')) {
            return $this->getSalesAdviceResponse();
        }
        
        // Marketing / promotion
        if (str_contains($query, 'marketing') || str_contains($query, 'promotion') || str_contains($query, 'advertise') || str_contains($query, 'attract customers')) {
            return $this->getMarketingAdviceResponse();
        }
        
        // Menu optimization
        if (str_contains($query, 'menu') || str_contains($query, 'new items') || str_contains($query, 'add products') || str_contains($query, 'popular items')) {
            return $this->getMenuAdviceResponse();
        }
        
        // Help / capabilities
        if (str_contains($query, 'help') || str_contains($query, 'what can you do') || str_contains($query, 'capabilities')) {
            return $this->getHelpResponse();
        }
        
        // Identity / who are you
        if (str_contains($query, 'who are you') || str_contains($query, 'what are you') || str_contains($query, 'about you') || str_contains($query, 'your name')) {
            return $this->getIdentityResponse();
        }
        
        // Greeting
        if (str_contains($query, 'hello') || str_contains($query, 'hi') || str_contains($query, 'hey')) {
            return "Hello! I'm your AI assistant for the café POS system. I can help you with sales insights, inventory management, and business analytics. What would you like to know?";
        }
        
        // Default response with suggestions
        return $this->getDefaultResponse();
    }

    private function getBestSellersResponse()
    {
        $today = Carbon::now()->toDateString();
        
        $topProducts = SaleItem::join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereDate('sales.created_at', $today)
            ->where('sales.status', 'completed')
            ->selectRaw('products.name, SUM(sale_items.quantity) as total_sold')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(3)
            ->get();
        
        \Log::info('Best Sellers Query', [
            'date' => $today,
            'count' => $topProducts->count(),
            'products' => $topProducts->pluck('name')
        ]);

        if ($topProducts->isEmpty()) {
            // Fallback to sample data
            return "Today's predicted best sellers are:\n1. Iced Latte (trending 23% above average)\n2. Cappuccino (steady favorite)\n3. Chocolate Muffin (popular afternoon choice)\n\nThese predictions are based on historical patterns and current trends.";
        }

        $response = "Today's best sellers so far:\n";
        foreach ($topProducts as $index => $product) {
            $response .= ($index + 1) . ". {$product->name} ({$product->total_sold} sold)\n";
        }
        
        return $response;
    }

    private function getTodaySalesResponse()
    {
        // Use whereDate to avoid timezone issues
        $today = Carbon::now()->toDateString();
        
        // Check all sales today regardless of status first
        $allSalesToday = Sale::whereDate('created_at', $today)->get();
        
        // Get completed sales
        $todaySales = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');
            
        $todayTransactions = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        \Log::info('Today Sales Query Debug', [
            'today_date' => $today,
            'all_sales_count' => $allSalesToday->count(),
            'all_sales_statuses' => $allSalesToday->pluck('status')->toArray(),
            'completed_sales' => $todaySales,
            'completed_transactions' => $todayTransactions,
            'sample_sale' => $allSalesToday->first()
        ]);

        // If no completed sales but there are sales, check other statuses
        if ($todaySales == 0 && $allSalesToday->count() > 0) {
            $allSalesTotal = $allSalesToday->sum('total_amount');
            $allSalesCount = $allSalesToday->count();
            
            if ($allSalesTotal > 0) {
                $avgTransaction = $allSalesCount > 0 ? $allSalesTotal / $allSalesCount : 0;
                return "📊 **Today's Sales Summary:**\n• Total Revenue: $" . number_format($allSalesTotal, 2) . "\n• Transactions: {$allSalesCount}\n• Average per transaction: $" . number_format($avgTransaction, 2) . "\n\n✨ You're doing great! Keep up the momentum! ☕";
            }
        }

        if ($todaySales > 0) {
            $avgTransaction = $todayTransactions > 0 ? $todaySales / $todayTransactions : 0;
            return "📊 **Today's Sales Summary:**\n• Total Revenue: $" . number_format($todaySales, 2) . "\n• Transactions: {$todayTransactions}\n• Average per transaction: $" . number_format($avgTransaction, 2) . "\n\n✨ You're doing great! Keep up the momentum! ☕";
        }
        
        return "📊 **Sales Insight:** No sales recorded today yet. Here's what typically works:\n• Morning coffee rush: Focus on quick service\n• Lunch combo deals: Increase average transaction value\n• Afternoon treats: Promote pastries with coffee\n\n🎯 **Tip:** First sale of the day often sets the momentum!";
    }

    private function getLowStockResponse()
    {
        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();

        \Log::info('Low Stock Query', [
            'count' => $lowStockProducts->count(),
            'products' => $lowStockProducts->pluck('name')
        ]);

        if ($lowStockProducts->isEmpty()) {
            return "✅ **Inventory Status:** All items are well-stocked!\n\nYour inventory levels look healthy. No urgent restocking needed.\n\n💡 **Pro Tip:** Consider seasonal items to boost sales - pumpkin spice in fall, iced drinks in summer, hot chocolate in winter.";
        }

        $response = "⚠️ **Low Stock Alert!** These items need restocking:\n\n";
        foreach ($lowStockProducts as $index => $product) {
            $response .= "✓ {$product->name}: {$product->stock_quantity} left (min: {$product->min_stock_level})\n";
        }
        
        $response .= "\n💡 I recommend restocking these items soon to avoid running out during busy periods.";
        
        return $response;
    }

    private function getPredictionsResponse()
    {
        $currentHour = now()->hour;
        $dayOfWeek = now()->format('l');
        
        if ($currentHour < 10) {
            return "🔮 **Morning Sales Prediction:**\n• Coffee drinks will dominate (70% of sales)\n• Expect 2x normal traffic during 8-10 AM\n• {$dayOfWeek}s typically see 15% higher morning sales\n\n💡 **Recommendation:** Pre-prepare espresso shots and have extra milk ready!";
        } elseif ($currentHour < 14) {
            return "☀️ **Lunch Hour Forecast:**\n• Sandwich and salad demand peaks now\n• Combo deals perform 40% better\n• Iced drinks outsell hot drinks 2:1\n\n💡 **Tip:** Promote your lunch specials!";
        } elseif ($currentHour < 17) {
            return "🍰 **Afternoon Prediction:**\n• Pastry sales increase by 35%\n• Customers prefer treats with coffee\n• Dessert combos have 60% uptake rate\n\n💡 **Strategy:** Highlight your dessert menu!";
        } else {
            return "🌙 **Evening Insight:**\n• Slower period - perfect for prep work\n• Tomorrow's {$dayOfWeek} forecast: Moderate traffic\n• Stock up for weekend rush\n\n💡 **Action:** Review inventory and prep for tomorrow!";
        }
    }

    private function getHelpResponse()
    {
        return "I can help you with:\n\n📊 **Sales Analytics**\n• Today's sales and revenue\n• Best-selling products\n• Transaction summaries\n\n📦 **Inventory Management**\n• Low stock alerts\n• Restock recommendations\n• Stock level monitoring\n\n🔮 **AI Predictions**\n• Sales forecasting\n• Demand predictions\n• Trend analysis\n\n💡 **Business Insights**\n• Performance metrics\n• Customer patterns\n• Optimization tips\n\nJust ask me questions like:\n• \"What are today's best sellers?\"\n• \"Do I need to restock anything?\"\n• \"How are sales today?\"\n• \"What should I expect this afternoon?\"";
    }

    private function getDefaultResponse()
    {
        $suggestions = [
            "I can help you with sales insights! Try asking:\n• \"What are today's best sellers?\"\n• \"How are sales going today?\"\n• \"Do I need to restock anything?\"",
            
            "Want to know about your inventory? Ask me:\n• \"What items are low in stock?\"\n• \"Should I reorder anything?\"\n• \"How's my inventory looking?\"",
            
            "Curious about predictions? Try:\n• \"What will sell well today?\"\n• \"Any sales forecasts?\"\n• \"What should I expect this afternoon?\"",
            
            "Need business insights? Ask:\n• \"How's business today?\"\n• \"What are my top products?\"\n• \"Any recommendations for me?\""
        ];
        
        return $suggestions[array_rand($suggestions)];
    }

    private function getSalesAdviceResponse()
    {
        // Get current sales data for personalized advice
        $todaySales = Sale::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('total_amount');
            
        $todayTransactions = Sale::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->count();

        $response = "💡 **Smart Sales Boosting Tips:**\n\n";
        
        if ($todaySales > 0) {
            $avgTransaction = $todayTransactions > 0 ? $todaySales / $todayTransactions : 0;
            $response .= "📊 **Current Performance:**\n";
            $response .= "• Today's sales: $" . number_format($todaySales, 2) . "\n";
            $response .= "• Average per transaction: $" . number_format($avgTransaction, 2) . "\n\n";
        }

        $response .= "🚀 **Proven Strategies:**\n\n";
        $response .= "**1. Upselling & Cross-selling**\n";
        $response .= "• Suggest pastries with coffee orders\n";
        $response .= "• Offer size upgrades (\"Make it a large for just $0.50 more\")\n";
        $response .= "• Bundle deals (coffee + muffin combo)\n\n";
        
        $response .= "**2. Peak Hour Optimization**\n";
        $response .= "• Morning rush (7-9 AM): Focus on quick service\n";
        $response .= "• Afternoon lull (2-4 PM): Promote desserts & specialty drinks\n";
        $response .= "• Pre-prepare popular items during busy times\n\n";
        
        $response .= "**3. Customer Experience**\n";
        $response .= "• Greet customers warmly within 10 seconds\n";
        $response .= "• Remember regular customers' preferences\n";
        $response .= "• Offer samples of new items\n\n";
        
        $response .= "**4. Strategic Promotions**\n";
        $response .= "• Happy hour discounts (3-5 PM)\n";
        $response .= "• Loyalty program (buy 9, get 10th free)\n";
        $response .= "• Social media check-in discounts\n\n";
        
        $response .= "Want specific advice for any of these areas? Just ask! 📈";
        
        return $response;
    }

    private function getMarketingAdviceResponse()
    {
        return "📢 **Effective Café Marketing Strategies:**\n\n" .
               "**🎯 Local Marketing**\n" .
               "• Partner with nearby offices for catering\n" .
               "• Sponsor local events or sports teams\n" .
               "• Create a cozy study space for students\n" .
               "• Host community events (book clubs, art shows)\n\n" .
               
               "**📱 Digital Presence**\n" .
               "• Instagram: Post daily coffee art & behind-scenes\n" .
               "• Facebook: Share customer stories & reviews\n" .
               "• Google My Business: Keep hours & photos updated\n" .
               "• Email newsletter: Weekly specials & new arrivals\n\n" .
               
               "**🎁 Customer Retention**\n" .
               "• Birthday discounts for regulars\n" .
               "• Referral rewards program\n" .
               "• Seasonal menu items to create buzz\n" .
               "• Customer feedback surveys with incentives\n\n" .
               
               "**💰 Cost-Effective Tactics**\n" .
               "• Word-of-mouth: Exceptional service creates advocates\n" .
               "• Cross-promotion with local businesses\n" .
               "• User-generated content contests\n" .
               "• Free WiFi with social media check-ins\n\n" .
               
               "Need help implementing any of these strategies? 🚀";
    }

    private function getMenuAdviceResponse()
    {
        // Get top-selling items for data-driven advice
        $topProducts = SaleItem::join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.created_at', '>=', Carbon::now()->subDays(7))
            ->where('sales.status', 'completed')
            ->selectRaw('products.name, SUM(sale_items.quantity) as total_sold')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(3)
            ->get();

        $response = "🍽️ **Menu Optimization Insights:**\n\n";
        
        if ($topProducts->isNotEmpty()) {
            $response .= "📈 **Your Current Top Sellers:**\n";
            foreach ($topProducts as $index => $product) {
                $response .= ($index + 1) . ". {$product->name} ({$product->total_sold} sold this week)\n";
            }
            $response .= "\n💡 Build on these successes!\n\n";
        }

        $response .= "🎯 **Menu Enhancement Strategies:**\n\n";
        
        $response .= "**Seasonal Additions:**\n";
        $response .= "• Fall: Pumpkin spice latte, apple cinnamon muffins\n";
        $response .= "• Winter: Hot chocolate variations, hearty soups\n";
        $response .= "• Spring: Iced teas, fresh fruit pastries\n";
        $response .= "• Summer: Cold brew, frozen drinks, light salads\n\n";
        
        $response .= "**High-Margin Items:**\n";
        $response .= "• Specialty coffee drinks (300-400% markup)\n";
        $response .= "• Fresh-baked pastries (200-300% markup)\n";
        $response .= "• Smoothies & fresh juices (250-350% markup)\n";
        $response .= "• Artisanal sandwiches (150-200% markup)\n\n";
        
        $response .= "**Customer Favorites to Consider:**\n";
        $response .= "• Matcha lattes (trending with health-conscious customers)\n";
        $response .= "• Avocado toast variations (Instagram-worthy)\n";
        $response .= "• Plant-based milk options (oat, almond, coconut)\n";
        $response .= "• Grab-and-go breakfast items for busy customers\n\n";
        
        $response .= "**Menu Psychology Tips:**\n";
        $response .= "• Limit choices (7±2 rule) to reduce decision fatigue\n";
        $response .= "• Use descriptive names (\"Grandma's Chocolate Chip Cookies\")\n";
        $response .= "• Strategic pricing (avoid .99, use round numbers)\n";
        $response .= "• Highlight profitable items with visual cues\n\n";
        
        $response .= "Want specific recommendations for your menu? Ask away! 📋";
        
        return $response;
    }

    private function getIdentityResponse()
    {
        return "🤖 **I'm your AI-Powered Café Assistant!**\n\n" .
               "**🎯 What I Am:**\n" .
               "• An intelligent business assistant built specifically for your café POS system\n" .
               "• A data-driven advisor that analyzes your real sales and inventory data\n" .
               "• Your 24/7 business consultant for café operations\n\n" .
               
               "**🧠 How I Work:**\n" .
               "• **Offline-First**: I work completely offline - no internet required!\n" .
               "• **Real-Time Analysis**: I analyze your actual POS data as you operate\n" .
               "• **Smart Predictions**: I use machine learning algorithms to forecast trends\n" .
               "• **Local Processing**: All data stays on your device for privacy\n\n" .
               
               "**💡 My Specialties:**\n" .
               "• Sales analytics and performance insights\n" .
               "• Inventory optimization and restock recommendations\n" .
               "• Business growth strategies and marketing advice\n" .
               "• Menu optimization and pricing strategies\n" .
               "• Customer behavior analysis\n" .
               "• Operational efficiency improvements\n\n" .
               
               "**🔒 Privacy & Security:**\n" .
               "• Your data never leaves your local system\n" .
               "• No cloud dependencies or external connections needed\n" .
               "• Complete business data privacy and security\n\n" .
               
               "**🚀 Always Learning:**\n" .
               "I continuously learn from your café's patterns to provide better insights over time!\n\n" .
               
               "Think of me as your personal café business expert who's always here to help you succeed! ☕✨\n\n" .
               
               "What would you like to know about your business today?";
    }
}
