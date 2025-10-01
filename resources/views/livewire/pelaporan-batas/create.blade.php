

<div class="bg-white shadow rounded-2xl p-8 max-w-5xl mx-auto space-y-8">
    <h2 class="text-2xl font-semibold text-gray-800">Form Pelaporan Batas</h2>

    <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Pelaporan ID --}}
        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700">Pelaporan ID</label>
            <input type="text" wire:model="pelaporan_id"
                   class="mt-2 w-full rounded-xl border-gray-300 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                   placeholder="ID Pelaporan">
        </div>

        {{-- Dropdown Provinsi --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Provinsi</label>
                <select wire:model.live="selectedProvinsi"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsis as $prov)
                        <option value="{{ $prov->kode_provinsi }}">{{ $prov->nama_provinsi }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Dropdown Kabupaten --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Kabupaten</label>
                <select wire:model.live="selectedKabupaten"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Pilih Kabupaten --</option>
                    @foreach ($kabupatens as $kabupaten)
                        <option value="{{ $kabupaten->kode_kabupaten }}">{{ $kabupaten->nama_kabupaten }}</option>
                    @endforeach
                </select>
        </div>

        {{-- Dropdown Kecamatan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
             <select wire:model.live="selectedKecamatan"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->kode_kecamatan }}">{{ $kecamatan->nama_kecamatan }}</option>
                    @endforeach
            </select>
        </div>

        {{-- Dropdown Desa --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Desa</label>
             <select wire:model="selectedDesa"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Pilih Desa --</option>
                    @foreach ($desas as $desa)
                        <option value="{{ $desa->kode_desa }}">{{ $desa->nama_desa }}</option>
                    @endforeach
            </select>
        </div>


        {{-- Peraturan Bupati --}}
        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700">Peraturan Bupati</label>
            <textarea wire:model="peraturan_bupati" rows="3"
                class="mt-2 w-full rounded-xl border-gray-300 shadow-sm focus:ring-2 focus:ring-indigo-500"
                placeholder="Tuliskan isi peraturan bupati..."></textarea>
        </div>

        {{-- Upload Files --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">File Peraturan Bupati</label>
            <input type="file" wire:model="file_peraturan_bupati"
                class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0 file:text-sm file:font-semibold
                       file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Data Spasial Digital</label>
            <input type="file" wire:model="data_spasial_digital"
                class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0 file:text-sm file:font-semibold
                       file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        {{-- Surat Vertek --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Surat Vertek</label>
            <input type="file" wire:model="file_surat_vertek"
                class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0 file:text-sm file:font-semibold
                       file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        {{-- Surat Pengantar Provinsi --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Surat Pengantar Provinsi</label>
            <input type="file" wire:model="file_surat_pengantar_provinsi"
                class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0 file:text-sm file:font-semibold
                       file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        {{-- Actions --}}
        <div class="col-span-2 flex justify-end space-x-3 pt-6">
            <button type="button"
                class="px-4 py-2 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                Batal
            </button>
            <button type="submit"
                class="px-6 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 shadow transition">
                Simpan
            </button>
        </div>
    </form>
</div>
