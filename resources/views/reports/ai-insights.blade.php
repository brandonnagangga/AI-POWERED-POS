@extends('layouts.app')

@section('title', 'AI Insights & Predictions')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">AI Insights & Predictions</h1>
            <p class="text-gray-600 mt-1">Machine learning powered business intelligence</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('reports.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Reports
            </a>
            <button class="btn-primary">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Refresh Predictions
            </button>
        </div>
    </div>

    <!-- AI Model Performance -->
    @if($accuracyMetrics)
    <div class="card">
        <h2 class="text-lg font-medium text-gray-900 mb-6">AI Model Performance</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">{{ number_format($accuracyMetrics->avg_accuracy * 100, 1) }}%</div>
                <div class="text-sm text-gray-500">Average Accuracy</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ number_format($accuracyMetrics->total_predictions) }}</div>
                <div class="text-sm text-gray-500">Total Predictions</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-purple-600">{{ number_format($accuracyMetrics->high_accuracy_count) }}</div>
                <div class="text-sm text-gray-500">High Accuracy (>80%)</div>
            </div>
        </div>
    </div>
    @endif

    <!-- Today's Predictions -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-medium text-gray-900">Today's Sales Predictions</h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                </svg>
                AI Powered
            </span>
        </div>
        
        @if(count($predictions) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($predictions as $prediction)
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-medium text-gray-900">{{ $prediction['product']['name'] }}</h3>
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                            {{ number_format($prediction['confidence_score'] * 100, 1) }}% confidence
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Predicted Sales:</span>
                            <span class="font-semibold text-blue-600">{{ $prediction['predicted_sales'] }} units</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Current Stock:</span>
                            <span class="text-gray-900">{{ $prediction['product']['stock_quantity'] }} units</span>
                        </div>
                        @if(isset($prediction['factors']['day_of_week']))
                        <div class="text-xs text-gray-500">
                            Factors: {{ $prediction['factors']['day_of_week'] }}
                            @if(isset($prediction['factors']['weather']))
                                , {{ $prediction['factors']['weather'] }} weather
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <p class="text-gray-500">No predictions available. AI is analyzing your data...</p>
                <button class="mt-4 btn-primary">Generate Predictions</button>
            </div>
        @endif
    </div>

    <!-- Inventory Recommendations -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-medium text-gray-900">Smart Inventory Recommendations</h2>
            <a href="{{ route('inventory.ai-suggestions') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                View All Suggestions →
            </a>
        </div>
        
        @if(count($suggestions) > 0)
            <div class="space-y-4">
                @foreach(array_slice($suggestions, 0, 5) as $suggestion)
                <div class="border rounded-lg p-4 {{ $suggestion['urgency'] === 'high' ? 'border-red-200 bg-red-50' : ($suggestion['urgency'] === 'medium' ? 'border-yellow-200 bg-yellow-50' : 'border-gray-200 bg-gray-50') }}">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <h3 class="font-medium text-gray-900">{{ $suggestion['product']->name }}</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $suggestion['urgency'] === 'high' ? 'bg-red-100 text-red-800' : ($suggestion['urgency'] === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ ucfirst($suggestion['urgency']) }} Priority
                                </span>
                            </div>
                            
                            <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-500">Current Stock</p>
                                    <p class="font-semibold text-gray-900">{{ $suggestion['current_stock'] }} units</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Weekly Prediction</p>
                                    <p class="font-semibold text-gray-900">{{ $suggestion['predicted_weekly_sales'] }} units</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Days Remaining</p>
                                    <p class="font-semibold {{ $suggestion['days_remaining'] <= 3 ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $suggestion['days_remaining'] }} days
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Suggested Order</p>
                                    <p class="font-semibold text-blue-600">{{ $suggestion['suggested_quantity'] }} units</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 mx-auto text-green-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500">Great! No urgent inventory recommendations at the moment.</p>
                <p class="text-sm text-gray-400 mt-1">Your stock levels look healthy based on AI predictions.</p>
            </div>
        @endif
    </div>

    <!-- AI Insights Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="card">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-medium text-gray-900">Demand Trends</h3>
            </div>
            <div class="space-y-3">
                <div class="bg-blue-50 p-3 rounded-lg">
                    <p class="text-sm font-medium text-blue-900">Coffee Sales Surge</p>
                    <p class="text-xs text-blue-700 mt-1">15% increase expected this afternoon due to weather patterns</p>
                </div>
                <div class="bg-green-50 p-3 rounded-lg">
                    <p class="text-sm font-medium text-green-900">Weekend Boost</p>
                    <p class="text-xs text-green-700 mt-1">Dessert sales typically increase 25% on weekends</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
                </div>
                <h3 class="ml-3 text-lg font-medium text-gray-900">Revenue Optimization</h3>
            </div>
            <div class="space-y-3">
                <div class="bg-yellow-50 p-3 rounded-lg">
                    <p class="text-sm font-medium text-yellow-900">Peak Hours</p>
                    <p class="text-xs text-yellow-700 mt-1">8-10 AM and 2-4 PM show highest profit margins</p>
                </div>
                <div class="bg-purple-50 p-3 rounded-lg">
                    <p class="text-sm font-medium text-purple-900">Upsell Opportunities</p>
                    <p class="text-xs text-purple-700 mt-1">Customers buying coffee have 60% chance of buying pastries</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <h3 class="ml-3 text-lg font-medium text-gray-900">Customer Insights</h3>
            </div>
            <div class="space-y-3">
                <div class="bg-green-50 p-3 rounded-lg">
                    <p class="text-sm font-medium text-green-900">Loyalty Patterns</p>
                    <p class="text-xs text-green-700 mt-1">Customers visit 2.3x more after trying seasonal items</p>
                </div>
                <div class="bg-indigo-50 p-3 rounded-lg">
                    <p class="text-sm font-medium text-indigo-900">Peak Times</p>
                    <p class="text-xs text-indigo-700 mt-1">Most loyal customers prefer morning visits (7-9 AM)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Prediction Accuracy Chart -->
    <div class="card">
        <h2 class="text-lg font-medium text-gray-900 mb-6">AI Model Accuracy Over Time</h2>
        
        <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
            <div class="text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <p class="text-gray-500">Accuracy chart will be displayed here</p>
                <p class="text-sm text-gray-400 mt-1">Chart.js integration coming soon</p>
            </div>
        </div>
    </div>
</div>
@endsection
