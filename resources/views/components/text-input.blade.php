@props(['disabled' => false, 'type' => 'text'])

{{-- Menggunakan div sebagai wrapper (jika ada di versi Breeze Anda)
     dan meneruskan atribut ke elemen input di dalamnya.
     Jika Anda tidak memiliki div wrapper di file lokal Anda,
     cukup pastikan atribut x-model diteruskan ke input. --}}
<input
    type="{{ $type }}"
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) !!}
>
