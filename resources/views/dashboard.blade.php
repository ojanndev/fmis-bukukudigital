<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('BukuKu Digital - Manajemen Keuangan 5 Langkah') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="mb-8 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6 text-white">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold">Selamat Datang, {{ $user->name }}!</h1>
                        <p class="mt-2 text-blue-100">Kelola keuangan usaha Anda dengan langkah-langkah terstruktur</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                            <p class="text-sm font-medium">Total Aset</p>
                            <p class="text-xl font-bold">Rp {{ number_format($user->transactions()->sum('amount'), 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Overview -->
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl mb-8 transition-all duration-300 hover:shadow-2xl">
                <div class="p-6 bg-gradient-to-r from-white to-gray-50 border-b border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Progres 5 Langkah Manajemen Keuangan</h3>
                        <span class="text-sm font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                            {{ round((collect($stepProgress)->filter()->count() / 5) * 100) }}% Selesai
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Step 1: Pisahkan Keuangan -->
                        <div class="border-2 rounded-xl p-4 transition-all duration-300 hover:scale-105 {{ $stepProgress['step1'] ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $stepProgress['step1'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    <span class="text-2xl font-bold">1</span>
                                </div>
                                <h4 class="mt-3 font-bold text-sm">Pisahkan Keuangan</h4>
                                <p class="text-xs mt-1 text-gray-500">Setup profil usaha</p>
                                <div class="mt-3">
                                    @if($stepProgress['step1'])
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <a href="{{ route('business-profile.create') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Mulai
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 2: Catat Semua Transaksi -->
                        <div class="border-2 rounded-xl p-4 transition-all duration-300 hover:scale-105 {{ $stepProgress['step2'] ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $stepProgress['step2'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    <span class="text-2xl font-bold">2</span>
                                </div>
                                <h4 class="mt-3 font-bold text-sm">Catat Transaksi</h4>
                                <p class="text-xs mt-1 text-gray-500">Pemasukan & Pengeluaran</p>
                                <div class="mt-3">
                                    @if($stepProgress['step2'])
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <a href="{{ route('transactions.create') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Mulai
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 3: Kelompokkan & Kategorikan -->
                        <div class="border-2 rounded-xl p-4 transition-all duration-300 hover:scale-105 {{ $stepProgress['step3'] ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $stepProgress['step3'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    <span class="text-2xl font-bold">3</span>
                                </div>
                                <h4 class="mt-3 font-bold text-sm">Kategorikan</h4>
                                <p class="text-xs mt-1 text-gray-500">Atur kategori transaksi</p>
                                <div class="mt-3">
                                    @if($stepProgress['step3'])
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <a href="{{ route('categories.create') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Mulai
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 4: Buat Laporan Keuangan -->
                        <div class="border-2 rounded-xl p-4 transition-all duration-300 hover:scale-105 {{ $stepProgress['step4'] ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $stepProgress['step4'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    <span class="text-2xl font-bold">4</span>
                                </div>
                                <h4 class="mt-3 font-bold text-sm">Laporan Keuangan</h4>
                                <p class="text-xs mt-1 text-gray-500">Laba rugi & arus kas</p>
                                <div class="mt-3">
                                    @if($stepProgress['step4'])
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <a href="{{ route('reports.create') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Mulai
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 5: Analisis & Ambil Keputusan -->
                        <div class="border-2 rounded-xl p-4 transition-all duration-300 hover:scale-105 {{ $stepProgress['step5'] ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $stepProgress['step5'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    <span class="text-2xl font-bold">5</span>
                                </div>
                                <h4 class="mt-3 font-bold text-sm">Analisis & Keputusan</h4>
                                <p class="text-xs mt-1 text-gray-500">Wawasan & rekomendasi</p>
                                <div class="mt-3">
                                    @if($stepProgress['step5'])
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <a href="{{ route('insights.generate.form') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01"></path>
                                            </svg>
                                            Hasilkan
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Summary -->
                    <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-blue-700">
                                    {{ __('Progres Anda:') }}
                                    <span class="font-bold text-lg">{{ round((collect($stepProgress)->filter()->count() / 5) * 100) }}%</span>
                                    ({{ collect($stepProgress)->filter()->count() }}/5 langkah selesai)
                                </p>
                            </div>
                            <div class="flex-1">
                                <div class="w-full bg-blue-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-3 rounded-full" style="width: {{ round((collect($stepProgress)->filter()->count() / 5) * 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
<!-- Quick Stats and Action Buttons -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Stats Section (Diperbarui) -->
    <div class="lg:col-span-1">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            
            <!-- Total Transaksi -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-5 shadow transition-all duration-300 hover:shadow-lg">
                <div class="text-sm text-blue-600 font-medium">Total Transaksi</div>
                <div class="text-3xl font-bold mt-2 text-gray-900">
                    {{ $user->transactions()->count() }}
                </div>
                <div class="mt-2 flex items-center">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                    <span class="text-xs text-blue-500 ml-1">
                        Terbaru: {{ $user->transactions()->latest()->first() ? $user->transactions()->latest()->first()->transaction_date->format('d M') : 'Belum ada' }}
                    </span>
                </div>
            </div>

            <!-- Kategori -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-5 shadow transition-all duration-300 hover:shadow-lg">
                <div class="text-sm text-green-600 font-medium">Kategori</div>
                <div class="text-3xl font-bold mt-2 text-gray-900">
                    {{ $user->categories()->count() }}
                </div>
                <div class="mt-2 flex items-center">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <span class="text-xs text-green-500 ml-1">Terorganisir</span>
                </div>
            </div>

            <!-- Laporan -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-5 shadow transition-all duration-300 hover:shadow-lg">
                <div class="text-sm text-purple-600 font-medium">Laporan</div>
                <div class="text-3xl font-bold mt-2 text-gray-900">
                    {{ $user->financialReports()->count() }}
                </div>
                <div class="mt-2 flex items-center">
                    <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="text-xs text-purple-500 ml-1">Dianalisis</span>
                </div>
            </div>

            <!-- Wawasan -->
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-5 shadow transition-all duration-300 hover:shadow-lg">
                <div class="text-sm text-yellow-600 font-medium">Wawasan</div>
                <div class="text-3xl font-bold mt-2 text-gray-900">
                    {{ $user->insights()->count() }}
                </div>
                <div class="mt-2 flex items-center">
                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-xs text-yellow-500 ml-1">
                        Terbaru: {{ $user->insights()->latest()->first() ? $user->insights()->latest()->first()->created_at->diffForHumans() : 'Belum ada' }}
                    </span>
                </div>
            </div>
            
        </div>
    </div>

                
                <!-- Action Buttons Section -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-xl p-6 transition-all duration-300 hover:shadow-2xl">
                        <h3 class="text-xl font-bold text-gray-900 mb-5">Aksi Cepat</h3>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            
                            <!-- Catat Transaksi -->
                            <a href="{{ route('transactions.create') }}" 
                            class="flex flex-col items-center justify-center p-5 bg-gradient-to-b from-blue-50 to-blue-100 hover:from-blue-100 hover:to-blue-200 rounded-xl border border-blue-200 transition-all transform hover:scale-105">
                                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-blue-500 text-white mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700 text-center">Catat Transaksi</span>
                            </a>
                            
                            <!-- Kategori Baru -->
                            <a href="{{ route('categories.create') }}" 
                            class="flex flex-col items-center justify-center p-5 bg-gradient-to-b from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 rounded-xl border border-green-200 transition-all transform hover:scale-105">
                                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-green-500 text-white mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700 text-center">Kategori Baru</span>
                            </a>
                            
                            <!-- Buat Laporan -->
                            <a href="{{ route('reports.create') }}" 
                            class="flex flex-col items-center justify-center p-5 bg-gradient-to-b from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 rounded-xl border border-purple-200 transition-all transform hover:scale-105">
                                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-purple-500 text-white mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700 text-center">Buat Laporan</span>
                            </a>
                            
                            <!-- Wawasan Baru -->
                            <a href="{{ route('insights.generate.form') }}" 
                            class="flex flex-col items-center justify-center p-5 bg-gradient-to-b from-yellow-50 to-yellow-100 hover:from-yellow-100 hover:to-yellow-200 rounded-xl border border-yellow-200 transition-all transform hover:scale-105">
                                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-yellow-500 text-white mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700 text-center">Wawasan Baru</span>
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="bg-white rounded-2xl shadow-xl mb-8 p-6 transition-all duration-300 hover:shadow-2xl">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Analisis Keuangan</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Monthly Trend Chart -->
                    <div class="lg:col-span-1">
                        <div class="bg-gradient-to-b from-blue-50 to-white rounded-xl p-4 border border-blue-100 h-full">
                            <h4 class="text-md font-bold text-gray-700 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Tren Transaksi Bulanan
                            </h4>
                            <div class="h-80">
                                <canvas id="monthlyTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Income vs Expense Chart -->
                    <div class="lg:col-span-1">
                        <div class="bg-gradient-to-b from-purple-50 to-white rounded-xl p-4 border border-purple-100 h-full">
                            <h4 class="text-md font-bold text-gray-700 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Pemasukan vs Pengeluaran
                            </h4>
                            <div class="h-80">
                                <canvas id="incomeExpenseChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category Distribution Chart -->
                    <div class="lg:col-span-2">
                        <div class="bg-gradient-to-b from-green-50 to-white rounded-xl p-4 border border-green-100">
                            <h4 class="text-md font-bold text-gray-700 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l5-5m0 0l5 5m-5-5v12"></path>
                                </svg>
                                Distribusi Transaksi per Kategori
                            </h4>
                            <div class="h-80">
                                <canvas id="categoryChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Business Profile Section -->
            @if($businessProfile)
            <div class="bg-white rounded-2xl shadow-xl mb-8 transition-all duration-300 hover:shadow-2xl">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="text-xl font-bold text-gray-900">Profil Usaha Anda</h3>
                        <a href="{{ route('business-profile.edit', $businessProfile->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit Profil
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center">
                            <div class="mr-4 text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Nama Usaha</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $businessProfile->business_name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="mr-4 text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.229a2.625 2.625 0 01-3.712-3.712l-1.857 1.857M9 9l5.25 5.25m0 0l5.25 5.25m-5.25-5.25l-5.25 5.25m10.5-6.25v4.5m-4.5 0h4.5m-4.5 0l1-1"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Jenis Usaha</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $businessProfile->business_type ?: 'Belum ditentukan' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="mr-4 text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Status Pemisahan Finansial</p>
                                <p class="font-bold text-gray-900 text-lg">
                                    @if($businessProfile->is_separated)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Sudah Dipisahkan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                            Belum Dipisahkan
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="mr-4 text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Setup Selesai Pada</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $businessProfile->setup_completed_at ? $businessProfile->setup_completed_at->format('d M Y H:i') : 'Belum selesai' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Recent Activities -->
            <div class="bg-white rounded-2xl shadow-xl">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-5">Aktivitas Terbaru</h3>
                    
                    @php
                        $recentTransactions = $user->transactions()->latest()->limit(5)->get();
                        $recentReports = $user->financialReports()->latest()->limit(3)->get();
                        $recentInsights = $user->insights()->latest()->limit(3)->get();
                    @endphp
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        @if($recentTransactions->count() > 0)
                        <div class="lg:col-span-1">
                            <div class="bg-gradient-to-b from-blue-50 to-white rounded-xl p-4 border border-blue-100">
                                <h4 class="text-md font-bold text-gray-700 mb-3 flex items-center">
                                    <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                    Transaksi Terbaru
                                </h4>
                                <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                                    @foreach($recentTransactions as $transaction)
                                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $transaction->description }}</p>
                                                    <p class="text-xs text-gray-500">{{ $transaction->transaction_date->format('d M Y') }}</p>
                                                </div>
                                                <span class="text-sm font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $transaction->type === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        @if($recentReports->count() > 0)
                        <div class="lg:col-span-1">
                            <div class="bg-gradient-to-b from-purple-50 to-white rounded-xl p-4 border border-purple-100">
                                <h4 class="text-md font-bold text-gray-700 mb-3 flex items-center">
                                    <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    Laporan Terbaru
                                </h4>
                                <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                                    @foreach($recentReports as $report)
                                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">
                                                        @switch($report->type)
                                                            @case('p&l')
                                                                Laba Rugi
                                                                @break
                                                            @case('cash_flow')
                                                                Arus Kas
                                                                @break
                                                            @case('balance_sheet')
                                                                Neraca
                                                                @break
                                                            @default
                                                                {{ ucfirst(str_replace('_', ' ', $report->type)) }}
                                                        @endswitch
                                                    </p>
                                                    <p class="text-xs text-gray-500">{{ $report->start_date->format('d M') }} - {{ $report->end_date->format('d M Y') }}</p>
                                                </div>
                                                <span class="text-sm font-bold text-green-600">
                                                    Rp {{ number_format($report->net_profit, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        @if($recentInsights->count() > 0)
                        <div class="lg:col-span-1">
                            <div class="bg-gradient-to-b from-yellow-50 to-white rounded-xl p-4 border border-yellow-100">
                                <h4 class="text-md font-bold text-gray-700 mb-3 flex items-center">
                                    <svg class="w-5 h-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Wawasan Terbaru
                                </h4>
                                <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                                    @foreach($recentInsights as $insight)
                                        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $insight->title }}</p>
                                                    <p class="text-xs text-gray-500">{{ $insight->created_at->diffForHumans() }}</p>
                                                </div>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $insight->type === 'trend' ? 'bg-blue-100 text-blue-800' : 
                                                       ($insight->type === 'alert' ? 'bg-red-100 text-red-800' : 
                                                       ($insight->type === 'tip' ? 'bg-green-100 text-green-800' : 
                                                       'bg-purple-100 text-purple-800')) }}">
                                                    {{ ucfirst($insight->type) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    @if($recentTransactions->count() == 0 && $recentReports->count() == 0 && $recentInsights->count() == 0)
                    <div class="text-center py-10">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada aktivitas</h3>
                        <p class="mt-1 text-sm text-gray-500">Mulai dengan mencatat transaksi pertama Anda.</p>
                        <div class="mt-6">
                            <a href="{{ route('transactions.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Buat Transaksi
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Prepare data from Laravel
            const chartData = {
                monthly: @json($chartData['monthly']),
                incomeVsExpense: @json($chartData['incomeVsExpense']),
                category: @json($chartData['category']->map(function($item) {
                    return [
                        'category_name' => $item->category_name,
                        'total_amount' => $item->total_amount,
                        'type' => $item->type
                    ];
                })->toArray())
            };
            
            // Monthly Trend Chart
            const monthlyTrendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
            const monthlyLabels = chartData.monthly.map(item => item.month);
            const monthlyIncomeData = chartData.monthly.map(item => item.income);
            const monthlyExpenseData = chartData.monthly.map(item => item.expense);
            const monthlyNetData = chartData.monthly.map(item => item.net);
            
            const monthlyTrendChart = new Chart(monthlyTrendCtx, {
                type: 'line',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Pemasukan',
                        data: monthlyIncomeData,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        tension: 0.4
                    }, {
                        label: 'Pengeluaran',
                        data: monthlyExpenseData,
                        borderColor: 'rgb(255, 99, 132)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        tension: 0.4
                    }, {
                        label: 'Net',
                        data: monthlyNetData,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.4,
                        borderDash: [5, 5]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Income vs Expense Doughnut Chart
            const incomeExpenseCtx = document.getElementById('incomeExpenseChart').getContext('2d');
            const incomeAmount = chartData.incomeVsExpense.income || 0;
            const expenseAmount = chartData.incomeVsExpense.expense || 0;
            
            // Check if there's data to display
            const hasData = incomeAmount > 0 || expenseAmount > 0;
            
            let incomeExpenseData, incomeExpenseLabels;
            if (hasData) {
                incomeExpenseData = [incomeAmount, expenseAmount];
                incomeExpenseLabels = [
                    'Pemasukan (Rp ' + incomeAmount.toLocaleString() + ')',
                    'Pengeluaran (Rp ' + expenseAmount.toLocaleString() + ')'
                ];
            } else {
                // If no data, show a placeholder
                incomeExpenseData = [1];
                incomeExpenseLabels = ['Belum ada data transaksi'];
            }
            
            const incomeExpenseChart = new Chart(incomeExpenseCtx, {
                type: 'doughnut',
                data: {
                    labels: incomeExpenseLabels,
                    datasets: [{
                        data: incomeExpenseData,
                        backgroundColor: hasData ? [
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 99, 132, 0.6)'
                        ] : ['rgba(200, 200, 200, 0.6)'],
                        borderColor: hasData ? [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)'
                        ] : ['rgba(200, 200, 200, 1)'],
                        borderWidth: 1,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    if (!hasData) {
                                        return 'Belum ada data transaksi';
                                    }
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return label + ': Rp ' + value.toLocaleString() + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
            
            // Category Distribution Chart
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            const categories = chartData.category.map(item => item.category_name);
            const categoryAmounts = chartData.category.map(item => item.total_amount);
            const categoryTypes = chartData.category.map(item => item.type);
            
            // Prepare colors based on type
            const backgroundColors = categoryTypes.map(type => 
                type === 'income' ? 'rgba(54, 162, 235, 0.6)' : 'rgba(255, 99, 132, 0.6)'
            );
            const borderColors = categoryTypes.map(type => 
                type === 'income' ? 'rgba(54, 162, 235, 1)' : 'rgba(255, 99, 132, 1)'
            );
            
            const categoryChart = new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: categories,
                    datasets: [{
                        label: 'Jumlah',
                        data: categoryAmounts,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y', // Horizontal bar chart
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>