<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upgrade ke Akun Premium') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Tingkatkan Pengalaman Manajemen Keuangan Anda</h3>
                    <p class="text-gray-600 mb-6">
                        Dapatkan akses ke fitur-fitur canggih yang akan membantu Anda mengelola keuangan usaha dengan lebih efektif dan efisien.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Premium Plan -->
                        <div class="border rounded-lg p-6 {{ request()->routeIs('premium.upgrade') ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }}">
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Premium</h4>
                            <p class="text-3xl font-bold text-blue-600 mb-4">Rp 100.000<span class="text-sm font-normal text-gray-600">/tahun</span></p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Laporan keuangan canggih</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Wawasan dan rekomendasi bisnis</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Fitur ekspor data</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Kategori transaksi kustom</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Dukungan teknis dasar</span>
                                </li>
                            </ul>
                            
                            <form method="POST" action="{{ route('premium.process-upgrade') }}">
                                @csrf
                                <input type="hidden" name="type" value="premium">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition duration-300">
                                    Pilih Paket Premium
                                </button>
                            </form>
                        </div>
                        
                        <!-- Enterprise Plan -->
                        <div class="border rounded-lg p-6 border-gray-200">
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Enterprise</h4>
                            <p class="text-3xl font-bold text-purple-600 mb-4">Rp 250.000<span class="text-sm font-normal text-gray-600">/tahun</span></p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Semua fitur Premium</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Akses API</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Laporan kustom</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Dukungan teknis prioritas</span>
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Multi-bisnis</span>
                                </li>
                            </ul>
                            
                            <form method="POST" action="{{ route('premium.process-upgrade') }}">
                                @csrf
                                <input type="hidden" name="type" value="enterprise">
                                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded transition duration-300">
                                    Pilih Paket Enterprise
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h4 class="font-medium text-gray-800 mb-2">Perbedaan Fitur</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fitur</th>
                                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Free</th>
                                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Premium</th>
                                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Enterprise</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">Transaksi</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">Laporan Dasar</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">Laporan Canggih</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">Wawasan & Rekomendasi</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">Ekspor Data</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">API Access</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">Prioritas Support</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-gray-500">-</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-center text-green-500">✓</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>