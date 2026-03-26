<div {{ $attributes->merge(['class' => 'flex items-center gap-4']) }}>
    <img src="{{ asset('logo/logo-fee-2.jpg') }}" alt="Logo 2" class="h-16 w-auto object-contain">
    <div class="h-10 w-px bg-gray-200"></div> {{-- Séparateur subtil --}}
    <div class="flex items-center gap-3">
        <img src="{{ asset('logo/logo-fee.jpg') }}" alt="UGLC Logo" class="h-16 w-auto object-contain">
        <div class="flex flex-col">
            <span class="text-xl font-black text-primary tracking-tighter uppercase leading-none">UGLC</span>
            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest leading-none mt-1">Événements</span>
        </div>
    </div>
</div>
