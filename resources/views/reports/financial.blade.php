@extends('layouts.app')

@section('title', 'Financial Summary')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Financial Summary</h1>
            <p class="text-gray-600 mt-1">AI-powered financial health analysis</p>
        </div>
        <a href="{{ route('reports.index') }}" class="btn-secondary">
            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Reports
        </a>
    </div>

    <!-- Health Score Card -->
    <div class="card bg-gradient-to-r from-indigo-50 to-purple-50 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Financial Health Score</h2>
                <p class="text-gray-600">Based on AI analysis of your business metrics</p>
            </div>
            <div class="text-center">
                <div class="text-6xl font-bold {{ $financialAnalysis['health_score'] >= 70 ? 'text-green-600' : ($financialAnalysis['health_score'] >= 40 ? 'text-yellow-600' : 'text-red-600') }}">
                    {{ $financialAnalysis['health_score'] }}
                </div>
                <div class="text-sm text-gray-500 mt-2">
                    @if($financialAnalysis['health_score'] >= 70)
                        Excellent
                    @elseif($financialAnalysis['health_score'] >= 40)
                        Good
                    @else
                        Needs Attention
                    @endif
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(count($financialAnalysis['alerts']) > 0)
        <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 rounded">
            <h3 class="text-md font-semibold text-red-700 mb-2">⚠️ Alerts</h3>
            <div class="space-y-1">
                @foreach($financialAnalysis['alerts'] as $alert)
                <p class="text-sm text-red-700">• {{ $alert }}</p>
                @endforeach
            </div>
        </div>
        @endif

        <!-- AI Insights -->
        <div class="mb-4">
            <h3 class="text-md font-semibold text-gray-900 mb-3">🤖 AI Insights</h3>
            <div class="space-y-2">
                @foreach($financialAnalysis['insights'] as $insight)
                <div class="flex items-start bg-white p-3 rounded-lg">
                    <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-gray-700">{{ $insight }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recommendations -->
        <div>
            <h3 class="text-md font-semibold text-gray-900 mb-3">💡 Recommendations</h3>
            <div class="space-y-2">
                @foreach($financialAnalysis['recommendations'] as $recommendation)
                <div class="flex items-start bg-white p-3 rounded-lg">
                    <svg class="w-5 h-5 text-yellow-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z"></path>
                    </svg>
                    <p class="text-gray-700">{{ $recommendation }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Revenue Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="metric-card">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Today's Sales</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($todaySales, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="metric-card">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">This Week</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($weekSales, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="metric-card">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">This Month</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($monthSales, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="metric-card">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Growth Rate</p>
                    <p class="text-2xl font-bold {{ $growthRate >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $growthRate >= 0 ? '+' : '' }}{{ number_format($growthRate, 1) }}%
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Sales Chart -->
    <div class="card">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Daily Revenue Trend</h2>
        <div class="h-64">
            <canvas id="dailySalesChart"></canvas>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="card">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Payment Methods Breakdown</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($paymentMethods as $method)
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ ucfirst($method->payment_method) }}</p>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($method->total, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">{{ $method->count }} transactions</p>
                        <p class="text-xs text-gray-400">{{ $monthSales > 0 ? number_format(($method->total / $monthSales) * 100, 1) : 0 }}%</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('dailySalesChart').getContext('2d');
const dailyData = @json($dailySales);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: dailyData.map(d => d.date),
        datasets: [{
            label: 'Daily Revenue',
            data: dailyData.map(d => d.revenue),
            borderColor: 'rgb(99, 102, 241)',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toFixed(2);
                    }
                }
            }
        }
    }
});
</script>
@endsection
