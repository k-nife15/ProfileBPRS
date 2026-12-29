@php
    $profileTabs = [
        ['label' => 'Profil Utama', 'route' => 'profile'],
        ['label' => 'Visi & Misi', 'route' => 'profile.vision'],
        ['label' => 'Penghargaan', 'route' => 'profile.awards'],
        ['label' => 'Struktur Organisasi', 'route' => 'profile.structure'],
        ['label' => 'Laporan Keuangan', 'route' => 'profile.reports'],
        ['label' => 'Internship', 'route' => 'profile.internship'],
    ];
@endphp

<div class="no-scrollbar -mx-4 mt-6 flex gap-2 overflow-x-auto px-4 pb-1 whitespace-nowrap sm:mx-0 sm:mt-7 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0" role="navigation" aria-label="Sub-menu Profil">
    @foreach ($profileTabs as $tab)
        @php $isActive = request()->routeIs($tab['route']); @endphp
        <a href="{{ route($tab['route']) }}"
           @if($isActive) aria-current="page" @endif
           class="inline-flex h-9 shrink-0 items-center rounded-full px-4 text-xs font-semibold transition sm:h-10 {{ $isActive ? 'bg-white text-brand-navy shadow-soft' : 'bg-white/12 text-white ring-1 ring-white/15 hover:bg-white/22' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
