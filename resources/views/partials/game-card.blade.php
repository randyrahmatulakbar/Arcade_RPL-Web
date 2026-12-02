<a href="{{ route('game.show', $g) }}"
   class="block bg-[#15181d] border border-[#2b3038] rounded-xl overflow-hidden hover:border-[#d3f86a]/50 transition">
    <div class="relative aspect-[19/10] bg-[#1b2027]">
        @if ($g->gambar_cover)
            <img src="{{ asset('storage/' . $g->gambar_cover) }}" alt="{{ $g->judul }}" class="w-full h-full object-cover">
        @endif
        <span class="absolute top-3 left-3 bg-[#0c0e11] text-[11px] px-2.5 py-1 rounded">
            {{ $g->categories->first()?->nama_kategori }}
        </span>
    </div>
    <div class="p-5">
        <h3 class="font-['Space_Grotesk'] text-2xl font-bold">{{ $g->judul }}</h3>
        <p class="text-xs text-[#a0a6af] mt-2">{{ $g->tagline }}</p>
        <div class="flex justify-between items-center mt-6 text-xs">
            <span class="text-[#a0a6af]">{{ $g->nama_kelompok }}</span>
            <span class="text-[#d3f86a] font-semibold">Mainkan →</span>
        </div>
    </div>
</a>