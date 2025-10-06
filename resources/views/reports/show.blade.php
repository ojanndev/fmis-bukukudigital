<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @switch($report->type)
                @case('p&l')
                    Laporan Laba Rugi
                    @break
                @case('cash_flow')
                    Laporan Arus Kas
                    @break
                @case('balance_sheet')
                    Laporan Neraca
                    @break
                @default
                    {{ ucfirst(str_replace('_', ' ', $report->type)) }}
            @endswitch
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-medium">
                                @switch($report->type)
                                    @case('p&l')
                                        Laporan Laba Rugi
                                        @break
                                    @case('cash_flow')
                                        Laporan Arus Kas
                                        @break
                                    @case('balance_sheet')
                                        Laporan Neraca
                                        @break
                                    @default
                                        {{ ucfirst(str_replace('_', ' ', $report->type)) }}
                                @endswitch
                            </h3>
                            <p class="text-sm text-gray-600">
                                Periode: {{ $report->start_date->format('d M Y') }} - {{ $report->end_date->format('d M Y') }}
                                ({{ ucfirst($report->period_type) }})
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0 flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                            <button 
                                onclick="window.print()" 
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                Cetak Laporan
                            </button>
                            
                            <a 
                                href="{{ route('reports.export-pdf', $report->id) }}" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Ekspor PDF
                            </a>
                        </div>
                    </div>
                    
                    <!-- Report Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <p class="text-sm text-blue-800">Total Pemasukan</p>
                            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($report->total_income, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                            <p class="text-sm text-red-800">Total Pengeluaran</p>
                            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($report->total_expenses, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <p class="text-sm text-green-800">Laba Bersih</p>
                            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($report->net_profit, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    
                    <!-- Report Details -->
                    <div class="mb-8">
                        <h4 class="text-md font-medium mb-4">Detail Transaksi</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($report->data['transactions'] ?? [] as $transaction)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ date('d M Y', strtotime($transaction['transaction_date'])) }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $transaction['description'] }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $transaction['category_id'] ? ($transaction['category']['type'] ?? 'income' === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') : 'bg-gray-100 text-gray-800' }}">
                                                    {{ $transaction['category']['name'] ?? 'Belum dikategorikan' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $transaction['type'] === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $transaction['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold 
                                                {{ $transaction['type'] === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $transaction['type'] === 'income' ? '+' : '-' }}Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                                Tidak ada transaksi dalam periode ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Report Summary Section -->
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-2">Pemasukan</h5>
                                <p class="text-lg font-semibold text-green-600">Rp {{ number_format($report->data['summary']['total_income'] ?? 0, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-2">Pengeluaran</h5>
                                <p class="text-lg font-semibold text-red-600">Rp {{ number_format($report->data['summary']['total_expenses'] ?? 0, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-2">Laba Bersih</h5>
                                <p class="text-lg font-semibold {{ ($report->data['summary']['net_profit'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    Rp {{ number_format($report->data['summary']['net_profit'] ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        
                        @if(($report->data['summary']['net_profit'] ?? 0) >= 0)
                            <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-green-800"><strong>Bagus!</strong> Usaha Anda menghasilkan laba sebesar Rp {{ number_format($report->data['summary']['net_profit'] ?? 0, 0, ',', '.') }} pada periode ini.</p>
                            </div>
                        @else
                            <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-red-800"><strong>Perhatian!</strong> Usaha Anda mengalami kerugian sebesar Rp {{ number_format(abs($report->data['summary']['net_profit'] ?? 0), 0, ',', '.') }} pada periode ini.</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-6">
                        <a href="{{ route('reports.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Kembali ke Daftar Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>