<div class="p-6 space-y-6">
    <h2 class="text-2xl font-bold tracking-tight text-gray-800 mb-6 text-center">
        📊 Data Wilayah Indonesia
    </h2>

 <div class="bg-white shadow rounded-xl p-6 space-y-4">
    <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-600">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Kode Provinsi</th>
                        <th scope="col" class="px-6 py-3">Nama Provinsi</th>
                        <th scope="col" class="px-6 py-3">Nama Kabupaten</th>
                        <th scope="col" class="px-6 py-3">Nama Kecamatan</th>
                        <th scope="col" class="px-6 py-3">Nama Desa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wilayah as $index => $row)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                                    {{ $row->kode_provinsi }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $row->nama_provinsi }}
                            </td>
                            <td class="px-6 py-4">{{ $row->nama_kabupaten }}</td>
                            <td class="px-6 py-4">{{ $row->nama_kecamatan }}</td>
                            <td class="px-6 py-4">{{ $row->nama_desa }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                🚫 Data tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between px-6 py-3 bg-gray-50">
            <div class="text-sm text-gray-600">
                Showing <span class="font-semibold">{{ $wilayah->firstItem() }}</span>
                to <span class="font-semibold">{{ $wilayah->lastItem() }}</span>
                of <span class="font-semibold">{{ $wilayah->total() }}</span> results
            </div>
            <div>
                {{ $wilayah->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>
