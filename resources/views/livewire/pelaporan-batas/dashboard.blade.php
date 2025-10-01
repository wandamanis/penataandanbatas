<div class="p-6 space-y-6">

  {{-- Bottom Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <h2 class="text-gray-600">Provinsi</h2>
            <p class="text-2xl font-bold text-green-600">{{ $totalProvinsi }}</p>
        </div>
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <h2 class="text-gray-600">Kabupaten</h2>
            <p class="text-2xl font-bold text-red-600">{{ $totalKabupaten }}</p>
        </div>
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <h2 class="text-gray-600">Kota</h2>
            <p class="text-2xl font-bold text-cyan-600">{{ $totalKota }}</p>
        </div>
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <h2 class="text-gray-600">Kecamatan</h2>
            <p class="text-2xl font-bold text-indigo-600">{{ $totalKecamatan }}</p>
        </div>
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <h2 class="text-gray-600">Desa</h2>
            <p class="text-2xl font-bold text-yellow-600">{{ $totalDesa }}</p>
        </div>
    </div>


    {{-- Main Charts --}}
 <div class="bg-white shadow rounded-xl p-6 space-y-4">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse" >
            <thead style="text-align: center; vertical-align: middle;">
                <tr class="border-b bg-gray-50">
                    <th class="px-3 py-2" >Kode</th>
                    <th class="px-3 py-2">Provinsi</th>
                    <th class="px-3 py-2">Kabupaten</th>
                    <th class="px-3 py-2">Kota</th>
                    <th class="px-3 py-2">Kecamatan</th>
                    <th class="px-3 py-2">Desa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataTabel as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td style="text-align: center; vertical-align: middle;">{{$item->kode_provinsi}}</td>
                        <td>{{$item->nama_provinsi}}</td>
                        <td style="text-align: center; vertical-align: middle;">{{$item->kabupaten_count}}</td>
                        <td style="text-align: center; vertical-align: middle;">{{$item->kota_count}}</td>
                        <td style="text-align: center; vertical-align: middle;">{{$item->kecamatan_count}}</td>
                        <td style="text-align: center; vertical-align: middle;">{{$item->desa_count}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
 </div>


    {{-- Target Progress Bars --}}
    <div class="bg-white shadow rounded-xl p-6 space-y-4">
        <h2 class="text-lg font-semibold mb-4">Target Section</h2>

        <div>
            <p class="text-gray-600">Income Target</p>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-red-500 h-3 rounded-full" style="width: 71%"></div>
            </div>
            <p class="text-sm text-red-600 mt-1">71%</p>
        </div>

        <div>
            <p class="text-gray-600">Expenses Target</p>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-green-500 h-3 rounded-full" style="width: 54%"></div>
            </div>
            <p class="text-sm text-green-600 mt-1">54%</p>
        </div>

        <div>
            <p class="text-gray-600">Spending Target</p>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-yellow-500 h-3 rounded-full" style="width: 32%"></div>
            </div>
            <p class="text-sm text-yellow-600 mt-1">32%</p>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Traffic Chart (Bar + Line)
    const trafficCtx = document.getElementById('trafficChart').getContext('2d');
    new Chart(trafficCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [
                {
                    label: 'Website Blog',
                    data: [12, 19, 3, 5, 2, 3, 7],
                    backgroundColor: '#6366F1'
                },
                {
                    label: 'Social Media',
                    data: [2, 3, 20, 5, 1, 4, 9],
                    type: 'line',
                    borderColor: '#10B981',
                    fill: false
                }
            ]
        },
        options: { responsive: true }
    });

    // Income Radial Chart (Gauge)
    const incomeCtx = document.getElementById('incomeChart').getContext('2d');
    new Chart(incomeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Income', 'Remaining'],
            datasets: [{
                data: [75, 25],
                backgroundColor: ['#6366F1', '#E5E7EB']
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush
