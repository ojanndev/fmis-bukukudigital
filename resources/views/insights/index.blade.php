<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Wawasan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-medium">Wawasan & Rekomendasi</h3>
                            <p class="text-sm text-gray-600">Analisis data keuangan Anda dan rekomendasi untuk pengambilan keputusan</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <a href="{{ route('insights.generate.form') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                + Hasilkan Wawasan Baru
                            </a>
                        </div>
                    </div>
                    
                    @if($unreadCount > 0)
                        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-6">
                            <p>Anda memiliki {{ $unreadCount }} wawasan baru yang belum dibaca.</p>
                        </div>
                    @endif
                    
                    <!-- Insights Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($insights as $insight)
                                    <tr class="{{ !$insight->is_read ? 'bg-blue-50' : '' }}">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900 {{ !$insight->is_read ? 'font-semibold' : '' }}">
                                                {{ $insight->title }}
                                            </div>
                                            <div class="text-sm text-gray-500 mt-1 truncate max-w-xs">
                                                {{ Str::limit(strip_tags($insight->content), 100) }}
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
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($insight->is_read)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    Sudah Dibaca
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Belum Dibaca
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('insights.show', $insight->id) }}" class="text-blue-600 hover:text-blue-900">Lihat</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Belum ada wawasan keuangan. <a href="{{ route('insights.generate.form') }}" class="text-blue-600 hover:underline">Hasilkan wawasan pertama</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $insights->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>