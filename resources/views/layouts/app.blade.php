<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AI POS System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @if(app()->environment('local'))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/app-DMmhJLnc.css') }}">
        <script src="{{ asset('build/assets/app-Bj43h_rG.js') }}" defer></script>
    @endif
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg fixed h-screen overflow-y-auto border-r border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-900">INVENTORY360</h1>
            </div>
            
            <nav class="mt-6 pb-6">
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                    </svg>
                    Home
                </a>
                
                <a href="{{ route('pos.index') }}" class="sidebar-item {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                    POS
                </a>
                
                <a href="{{ route('sales.records') }}" class="sidebar-item {{ request()->routeIs('sales.records') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Sales Records
                </a>
                
                <a href="{{ route('ai.insights') }}" class="sidebar-item {{ request()->routeIs('ai.insights') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    AI Insights
                </a>
                
                <a href="{{ route('reports.index') }}" class="sidebar-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Reporting
                </a>
                
                <a href="{{ route('products.index') }}" class="sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Catalog
                </a>
                
                <a href="{{ route('inventory.index') }}" class="sidebar-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Inventory
                </a>
                
                
                <a href="{{ route('settings.index') }}" class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Setup
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden ml-64">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                                @yield('title', 'Dashboard')
                            </h2>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- Notifications -->
                            <div class="relative">
                                <button id="notifications-btn" class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                    <span id="notification-badge" class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">0</span>
                                </button>
                                
                                <!-- Notifications Dropdown -->
                                <div id="notifications-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                                    <div class="p-4 border-b border-gray-200">
                                        <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                                    </div>
                                    <div id="notifications-list" class="max-h-96 overflow-y-auto">
                                        <div class="p-4 text-center text-gray-500 text-sm">No notifications</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Voice Assistant Button -->
                            <button id="voice-assistant-btn" class="relative p-2 hover:bg-gray-100 rounded-full transition" title="Voice Assistant">
                                <div class="voice-orb-container">
                                    <div class="voice-orb" id="voice-orb">
                                        <div class="orb-inner"></div>
                                        <div class="orb-glow"></div>
                                        <!-- Wake word indicator -->
                                        <div id="wake-word-indicator" class="hidden absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                                    </div>
                                </div>
                            </button>

                            <!-- AI Assistant Button -->
                            <button id="ai-assistant-btn" class="btn-secondary">
                                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                AI Assistant
                            </button>
                            
                            <!-- User Menu -->
                            <div class="relative">
                                <button class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name=Admin&color=7F9CF5&background=EBF4FF" alt="User">
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Voice Assistant Modal -->
    <div id="voice-assistant-modal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[85vh] overflow-y-auto">
            <button id="close-voice-modal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <div class="p-6">
                <!-- Centered Orb at Top (Fixed Position) -->
                <div class="flex flex-col items-center mb-6 relative z-20">
                    <div class="voice-orb-medium mb-4 cursor-pointer" id="voice-orb-large">
                        <div class="orb-inner-medium"></div>
                        <div class="orb-glow-medium"></div>
                        <div class="orb-pulse"></div>
                    </div>
                    <h3 id="voice-status" class="text-xl font-semibold text-gray-900 mb-1">Voice Assistant</h3>
                    <p id="voice-subtitle" class="text-sm text-gray-500">Tap orb to speak again</p>
                </div>
                
                <!-- Your Speech Section -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 mb-4">
                    <h4 class="text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Your Speech</h4>
                    <div class="min-h-[100px] max-h-[150px] overflow-y-auto">
                        <p class="text-gray-600 text-sm italic" id="transcript-text">Your speech will appear here...</p>
                    </div>
                </div>
                
                <!-- AI Response (Hidden by default) -->
                <div id="voice-response" class="bg-blue-50 rounded-lg p-4 border border-blue-200 mb-4 hidden">
                    <h4 class="text-xs font-semibold text-blue-900 mb-2 uppercase tracking-wide">Response</h4>
                    <div class="min-h-[80px] max-h-[150px] overflow-y-auto">
                        <p class="text-gray-900 text-sm" id="response-text"></p>
                    </div>
                </div>
                
                <!-- Wake word status alert -->
                <div id="wake-word-alert" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                    <p class="text-blue-800 text-xs">
                        💡 <strong>Tip:</strong> Enable "Always Listen" below to activate voice without clicking!
                    </p>
                </div>
                
                <!-- Controls -->
                <div class="flex justify-center space-x-4 mb-6">
                    <button id="voice-listen-btn" class="px-8 py-3 bg-gray-900 text-white rounded-lg font-medium hover:bg-gray-800 transition shadow-md flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
                        </svg>
                        Start Listening
                    </button>
                </div>
                
                <!-- Wake Word Toggle -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-gray-900 text-sm font-semibold">Always Listen</div>
                                <div class="text-gray-500 text-xs">Say "Hey Assistant"</div>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="wake-word-toggle" class="sr-only">
                            <div class="toggle-bg w-16 h-9 bg-gradient-to-r from-red-400 to-red-500 rounded-full transition-all duration-300 ease-in-out shadow-inner"></div>
                            <div class="toggle-dot absolute left-1 top-1 bg-white w-7 h-7 rounded-full transition-all duration-300 ease-in-out shadow-lg"></div>
                        </label>
                    </div>
                </div>
                
                <!-- Help Button -->
                <div class="mt-6">
                    <button id="voice-help-btn" class="w-full bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg p-3 text-sm font-medium transition flex items-center justify-center border border-blue-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Help - Voice Commands
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Voice Help Modal -->
    <div id="voice-help-modal" class="fixed inset-0 bg-black bg-opacity-50 h-full w-full hidden z-[60] flex items-center justify-center p-4">
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[80vh] overflow-y-auto">
            <button id="close-help-modal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-2xl font-semibold text-gray-900">Voice Commands</h3>
                </div>
                
                <p class="text-sm text-gray-600 mb-6">Here are some commands you can try with the voice assistant:</p>
                
                <div class="space-y-4">
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <h4 class="font-semibold text-blue-900 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            Sales Queries
                        </h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• "What are today's sales?"</li>
                            <li>• "Show me this week's revenue"</li>
                            <li>• "What's the total sales this month?"</li>
                        </ul>
                    </div>
                    
                    <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                        <h4 class="font-semibold text-green-900 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Inventory Checks
                        </h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• "Check inventory for espresso"</li>
                            <li>• "What items are low on stock?"</li>
                            <li>• "Show me inventory status"</li>
                        </ul>
                    </div>
                    
                    <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                        <h4 class="font-semibold text-purple-900 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Product Analytics
                        </h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• "Show me top products"</li>
                            <li>• "What's the best selling item?"</li>
                            <li>• "Product performance report"</li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-6 bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p class="text-xs text-gray-600">
                        <strong>Tip:</strong> Enable "Always Listen" to activate the assistant by saying "Hey Assistant" without clicking the button.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Assistant Modal -->
    <div id="ai-assistant-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-10 mx-auto p-5 border w-[500px] shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">AI Assistant</h3>
                    <div class="flex space-x-2">
                        <button id="clear-chat" class="text-gray-400 hover:text-gray-600" title="Clear messages">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                        <button id="close-ai-modal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div id="chat-messages" class="h-96 overflow-y-auto border rounded p-3 mb-4 bg-gray-50">
                    <div class="text-gray-500 text-sm">Ask me about sales predictions, inventory suggestions, or best-selling items!</div>
                </div>
                <div class="flex">
                    <input type="text" id="chat-input" placeholder="Ask me anything..." class="flex-1 border rounded-l px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button id="send-chat" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">Send</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load chat messages from localStorage
        function loadChatMessages() {
            const savedMessages = localStorage.getItem('aiChatMessages');
            if (savedMessages) {
                document.getElementById('chat-messages').innerHTML = savedMessages;
            }
        }

        // Save chat messages to localStorage
        function saveChatMessages() {
            const messages = document.getElementById('chat-messages').innerHTML;
            localStorage.setItem('aiChatMessages', messages);
        }

        // Load notifications from localStorage
        function loadNotifications() {
            const savedNotifications = localStorage.getItem('notifications');
            if (savedNotifications) {
                const notifications = JSON.parse(savedNotifications);
                updateNotificationUI(notifications);
            } else {
                // Generate initial notifications
                checkAndGenerateNotifications();
            }
        }

        // Check and generate smart notifications
        function checkAndGenerateNotifications() {
            // Fetch real low stock data from backend
            fetch('/api/low-stock-notifications')
                .then(response => response.json())
                .then(data => {
                    const notifications = [];
                    
                    // Add low stock notifications
                    if (data.lowStock && data.lowStock.length > 0) {
                        data.lowStock.forEach((product, index) => {
                            notifications.push({
                                id: Date.now() + index,
                                type: 'low_stock',
                                title: '⚠️ Low Stock Alert',
                                message: `${product.name} is running low — only ${product.stock_quantity} units left (min: ${product.min_stock_level})`,
                                time: new Date().toISOString(),
                                read: false,
                                action: 'restock',
                                productId: product.id
                            });
                        });
                    }
                    
                    // If no notifications, add a default one
                    if (notifications.length === 0) {
                        notifications.push({
                            id: Date.now(),
                            type: 'info',
                            title: '✅ All Good!',
                            message: 'All inventory levels are healthy',
                            time: new Date().toISOString(),
                            read: false
                        });
                    }
                    
                    localStorage.setItem('notifications', JSON.stringify(notifications));
                    updateNotificationUI(notifications);
                })
                .catch(error => {
                    console.error('Failed to fetch notifications:', error);
                    // Fallback notification
                    const notifications = [{
                        id: Date.now(),
                        type: 'info',
                        title: 'System Ready',
                        message: 'Your POS system is ready to use',
                        time: new Date().toISOString(),
                        read: false
                    }];
                    localStorage.setItem('notifications', JSON.stringify(notifications));
                    updateNotificationUI(notifications);
                });
        }

        // Update notification UI
        function updateNotificationUI(notifications) {
            const unreadCount = notifications.filter(n => !n.read).length;
            const badge = document.getElementById('notification-badge');
            const list = document.getElementById('notifications-list');
            
            if (unreadCount > 0) {
                badge.textContent = unreadCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
            
            if (notifications.length === 0) {
                list.innerHTML = '<div class="p-4 text-center text-gray-500 text-sm">No notifications</div>';
            } else {
                list.innerHTML = notifications.map(n => `
                    <div class="p-4 border-b border-gray-100 hover:bg-gray-50 ${!n.read ? 'bg-blue-50' : ''}" data-notification-id="${n.id}">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                ${n.type === 'low_stock' ? 
                                    '<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>' :
                                    '<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>'
                                }
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">${n.title}</p>
                                <p class="text-sm text-gray-600 mt-1">${n.message}</p>
                                <p class="text-xs text-gray-400 mt-1">${new Date(n.time).toLocaleString()}</p>
                                ${n.type === 'low_stock' && n.productId ? `
                                    <a href="/inventory" class="inline-block mt-2 px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">
                                        Quick Restock →
                                    </a>
                                ` : ''}
                            </div>
                            ${!n.read ? '<div class="w-2 h-2 bg-blue-600 rounded-full"></div>' : ''}
                        </div>
                    </div>
                `).join('');
                
                // Mark as read when clicked
                document.querySelectorAll('[data-notification-id]').forEach(el => {
                    el.addEventListener('click', function() {
                        const id = parseInt(this.dataset.notificationId);
                        markNotificationAsRead(id);
                    });
                });
            }
        }

        // Mark notification as read
        function markNotificationAsRead(id) {
            const notifications = JSON.parse(localStorage.getItem('notifications') || '[]');
            const notification = notifications.find(n => n.id === id);
            if (notification) {
                notification.read = true;
                localStorage.setItem('notifications', JSON.stringify(notifications));
                updateNotificationUI(notifications);
            }
        }

        // Notifications dropdown toggle
        const notificationsBtn = document.getElementById('notifications-btn');
        if (notificationsBtn) {
            notificationsBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdown = document.getElementById('notifications-dropdown');
                if (dropdown) {
                    dropdown.classList.toggle('hidden');
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('notifications-dropdown');
            const btn = document.getElementById('notifications-btn');
            if (dropdown && btn && !dropdown.contains(e.target) && !btn.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // AI Assistant Modal functionality
        const aiAssistantBtn = document.getElementById('ai-assistant-btn');
        if (aiAssistantBtn) {
            aiAssistantBtn.addEventListener('click', function() {
                const modal = document.getElementById('ai-assistant-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    try {
                        loadChatMessages();
                    } catch(e) {
                        console.error('Failed to load chat:', e);
                    }
                    // Add welcome message if chat is empty
                    const messages = document.getElementById('chat-messages');
                    if (messages && messages.children.length === 0) {
                        messages.innerHTML = '<div class="text-gray-500 text-sm">Ask me about sales predictions, inventory suggestions, or best-selling items!</div>';
                    }
                }
            });
        }

        const closeAiModal = document.getElementById('close-ai-modal');
        if (closeAiModal) {
            closeAiModal.addEventListener('click', function() {
                const modal = document.getElementById('ai-assistant-modal');
                if (modal) {
                    modal.classList.add('hidden');
                }
            });
        }

        // Clear chat messages
        document.getElementById('clear-chat').addEventListener('click', function() {
            if (confirm('Are you sure you want to clear all messages?')) {
                document.getElementById('chat-messages').innerHTML = '<div class="text-gray-500 text-sm">Ask me about sales predictions, inventory suggestions, or best-selling items!</div>';
                localStorage.removeItem('aiChatMessages');
            }
        });

        document.getElementById('send-chat').addEventListener('click', function() {
            sendMessage();
        });

        document.getElementById('chat-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const query = input.value.trim();
            
            if (query) {
                // Add user message
                addUserMessage(query);
                input.value = '';
                
                // Show typing indicator
                showTypingIndicator();
                
                // Send to AI service
                fetch('/api/ai-chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ query: query })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    hideTypingIndicator();
                    if (data.success) {
                        addAIMessage(data.response);
                    } else {
                        console.error('AI Response Error:', data);
                        addAIMessage("I'm sorry, I'm having trouble processing your request right now. Please try again later.");
                    }
                })
                .catch(error => {
                    hideTypingIndicator();
                    console.error('AI Chat Error:', error);
                    
                    // More specific error handling
                    if (error.message.includes('404')) {
                        addAIMessage("AI service route not found. Please check the system configuration.");
                    } else if (error.message.includes('500')) {
                        addAIMessage("Internal server error. Please check the server logs.");
                    } else if (error.message.includes('CSRF')) {
                        addAIMessage("Security token error. Please refresh the page and try again.");
                    } else {
                        addAIMessage("I'm having trouble connecting. Please refresh the page and try again.");
                    }
                });
            }
        }

        function addUserMessage(text) {
            const messages = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'mb-3';
            messageDiv.innerHTML = `
                <div class="flex items-start justify-end">
                    <div class="mr-3 bg-gray-200 rounded-lg p-3 max-w-md">
                        <p class="text-sm text-gray-800">${text}</p>
                    </div>
                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-500 flex items-center justify-center text-white text-xs font-bold">U</div>
                </div>
            `;
            messages.appendChild(messageDiv);
            messages.scrollTop = messages.scrollHeight;
            saveChatMessages();
        }

        function addAIMessage(text) {
            const messages = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'mb-3';
            messageDiv.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-bold">AI</div>
                    <div class="ml-3 bg-blue-100 rounded-lg p-3 max-w-md">
                        <p class="text-sm text-gray-800 whitespace-pre-line">${text}</p>
                    </div>
                </div>
            `;
            messages.appendChild(messageDiv);
            messages.scrollTop = messages.scrollHeight;
            saveChatMessages();
        }

        function showTypingIndicator() {
            const messages = document.getElementById('chat-messages');
            const typingMsg = document.createElement('div');
            typingMsg.id = 'typing-indicator';
            typingMsg.className = 'mb-3';
            typingMsg.innerHTML = `
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center mr-2">
                        <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <span class="bg-gray-100 text-gray-600 px-3 py-2 rounded-lg inline-block text-sm">
                        <span class="typing-dots">
                            <span>.</span><span>.</span><span>.</span>
                        </span>
                        Thinking...
                    </span>
                </div>
            `;
            messages.appendChild(typingMsg);
            messages.scrollTop = messages.scrollHeight;
        }

        function hideTypingIndicator() {
            const typingIndicator = document.getElementById('typing-indicator');
            if (typingIndicator) {
                typingIndicator.remove();
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Close modal when clicking outside
        document.getElementById('ai-assistant-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                document.getElementById('ai-assistant-modal').classList.add('hidden');
            }
        });

        // Voice Assistant Functionality
        let recognition = null;
        let wakeWordRecognition = null;
        let synthesis = window.speechSynthesis;
        let isListening = false;
        let wakeWordEnabled = false;
        let isWakeWordListening = false;

        // Initialize Speech Recognition
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            
            // Main recognition for commands
            recognition = new SpeechRecognition();
            recognition.continuous = false;
            recognition.interimResults = true;
            recognition.lang = 'en-US';
            
            // Wake word recognition (continuous)
            wakeWordRecognition = new SpeechRecognition();
            wakeWordRecognition.continuous = true;
            wakeWordRecognition.interimResults = true;
            wakeWordRecognition.lang = 'en-US';

            recognition.onstart = function() {
                isListening = true;
                document.getElementById('voice-orb-large').classList.add('listening');
                document.getElementById('voice-status').textContent = 'Listening...';
                document.getElementById('voice-subtitle').textContent = 'Speak now';
                document.getElementById('voice-listen-btn').innerHTML = '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>Stop Listening';
            };

            recognition.onresult = function(event) {
                let interimTranscript = '';
                let finalTranscript = '';

                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcript = event.results[i][0].transcript;
                    if (event.results[i].isFinal) {
                        finalTranscript += transcript;
                    } else {
                        interimTranscript += transcript;
                    }
                }

                document.getElementById('transcript-text').textContent = finalTranscript || interimTranscript || 'Listening...';
                document.getElementById('transcript-text').classList.remove('italic');

                if (finalTranscript) {
                    processVoiceCommand(finalTranscript);
                }
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
                stopListening();
                document.getElementById('voice-status').textContent = 'Error';
                document.getElementById('voice-subtitle').textContent = 'Please try again';
            };

            recognition.onend = function() {
                stopListening();
            };
            
            // Wake word recognition handlers
            wakeWordRecognition.onresult = function(event) {
                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcript = event.results[i][0].transcript.toLowerCase();
                    console.log('Wake word recognition heard:', transcript);
                    
                    // Check for wake words (more flexible matching)
                    if (transcript.includes('hey assistant') || 
                        transcript.includes('ok assistant') || 
                        transcript.includes('assistant') ||
                        transcript.includes('hey system') ||
                        transcript.includes('ok system')) {
                        
                        console.log('✅ Wake word DETECTED:', transcript);
                        
                        // Stop wake word listening first
                        if (wakeWordEnabled && isWakeWordListening) {
                            wakeWordRecognition.stop();
                            isWakeWordListening = false;
                        }
                        
                        // Open modal and start listening
                        document.getElementById('voice-assistant-modal').classList.remove('hidden');
                        
                        // Small delay to let modal open
                        setTimeout(() => {
                            startListening();
                        }, 300);
                    }
                }
            };
            
            wakeWordRecognition.onerror = function(event) {
                console.log('Wake word recognition error:', event.error);
                if (event.error === 'no-speech' || event.error === 'aborted') {
                    // Restart wake word listening
                    if (wakeWordEnabled && !isListening) {
                        console.log('Restarting wake word listening after error...');
                        setTimeout(() => {
                            startWakeWordListening();
                        }, 1000);
                    }
                } else {
                    console.error('Wake word error:', event.error);
                }
            };
            
            wakeWordRecognition.onend = function() {
                console.log('Wake word recognition ended');
                isWakeWordListening = false;
                // Restart wake word listening if enabled
                if (wakeWordEnabled && !isListening) {
                    console.log('Restarting wake word listening...');
                    setTimeout(() => {
                        startWakeWordListening();
                    }, 500);
                }
            };
        }

        // Voice Assistant Modal Controls
        const voiceAssistantBtn = document.getElementById('voice-assistant-btn');
        if (voiceAssistantBtn) {
            voiceAssistantBtn.addEventListener('click', function() {
                const modal = document.getElementById('voice-assistant-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    
                    // Show alert if wake word is not enabled
                    if (!wakeWordEnabled) {
                        const alert = document.getElementById('wake-word-alert');
                        if (alert) {
                            alert.classList.remove('hidden');
                        }
                    }
                }
            });
        }

        document.getElementById('close-voice-modal').addEventListener('click', function() {
            document.getElementById('voice-assistant-modal').classList.add('hidden');
            
            // Stop main listening
            if (isListening && recognition) {
                try {
                    recognition.stop();
                } catch(e) {
                    console.log('Recognition already stopped');
                }
                isListening = false;
            }
            
            // Stop any speech
            if (synthesis.speaking) {
                synthesis.cancel();
            }
            
            // Resume wake word listening if enabled
            console.log('Modal closed. Wake word enabled:', wakeWordEnabled, 'Is listening:', isWakeWordListening);
            if (wakeWordEnabled && !isWakeWordListening) {
                setTimeout(() => {
                    console.log('Attempting to restart wake word listening...');
                    startWakeWordListening();
                }, 500);
            }
        });

        // Click orb to start/stop listening
        document.getElementById('voice-orb-large').addEventListener('click', function() {
            // If AI is speaking, just stop the speech (don't start listening)
            if (synthesis.speaking) {
                synthesis.cancel();
                document.getElementById('voice-orb-large').classList.remove('speaking');
                document.getElementById('voice-status').textContent = 'Voice Assistant';
                document.getElementById('voice-subtitle').textContent = 'Tap orb to speak again';
                return; // Exit without starting listening
            }
            
            // Otherwise, toggle listening
            if (isListening) {
                recognition.stop();
            } else {
                startListening();
            }
        });

        // Listen button
        document.getElementById('voice-listen-btn').addEventListener('click', function() {
            // If AI is speaking, just stop the speech
            if (synthesis.speaking) {
                synthesis.cancel();
                document.getElementById('voice-orb-large').classList.remove('speaking');
                document.getElementById('voice-status').textContent = 'Voice Assistant';
                document.getElementById('voice-subtitle').textContent = 'Tap orb to speak again';
                return;
            }
            
            if (isListening) {
                recognition.stop();
            } else {
                startListening();
            }
        });
        
        // Help button
        document.getElementById('voice-help-btn').addEventListener('click', function() {
            document.getElementById('voice-help-modal').classList.remove('hidden');
        });
        
        document.getElementById('close-help-modal').addEventListener('click', function() {
            document.getElementById('voice-help-modal').classList.add('hidden');
        });
        
        // Close help modal when clicking outside
        document.getElementById('voice-help-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });

        function startListening() {
            if (!recognition) {
                alert('Speech recognition is not supported in your browser. Please use Chrome, Edge, or Safari.');
                return;
            }
            
            if (isListening) {
                console.log('Already listening');
                return;
            }
            
            try {
                document.getElementById('transcript-text').textContent = 'Listening...';
                document.getElementById('transcript-text').classList.add('italic');
                document.getElementById('voice-response').classList.add('hidden');
                recognition.start();
                console.log('Started listening');
            } catch(e) {
                console.error('Failed to start recognition:', e);
                // Try to stop and restart
                try {
                    recognition.stop();
                    setTimeout(() => {
                        recognition.start();
                    }, 500);
                } catch(e2) {
                    console.error('Failed to restart:', e2);
                }
            }
        }

        function stopListening() {
            isListening = false;
            document.getElementById('voice-orb-large').classList.remove('listening');
            document.getElementById('voice-status').textContent = 'Voice Assistant';
            document.getElementById('voice-subtitle').textContent = 'Click the orb to speak';
            document.getElementById('voice-listen-btn').innerHTML = '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>Start Listening';
            
            // Resume wake word listening if enabled
            if (wakeWordEnabled && !isWakeWordListening) {
                setTimeout(() => {
                    startWakeWordListening();
                }, 1000);
            }
        }

        function processVoiceCommand(command) {
            document.getElementById('voice-status').textContent = 'Processing...';
            document.getElementById('voice-subtitle').textContent = 'Getting response';

            // Send to AI service
            fetch('/api/ai-chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ query: command })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showVoiceResponse(data.response);
                    speakResponse(data.response);
                } else {
                    showVoiceResponse('Sorry, I couldn\'t process that request.');
                    speakResponse('Sorry, I couldn\'t process that request.');
                }
            })
            .catch(error => {
                console.error('Voice command error:', error);
                showVoiceResponse('Sorry, there was an error processing your request.');
                speakResponse('Sorry, there was an error.');
            });
        }

        function showVoiceResponse(text) {
            document.getElementById('voice-response').classList.remove('hidden');
            document.getElementById('response-text').textContent = text;
            document.getElementById('voice-status').textContent = 'Response';
            document.getElementById('voice-subtitle').textContent = 'Tap orb to speak again';
            
            // Stop listening after showing response
            if (isListening && recognition) {
                try {
                    recognition.stop();
                } catch(e) {
                    console.log('Recognition already stopped');
                }
                isListening = false;
                document.getElementById('voice-orb-large').classList.remove('listening');
            }
        }

        function speakResponse(text) {
            // Stop any ongoing speech
            synthesis.cancel();

            const utterance = new SpeechSynthesisUtterance(text);
            utterance.rate = 1.0;
            utterance.pitch = 1.0;
            utterance.volume = 1.0;
            utterance.lang = 'en-US';

            utterance.onstart = function() {
                document.getElementById('voice-orb-large').classList.add('speaking');
            };

            utterance.onend = function() {
                document.getElementById('voice-orb-large').classList.remove('speaking');
            };

            synthesis.speak(utterance);
        }

        // Restore wake word state from localStorage
        const savedWakeWordState = localStorage.getItem('wakeWordEnabled');
        if (savedWakeWordState === 'true') {
            document.getElementById('wake-word-toggle').checked = true;
            wakeWordEnabled = true;
            const toggleBg = document.querySelector('.toggle-bg');
            const toggleDot = document.querySelector('.toggle-dot');
            toggleBg.classList.remove('from-red-400', 'to-red-500');
            toggleBg.classList.add('from-green-400', 'to-green-500');
            toggleDot.style.transform = 'translateX(1.75rem)';
            document.getElementById('wake-word-indicator').classList.remove('hidden');
            startWakeWordListening();
        }
        
        // Wake word toggle
        document.getElementById('wake-word-toggle').addEventListener('change', function() {
            wakeWordEnabled = this.checked;
            const toggleBg = this.parentElement.querySelector('.toggle-bg');
            const toggleDot = this.parentElement.querySelector('.toggle-dot');
            
            // Save state to localStorage
            localStorage.setItem('wakeWordEnabled', wakeWordEnabled);
            
            if (wakeWordEnabled) {
                // Hide alert
                document.getElementById('wake-word-alert').classList.add('hidden');
                
                startWakeWordListening();
                document.getElementById('wake-word-indicator').classList.remove('hidden');
                
                // Update toggle UI to green with animation
                toggleBg.classList.remove('from-red-400', 'to-red-500');
                toggleBg.classList.add('from-green-400', 'to-green-500');
                toggleDot.style.transform = 'translateX(1.75rem)';
                toggleDot.classList.add('scale-110');
                setTimeout(() => toggleDot.classList.remove('scale-110'), 300);
                
                // Show success message
                document.getElementById('voice-status').textContent = 'Wake Word Active!';
                document.getElementById('voice-subtitle').textContent = 'Say "Hey Assistant" anytime';
                document.getElementById('voice-subtitle').classList.add('text-green-600');
                
                setTimeout(() => {
                    document.getElementById('voice-status').textContent = 'Voice Assistant';
                    document.getElementById('voice-subtitle').textContent = 'Say "Hey Assistant" to activate';
                    document.getElementById('voice-subtitle').classList.remove('text-green-600');
                    document.getElementById('voice-subtitle').classList.add('text-gray-500');
                }, 3000);
            } else {
                stopWakeWordListening();
                document.getElementById('wake-word-indicator').classList.add('hidden');
                
                // Update toggle UI to red with animation
                toggleBg.classList.remove('from-green-400', 'to-green-500');
                toggleBg.classList.add('from-red-400', 'to-red-500');
                toggleDot.style.transform = 'translateX(0)';
                toggleDot.classList.add('scale-110');
                setTimeout(() => toggleDot.classList.remove('scale-110'), 300);
                
                document.getElementById('voice-subtitle').textContent = 'Click the orb to speak';
                document.getElementById('voice-subtitle').classList.remove('text-green-600');
                document.getElementById('voice-subtitle').classList.add('text-gray-500');
            }
        });
        
        function startWakeWordListening() {
            if (!wakeWordRecognition) {
                console.error('Wake word recognition not initialized');
                return;
            }
            
            if (isWakeWordListening) {
                console.log('Wake word listening already active');
                return;
            }
            
            if (isListening) {
                console.log('Main listening active, skipping wake word');
                return;
            }
            
            try {
                wakeWordRecognition.start();
                isWakeWordListening = true;
                console.log('🎤 Wake word listening STARTED - Say "Hey Assistant" or "Assistant"');
            } catch (e) {
                console.error('Failed to start wake word listening:', e);
                isWakeWordListening = false;
                // Try again after a delay
                setTimeout(() => {
                    if (wakeWordEnabled && !isWakeWordListening) {
                        console.log('Retrying wake word listening...');
                        startWakeWordListening();
                    }
                }, 1000);
            }
        }
        
        function stopWakeWordListening() {
            if (wakeWordRecognition && isWakeWordListening) {
                try {
                    wakeWordRecognition.stop();
                    isWakeWordListening = false;
                    console.log('Wake word listening stopped');
                } catch (e) {
                    console.error('Failed to stop wake word listening:', e);
                }
            }
        }

        // Close voice modal when clicking outside
        document.getElementById('voice-assistant-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                
                // Stop main listening
                if (isListening && recognition) {
                    try {
                        recognition.stop();
                    } catch(e) {
                        console.log('Recognition already stopped');
                    }
                    isListening = false;
                }
                
                // Stop any speech
                if (synthesis.speaking) {
                    synthesis.cancel();
                }
                
                // Resume wake word listening if enabled
                console.log('Modal closed (outside click). Wake word enabled:', wakeWordEnabled);
                if (wakeWordEnabled && !isWakeWordListening) {
                    setTimeout(() => {
                        console.log('Restarting wake word listening...');
                        startWakeWordListening();
                    }, 500);
                }
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            try {
                loadNotifications();
            } catch(e) {
                console.error('Failed to load notifications:', e);
            }
            
            try {
                loadChatMessages();
            } catch(e) {
                console.error('Failed to load chat messages:', e);
            }
            
            // Verify all critical elements exist
            const criticalElements = [
                'notifications-btn',
                'ai-assistant-btn',
                'voice-assistant-btn',
                'voice-orb-large',
                'wake-word-toggle'
            ];
            
            criticalElements.forEach(id => {
                const element = document.getElementById(id);
                if (!element) {
                    console.warn(`Missing element: ${id}`);
                }
            });
            
            console.log('✅ AI POS System initialized successfully');
        });
    </script>

    <style>
        /* Voice Orb Styles */
        .voice-orb-container {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .voice-orb {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .voice-orb:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .orb-inner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0.3) 100%);
            border-radius: 50%;
            filter: blur(2px);
        }
        
        .orb-glow {
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            opacity: 0;
            filter: blur(10px);
            transition: opacity 0.3s ease;
        }
        
        .voice-orb:hover .orb-glow {
            opacity: 0.6;
        }
        
        /* Medium Orb for Modal */
        .voice-orb-medium {
            position: relative;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
        }
        
        .voice-orb-medium:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
        }
        
        .orb-inner-medium {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 30px;
            height: 30px;
            background: radial-gradient(circle, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.3) 100%);
            border-radius: 50%;
            filter: blur(3px);
        }
        
        .orb-glow-medium {
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 50%;
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            opacity: 0.4;
            filter: blur(15px);
            animation: pulse-glow 2s ease-in-out infinite;
        }
        
        .orb-pulse {
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 50%;
            border: 2px solid rgba(102, 126, 234, 0.5);
            opacity: 0;
        }
        
        /* Listening Animation */
        .voice-orb-medium.listening {
            animation: orb-listening 1.5s ease-in-out infinite;
        }
        
        .voice-orb-medium.listening .orb-pulse {
            animation: pulse-ring 1.5s ease-out infinite;
        }
        
        .voice-orb-medium.listening .orb-inner-medium {
            animation: inner-pulse 1s ease-in-out infinite;
        }
        
        /* Speaking Animation */
        .voice-orb-medium.speaking {
            animation: orb-speaking 0.5s ease-in-out infinite;
        }
        
        .voice-orb-medium.speaking .orb-glow-medium {
            animation: glow-speaking 0.5s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.05); }
        }
        
        @keyframes orb-listening {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 0.5; }
            100% { transform: scale(1.5); opacity: 0; }
        }
        
        @keyframes inner-pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.2); }
        }
        
        @keyframes orb-speaking {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.05); }
            75% { transform: scale(0.95); }
        }
        
        @keyframes glow-speaking {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
        
        .typing-dots span {
            animation: typing 1.4s infinite;
            animation-fill-mode: both;
        }
        .typing-dots span:nth-child(2) {
            animation-delay: 0.2s;
        }
        .typing-dots span:nth-child(3) {
            animation-delay: 0.4s;
        }
        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-10px);
            }
        }
    </style>
</body>
</html>
