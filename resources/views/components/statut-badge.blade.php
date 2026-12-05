@props(['statut'])

<span @class([
    'px-2 py-1 text-xs font-semibold rounded-full',
    'bg-yellow-100 text-yellow-700' => $statut === 'en_attente',
    'bg-green-100 text-green-700' => $statut === 'validee',
    'bg-red-100 text-red-700' => $statut === 'rejetee',
])>
    {{ ucfirst(str_replace('_', ' ', $statut)) }}
</span>