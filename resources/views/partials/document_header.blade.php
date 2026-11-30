<!-- العنوان والمستلمون -->
<div class="card shadow-sm mb-4 border-0">
    <div class="card-body text-center py-4">
        <h5 class="text-primary fw-bold mb-3">{{ $document->title }}</h5>
        <p class="text-muted mb-0">
            <strong>إلى:</strong>
            @php
                $recipientIds = array_map('intval', $document->recipient_ids ?? []);
                $recipients = \App\Models\User::with('profile')
                    ->whereIn('id', $recipientIds)
                    ->get()
                    ->map(function ($user) {
                        return $user->profile?->official_name ?? $user->name;
                    })
                    ->implode('، ');
            @endphp
            {{ $recipients ?: 'جهة معينة' }}
        </p>
    </div>
</div>

<!-- قسم CC -->
@if($document->cc_recipients && count($document->cc_recipients) > 0)
<div class="card shadow-sm mb-4 border-0 d-print-none">
    <div class="card-body py-3">
        <h6 class="text-info mb-2">
            <i class="fas fa-copy me-2"></i>نسخ للإطلاع (CC)
        </h6>
        @foreach($document->cc_recipients as $ccUserId)
            @php
                $user = \App\Models\User::with('profile')->find($ccUserId);
                if (!$user) continue;
                $name = $user->profile?->official_name ?? $user->name;
                $job = $user->profile?->job_title ?? '';
            @endphp
            <div class="mb-1">
                {{ $name }}@if($job) — {{ $job }}@endif
            </div>
        @endforeach
    </div>
</div>
@endif