<div>
    <!-- Title -->
    <div class="text-center px-6 pt-4 pb-2">
        <h2 class="text-4xl font-semibold mb-5">Status Surat</h2>
        <p class="text-gray-600 mb-2">Nomor surat <span class="font-semibold text-gray-900">{{ $proposal ? $proposal->no_surat : 'Tidak ditemukan' }}</span></p>
    </div>

    @if ($proposal)
    <!-- Status Bar -->
    <div class="bg-[#ffcc00] text-white text-center py-2 text-sm font-semibold uppercase">
        {{ $proposal->status }}
    </div>

    <!-- Timeline -->
    <div class="relative pt-8">
        <!-- Vertical Line -->
        <div class="absolute left-4 top-12 bottom-0 w-0.5 bg-gray-300"></div>

        <!-- Timeline Items -->
        <div class="space-y-6 pl-12">
            <!-- Timeline Item -->
            @foreach ($proposal->progresses as $progress)
            <div class="relative">
                <div class="absolute -left-12 top w-9 h-9 rounded-full bg-green-600 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
                <div class="border border-gray-400 p-4 rounded-xs">
                    <div class="font-semibold">
                        <span class="mr-1">{{ $progress->bidang }}</span>
                        <span class="text-gray-500 font-normal text-sm">
                            {{ \Carbon\Carbon::parse($progress->created_at)->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <p class="mt-1">{{ $progress->progress }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="flex justify-end mt-5">
        <a href="{{ route('home') }}">
            <button type="submit" class="bg-[#ffcc00] text-white px-4 py-2 rounded-md hover:bg-yellow-500">Kembali</button>
        </a>
    </div>
</div>
