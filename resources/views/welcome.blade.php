<x-app-layout>
    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center">
                        <h1 class="text-4xl font-bold text-gray-800 mb-4">BukuKu Digital</h1>
                        <h2 class="text-2xl font-semibold text-gray-700 mb-6">Manajemen Keuangan 5 Langkah untuk UMKM</h2>
                        <p class="text-lg text-gray-600 mb-8 max-w-3xl mx-auto">
                            Kelola Keuangan Usaha Anda Tanpa Stress & Burnout, Hanya dalam 5 Langkah.
                            Aplikasi ini tidak hanya sebagai alat pencatatan, tetapi sebagai mentor digital 
                            yang memandu pengguna melalui proses pembelajaran dan penerapan prinsip keuangan dasar.
                        </p>
                        
                        <div class="bg-blue-50 rounded-lg p-6 mb-8 max-w-4xl mx-auto">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Kelima Langkah tersebut adalah:</h3>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-blue-600 font-bold text-lg mb-2">1</div>
                                    <h4 class="font-medium">Pisahkan Keuangan</h4>
                                    <p class="text-sm text-gray-600 mt-1">Setup profil usaha terpisah</p>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-blue-600 font-bold text-lg mb-2">2</div>
                                    <h4 class="font-medium">Catat Transaksi</h4>
                                    <p class="text-sm text-gray-600 mt-1">Pencatatan pemasukan & pengeluaran</p>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-blue-600 font-bold text-lg mb-2">3</div>
                                    <h4 class="font-medium">Kategorikan</h4>
                                    <p class="text-sm text-gray-600 mt-1">Pengelompokan & kategorisasi</p>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-blue-600 font-bold text-lg mb-2">4</div>
                                    <h4 class="font-medium">Laporan Keuangan</h4>
                                    <p class="text-sm text-gray-600 mt-1">Laba rugi & arus kas</p>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-blue-600 font-bold text-lg mb-2">5</div>
                                    <h4 class="font-medium">Analisis</h4>
                                    <p class="text-sm text-gray-600 mt-1">Wawasan & pengambilan keputusan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Masuk ke Aplikasi
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>