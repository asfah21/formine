@props([
    'id'    => '',
    'title' => '',
    'type'  => 'form', // tipe default section: form | sop | ik | jsa
    'badge' => null,   // override warna section (opsional)
    'label' => null,   // override label section (opsional)
    'items' => [],
])

@php
    // Satu-satunya tempat mengatur warna & label tiap tipe.
    // Item/section cukup menyebut 'type', sisanya otomatis terisi.
    $typeMap = [
        'form' => ['badge' => 'bg-gray-500',   'label' => 'FORM'],
        'sop'  => ['badge' => 'bg-green-500',  'label' => 'SOP'],
        'ik'   => ['badge' => 'bg-orange-500', 'label' => 'IK'],
        'jsa'  => ['badge' => 'bg-blue-500',   'label' => 'JSA'],
    ];
    $resolve = fn ($t) => $typeMap[$t] ?? $typeMap['form'];

    // Gaya default untuk section (bisa di-override lewat prop $badge/$label)
    $sec = $resolve($type);
    $secBadge = $badge ?? $sec['badge'];
    $secLabel = $label ?? $sec['label'];
@endphp

<div class="dropdown-section">
    {{-- Header dropdown: gaya divider sederhana (teks + garis) + chevron, klik untuk membuka/menutup --}}
    <button type="button"
        class="dropdown-toggle group w-full flex items-center my-4 py-1.5 text-left cursor-pointer select-none"
        data-panel="{{ $id }}-panel" aria-expanded="false" aria-controls="{{ $id }}-panel">
        <span class="text-gray-700 dark:text-gray-300 font-medium mr-3 group-hover:text-gray-900 dark:group-hover:text-gray-100">{{ $title }}</span>
        <hr class="flex-grow border-t border-gray-300 dark:border-gray-600">
        <svg class="dropdown-chevron ml-3 h-5 w-5 shrink-0 text-gray-400 dark:text-gray-500 transition-transform duration-300 motion-reduce:transition-none group-hover:text-gray-600 dark:group-hover:text-gray-300"
            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
        </svg>
    </button>

    {{-- Isi dropdown (tersembunyi secara default) --}}
    <div id="{{ $id }}-panel" class="dropdown-panel hidden">
        <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 my-4">
            @foreach ($items as $item)
                @php
                    // Item bertipe campuran (punya 'type') pakai gaya typenya sendiri;
                    // item tanpa 'type' mewarisi gaya section.
                    if (isset($item['type'])) {
                        $st = $resolve($item['type']);
                        $itemBadge = $item['badge'] ?? $st['badge'];
                        $itemLabel = $item['label'] ?? $st['label'];
                    } else {
                        $itemBadge = $item['badge'] ?? $secBadge;
                        $itemLabel = $item['label'] ?? $secLabel;
                    }
                @endphp
                <a href="{{ $item['link'] }}"
                    class="group flex items-center gap-3 rounded-lg border border-gray-200 bg-white px-3.5 py-3 transition-colors
                        hover:border-gray-300 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800
                        dark:hover:border-gray-600 dark:hover:bg-gray-700">

                    {{-- Ikon seragam untuk semua item (mengikuti ikon SOP / dokumen) --}}
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-gray-100 text-gray-700
                            dark:bg-gray-700 dark:text-gray-200">
                        <svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"
                                stroke="currentColor" stroke-width="1.5" fill="none" stroke-linejoin="round" />
                            <path d="M14 3v5h5M9 13h6M9 17h4" stroke="currentColor" stroke-width="1.5" fill="none"
                                stroke-linecap="round" />
                        </svg>
                    </span>

                    {{-- min-w-0 + flex-1: teks boleh wrap, badge tetap punya ruang sendiri --}}
                    <span class="min-w-0 flex-1 text-sm font-medium leading-snug text-gray-900 dark:text-white">
                        {{ $item['name'] }}
                    </span>

                    <span
                        class="inline-flex shrink-0 items-center rounded-full {{ $itemBadge }} px-2 py-0.5 text-[0.6rem]
                            font-bold tracking-wide text-white">
                        {{ $itemLabel }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</div>
