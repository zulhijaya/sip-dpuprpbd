<div>

    <!-- Title -->
    {{-- <div class="flex items-center justify-center space-y-2">
        <img src="https://papuabaratdayaprov.go.id/assets/source/Logo_Papua_Barat_Daya.png" alt="Logo" class="h-20">
        <img src="https://optika.id/wp-content/uploads/202405/logopupr.png" alt="Logo" class="h-26">
    </div> --}}
    <div class="flex justify-center mb-2">
        <img src="https://papuabaratdayaprov.go.id/assets/source/Logo_Papua_Barat_Daya.png" alt="Logo" class="h-56">
    </div>
    {{-- <div class="flex justify-center">
        <img src="https://optika.id/wp-content/uploads/202405/logopupr.png" alt="Logo" class="h-1">
    </div> --}}
    <div class="text-center px-6 pt-4 pb-2">
        <h2 class="text-4xl font-semibold mb-5 ">Sistem Infomasi Persuratan</h2>
    </div>
    <form wire:submit="search">
        <div class="mt-5">
            <label for="" class="inline-block font-medium mb-1.5">Nomor Surat</label>
            <div class="flex items-center justify-center space-x-2">
                <input type="text" placeholder="Masukkan nomor surat Anda" class="w-full py-2 px-4 border border-gray-300 focus:border-[#f2c750] focus:ring-1 focus:ring-[#f2c750] rounded-md focus:outline focus:outline-[#f2c750]" wire:model="nomor_surat">
                <button type="submit" class="bg-[#ffcc00] text-white px-4 py-2 rounded-md hover:bg-yellow-500">Cari</button>
            </div>
        </div>
        <div>@error('nomor_surat') <span class="text-sm text-red-500 mt-2">{{ $message }}</span> @enderror </div>
    </form>

    </div>
</div>
