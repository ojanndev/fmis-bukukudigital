<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fitur Premium') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Fitur Premium BukuKu Digital</h3>
                    <p class="text-gray-600 mb-8">
                        Tingkatkan pengelolaan keuangan usaha Anda dengan fitur-fitur canggih dari BukuKu Digital Premium.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Advanced Reporting -->
                        <div class="border rounded-lg p-6 bg-gradient-to-br from-blue-50 to-blue-100">
                            <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Laporan Canggih</h4>
                            <p class="text-gray-600 mb-4">
                                Akses laporan keuangan lanjutan seperti Neraca, Arus Kas terperinci, dan analisis laba rugi lebih mendalam.
                            </p>
                            <a href="{{ route('premium.upgrade') }}" class="text-blue-600 hover:text-blue-800 font-medium">Pelajari lebih lanjut →</a>
                        </div>
                        
                        <!-- Insights & Analytics -->
                        <div class="border rounded-lg p-6 bg-gradient-to-br from-green-50 to-green-100">
                            <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Wawasan & Analitik</h4>
                            <p class="text-gray-600 mb-4">
                                Dapatkan wawasan berharga tentang tren keuangan, pola pengeluaran, dan rekomendasi strategi keuangan.
                            </p>
                            <a href="{{ route('premium.upgrade') }}" class="text-green-600 hover:text-green-800 font-medium">Pelajari lebih lanjut →</a>
                        </div>
                        
                        <!-- Data Export -->
                        <div class="border rounded-lg p-6 bg-gradient-to-br from-purple-50 to-purple-100">
                            <div class="w-12 h-12 rounded-full bg-purple-500 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Ekspor Data</h4>
                            <p class="text-gray-600 mb-4">
                                Ekspor semua data keuangan Anda ke berbagai format termasuk PDF, Excel, dan CSV untuk keperluan audit atau pajak.
                            </p>
                            <a href="{{ route('premium.upgrade') }}" class="text-purple-600 hover:text-purple-800 font-medium">Pelajari lebih lanjut →</a>
                        </div>
                        
                        <!-- Multi-Business -->
                        <div class="border rounded-lg p-6 bg-gradient-to-br from-yellow-50 to-yellow-100">
                            <div class="w-12 h-12 rounded-full bg-yellow-500 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Multi-Bisnis</h4>
                            <p class="text-gray-600 mb-4">
                                Kelola keuangan untuk beberapa bisnis dari satu akun, dengan laporan terpisah untuk masing-masing entitas.
                            </p>
                            <a href="{{ route('premium.upgrade') }}" class="text-yellow-600 hover:text-yellow-800 font-medium">Pelajari lebih lanjut →</a>
                        </div>
                        
                        <!-- Custom Categories -->
                        <div class="border rounded-lg p-6 bg-gradient-to-br from-red-50 to-red-100">
                            <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Kategori Kustom</h4>
                            <p class="text-gray-600 mb-4">
                                Buat kategori transaksi sesuai kebutuhan bisnis Anda, lengkap dengan struktur hierarki dan warna khusus.
                            </p>
                            <a href="{{ route('premium.upgrade') }}" class="text-red-600 hover:text-red-800 font-medium">Pelajari lebih lanjut →</a>
                        </div>
                        
                        <!-- API Access -->
                        <div class="border rounded-lg p-6 bg-gradient-to-br from-indigo-50 to-indigo-100">
                            <div class="w-12 h-12 rounded-full bg-indigo-500 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Akses API</h4>
                            <p class="text-gray-600 mb-4">
                                Integrasi data keuangan Anda dengan aplikasi dan layanan pihak ketiga melalui API kami yang kuat dan aman.
                            </p>
                            <a href="{{ route('premium.upgrade') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Pelajari lebih lanjut →</a>
                        </div>
                    </div>
                    
                    <div class="mt-10 bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Siap Meningkatkan Pengelolaan Keuangan Bisnis Anda?</h4>
                        <p class="text-gray-600 mb-4">
                            Bergabunglah dengan ribuan pengusaha yang sudah memanfaatkan fitur premium BukuKu Digital
                        </p>
                        <a href="{{ route('premium.upgrade') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded transition duration-300">
                            Upgrade Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>