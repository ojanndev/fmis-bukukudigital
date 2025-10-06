<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Laporan Keuangan Baru') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Buat Laporan Keuangan</h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Pilih jenis laporan dan periode waktu yang ingin Anda buat.
                    </p>
                    
                    <form method="POST" action="{{ route('reports.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-700">Jenis Laporan *</label>
                            <select 
                                name="type" 
                                id="type" 
                                required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            >
                                <option value="">Pilih jenis laporan</option>
                                <option value="p&l" {{ old('type') == 'p&l' ? 'selected' : '' }}>Laba Rugi (P&L)</option>
                                <option value="cash_flow" {{ old('type') == 'cash_flow' ? 'selected' : '' }}>Arus Kas</option>
                                <option value="balance_sheet" {{ old('type') == 'balance_sheet' ? 'selected' : '' }}>Neraca</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="period_type" class="block text-sm font-medium text-gray-700">Periode Laporan *</label>
                            <select 
                                name="period_type" 
                                id="period_type" 
                                required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            >
                                <option value="">Pilih periode laporan</option>
                                <option value="daily" {{ old('period_type') == 'daily' ? 'selected' : '' }}>Harian</option>
                                <option value="weekly" {{ old('period_type') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                                <option value="monthly" {{ old('period_type') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                                <option value="quarterly" {{ old('period_type') == 'quarterly' ? 'selected' : '' }}>Triwulanan</option>
                                <option value="yearly" {{ old('period_type') == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                            </select>
                            @error('period_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai *</label>
                                <input 
                                    type="date" 
                                    name="start_date" 
                                    id="start_date" 
                                    value="{{ old('start_date') ?: date('Y-m-d') }}" 
                                    required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                >
                                @error('start_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Akhir *</label>
                                <input 
                                    type="date" 
                                    name="end_date" 
                                    id="end_date" 
                                    value="{{ old('end_date') ?: date('Y-m-d') }}" 
                                    required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                >
                                @error('end_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between mt-6">
                            <a href="{{ route('reports.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Kembali ke Daftar
                            </a>
                            
                            <button 
                                type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                Buat Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>