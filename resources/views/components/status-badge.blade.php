@php
    $display = match ($status) {
        'On Progress' => 'In Progress',
        'Completed'   => 'Completed',
        'Rejected'    => 'Rejected',
        'Done'        => 'Done',
        default       => $status,
    };
    $classes = match ($status) {
        'Pending'     => 'bg-yellow-100 text-yellow-800',
        'In Progress' => 'bg-blue-100 text-blue-800',
        'On Progress' => 'bg-blue-100 text-blue-800',
        'Completed', 'Done' => 'bg-green-100 text-green-800',
        'Rejected', 'Cancelled' => 'bg-red-100 text-red-800',
        default       => 'bg-gray-100 text-gray-800',
    };
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classes }}">
    {{ $display }}
</span>
