<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Setup Profil Usaha - Pisahkan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Pisahkan Keuangan Pribadi dan Usaha</h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Untuk memulai pengelolaan keuangan usaha yang baik, penting untuk memisahkan antara 
                        keuangan pribadi dan keuangan usaha. Silakan lengkapi informasi profil usaha Anda di bawah ini.
                    </p>
                    
                    <form method="POST" action="{{ route('business-profile.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="business_name" class="block text-sm font-medium text-gray-700">Nama Usaha *</label>
                            <input 
                                type="text" 
                                name="business_name" 
                                id="business_name" 
                                value="{{ old('business_name') }}" 
                                required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            >
                            @error('business_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="business_type" class="block text-sm font-medium text-gray-700">Jenis Usaha</label>
                            <input 
                                type="text" 
                                name="business_type" 
                                id="business_type" 
                                value="{{ old('business_type') }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            >
                            <p class="mt-1 text-sm text-gray-600">Contoh: Kuliner, F&B, Retail, Jasa, dll</p>
                        </div>
                        
                        <div class="mb-4">
                            <label for="business_description" class="block text-sm font-medium text-gray-700">Deskripsi Singkat Usaha</label>
                            <textarea 
                                name="business_description" 
                                id="business_description" 
                                rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            >{{ old('business_description') }}</textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label for="business_address" class="block text-sm font-medium text-gray-700">Alamat Usaha</label>
                            <textarea 
                                name="business_address" 
                                id="business_address" 
                                rows="2" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            >{{ old('business_address') }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="personal_finance_account" class="block text-sm font-medium text-gray-700">Akun Keuangan Pribadi</label>
                                <input 
                                    type="text" 
                                    name="personal_finance_account" 
                                    id="personal_finance_account" 
                                    value="{{ old('personal_finance_account') }}" 
                                    placeholder="Contoh: BCA 1234567890"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                >
                                <p class="mt-1 text-sm text-gray-600">Nomor rekening atau wallet pribadi</p>
                            </div>
                            
                            <div>
                                <label for="business_finance_account" class="block text-sm font-medium text-gray-700">Akun Keuangan Usaha</label>
                                <input 
                                    type="text" 
                                    name="business_finance_account" 
                                    id="business_finance_account" 
                                    value="{{ old('business_finance_account') }}" 
                                    placeholder="Contoh: BCA 0987654321"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                >
                                <p class="mt-1 text-sm text-gray-600">Nomor rekening atau wallet usaha</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-end mt-6">
                            <button 
                                type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                Simpan Profil Usaha
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>