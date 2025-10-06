<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hasilkan Wawasan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium">Analisis Data Keuangan</h3>
                        <p class="text-sm text-gray-600">Hasilkan wawasan berdasarkan data transaksi dan keuangan Anda</p>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Info</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <p>Proses ini akan menganalisis data keuangan Anda selama 30 hari terakhir dan menghasilkan wawasan serta rekomendasi yang membantu dalam pengambilan keputusan bisnis Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <h4 class="text-md font-medium">Jenis Analisis yang Akan Dilakukan:</h4>
                            <ul class="mt-2 text-sm text-gray-600 list-disc pl-5 space-y-1">
                                <li>Rasio pemasukan dan pengeluaran</li>
                                <li>Kategori pengeluaran terbesar</li>
                                <li>Tren pemasukan harian</li>
                                <li>Hari dengan pemasukan tertinggi</li>
                            </ul>
                        </div>
                        
                        <div>
                            <form action="{{ route('insights.generate.process') }}" method="POST" id="generate-insights-form">
                                @csrf
                                <button type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghasilkan wawasan keuangan baru? Proses ini akan menganalisis data transaksi terbaru Anda.')"
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="-ml-1 -mt-0.5 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    Hasilkan Wawasan Baru
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-md font-medium mb-4">Wawasan Terbaru</h4>
                        
                        @if(session('success'))
                            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-6">
                                <p>{{ session('success') }}</p>
                            </div>
                        @endif
                        
                        @if($recentInsights && $recentInsights->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($recentInsights as $insight)
                                            <tr>
                                                <td class="px-6 py-4">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $insight->title }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 mt-1 truncate max-w-xs">
                                                        {{ Str::limit(strip_tags($insight->content), 80) }}
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                        {{ $insight->type === 'trend' ? 'bg-blue-100 text-blue-800' : 
                                                           ($insight->type === 'alert' ? 'bg-red-100 text-red-800' : 
                                                           ($insight->type === 'tip' ? 'bg-green-100 text-green-800' : 
                                                           'bg-purple-100 text-purple-800')) }}">
                                                        {{ ucfirst($insight->type) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $insight->created_at->format('d M Y H:i') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    <a href="{{ route('insights.show', $insight->id) }}" class="text-blue-600 hover:text-blue-900">Lihat Detail</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination for insights -->
                            <div class="mt-4">
                                {{ $recentInsights->links() }}
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada wawasan</h3>
                                <p class="mt-1 text-sm text-gray-500">Hasilkan wawasan pertama Anda dengan mengklik tombol di atas.</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-6">
                        <a href="{{ route('insights.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                            <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                            </svg>
                            Kembali ke semua wawasan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>