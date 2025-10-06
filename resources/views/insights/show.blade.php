<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $insight->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-medium">{{ $insight->title }}</h3>
                            <p class="text-sm text-gray-600">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $insight->type === 'trend' ? 'bg-blue-100 text-blue-800' : 
                                       ($insight->type === 'alert' ? 'bg-red-100 text-red-800' : 
                                       ($insight->type === 'tip' ? 'bg-green-100 text-green-800' : 
                                       'bg-purple-100 text-purple-800')) }}">
                                    {{ ucfirst($insight->type) }}
                                </span>
                                | {{ $insight->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            @if($insight->is_read)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    Sudah Dibaca
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    Belum Dibaca
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="prose max-w-none mb-8">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $insight->content }}</p>
                    </div>
                    
                    <!-- Additional Data Section -->
                    @if($insight->data)
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-8">
                            <h4 class="text-md font-medium mb-3">Data Pendukung</h4>
                            
                            @if(is_array($insight->data))
                                @if(isset($insight->data['total_income']) && isset($insight->data['total_expenses']))
                                    <!-- Income vs Expense Data -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-white p-3 rounded border">
                                            <p class="text-sm text-gray-600">Total Pemasukan</p>
                                            <p class="text-lg font-semibold text-green-600">Rp {{ number_format($insight->data['total_income'], 0, ',', '.') }}</p>
                                        </div>
                                        <div class="bg-white p-3 rounded border">
                                            <p class="text-sm text-gray-600">Total Pengeluaran</p>
                                            <p class="text-lg font-semibold text-red-600">Rp {{ number_format($insight->data['total_expenses'], 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @elseif(is_array($insight->data) && array_keys($insight->data) !== range(0, count($insight->data) - 1))
                                    <!-- Associative array data -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($insight->data as $key => $value)
                                            @if(is_numeric($value))
                                                <div class="bg-white p-3 rounded border">
                                                    <p class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                                                    <p class="text-lg font-semibold">
                                                        @if($key === 'ratio')
                                                            {{ number_format($value * 100, 2) }}%
                                                        @else
                                                            Rp {{ number_format($value, 0, ',', '.') }}
                                                        @endif
                                                    </p>
                                                </div>
                                            @else
                                                <div class="bg-white p-3 rounded border">
                                                    <p class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                                                    <p class="text-lg font-semibold">{{ is_string($value) ? $value : (is_array($value) ? json_encode($value) : $value) }}</p>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <!-- List data (like top categories) -->
                                    <div class="space-y-2">
                                        @foreach($insight->data as $item)
                                            @if(is_array($item))
                                                <div class="flex justify-between items-center bg-white p-2 rounded border">
                                                    <span>{{ $item['category_name'] ?? $item['day'] ?? 'Tidak diketahui' }}</span>
                                                    <span class="font-semibold">Rp {{ number_format($item['total_amount'] ?? $item['total'] ?? 0, 0, ',', '.') }}</span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between">
                        <a href="{{ route('insights.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Kembali ke Daftar Wawasan
                        </a>
                        
                        <a href="{{ route('insights.generate.form') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Hasilkan Wawasan Lainnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>