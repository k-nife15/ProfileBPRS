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

<div class="mt-7 flex flex-wrap gap-2" role="navigation" aria-label="Sub-menu Profil">
    @foreach ($profileTabs as $tab)
        @php $isActive = request()->routeIs($tab['route']); @endphp
        <a href="{{ route($tab['route']) }}"
           @if($isActive) aria-current="page" @endif
           class="inline-flex h-10 items-center rounded-full px-4 text-xs font-semibold transition {{ $isActive ? 'bg-white text-brand-navy shadow-soft' : 'bg-white/12 text-white ring-1 ring-white/15 hover:bg-white/22' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
