@if(($completion['percent'] ?? 100) < 100)
    <div class="bg-black text-white rounded-2xl p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex-1 min-w-[220px]">
            <p class="font-bold">Lengkapi profil Anda</p>
            <p class="text-xs text-white/70 mt-1">Belum diisi: {{ implode(', ', $completion['missing']) }}. Alamat tersimpan membuat checkout berikutnya jauh lebih cepat.</p>
            <div class="h-1.5 bg-white/20 rounded-full overflow-hidden mt-3 max-w-xs"><div class="h-full bg-white" style="width: {{ $completion['percent'] }}%"></div></div>
        </div>
        <span class="text-2xl font-black tracking-tighter">{{ $completion['percent'] }}%</span>
    </div>
@endif
