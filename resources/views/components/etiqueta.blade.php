@props(['status'])

@php
    $cores = [
        'pendente' => 'bg-yellow-100 text-yellow-800',
        'em andamento' => 'bg-blue-100 text-blue-800',
        'concluída' => 'bg-green-100 text-green-800',
    ];
@endphp

<span class="px-3 py-1 rounded-full text-sm whitespace-nowrap {{ $cores[$status] ?? 'bg-gray-100 text-gray-800' }}">{{ $status }}</span>
