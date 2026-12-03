@props(['status'])

@php
    $map = [
        // courses
        'draft' => ['Draft', 'badge', ''],
        'pending_review' => ['Pending review', 'badge-warning', ''],
        'pending' => ['Pending', 'badge-warning', ''],
        'published' => ['Published', 'badge-success', ''],
        'open' => ['Open', 'badge-success', ''],
        'active' => ['Active', 'badge-success', ''],
        'completed' => ['Completed', 'badge-info', ''],
        'hired' => ['Hired', 'badge-success', ''],
        'shortlisted' => ['Shortlisted', 'badge-brand', ''],
        'reviewing' => ['Reviewing', 'badge-info', ''],
        'paid' => ['Paid', 'badge-success', ''],
        'closed' => ['Closed', 'badge-danger', ''],
        'rejected' => ['Rejected', 'badge-danger', ''],
        'failed' => ['Failed', 'badge-danger', ''],
        'revoked' => ['Revoked', 'badge-danger', ''],
        'refunded' => ['Refunded', 'badge-warning', ''],
        'archived' => ['Archived', 'badge', ''],
        'in_progress' => ['In progress', 'badge-info', ''],
    ];
    [$label, $class] = $map[$status] ?? [ucwords(str_replace('_', ' ', $status)), 'badge'];
@endphp

<span class="badge {{ $class }}"><span class="dot"></span> {{ $label }}</span>