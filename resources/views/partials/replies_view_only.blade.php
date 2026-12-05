<!-- عرض الردود (للإطلاع فقط) -->
@if ($document->replies->isNotEmpty())
    <div class="card mt-4 shadow-sm d-print-none">
        <div class="card-header bg-light">
            <h5 class="mb-0">💬 الردود</h5>
        </div>
        <div class="card-body">
            @foreach ($document->replies as $reply)
                <div class="border-bottom pb-3 mb-3">
                    <p>
                        <strong>{{ $reply->user->profile?->official_name ?? $reply->user->name }}</strong>
                        <small class="text-muted">({{ $reply->created_at->format('Y-m-d H:i') }})</small>
                    </p>
                    <div style="text-align: right; line-height: 1.8; font-size: 16px; direction: rtl;">
                        {!! nl2br(e($reply->content)) !!}
                    </div>

                    <!-- مرفقات الرد -->
                    @if ($reply->attachments->count() > 0)
                        <div class="mt-3 p-3 bg-light border rounded">
                            <h6 class="mb-2"><i class="fas fa-paperclip me-2"></i>مرفقات الرد:</h6>
                            <div class="row g-2">
                                @foreach ($reply->attachments as $attachment)
                                    @php
                                        $extension = pathinfo($attachment->original_name, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp
                                    <div class="col-12 col-md-6">
                                        <div class="d-flex align-items-center p-2 border rounded bg-white">
                                            @if ($isImage)
                                                <img src="{{ \App\Support\PublicStorage::url($attachment->file_path) }}" class="me-2" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;" alt="مرفق">
                                            @else
                                                <i class="fas fa-file-alt fa-2x text-secondary me-2"></i>
                                            @endif
                                            <div class="flex-grow-1">
                                                <div class="text-truncate">{{ $attachment->original_name }}</div>
                                                <small class="text-muted">{{ number_format($attachment->size / 1024, 1) }} KB</small>
                                            </div>
                                            <a href="{{ \App\Support\PublicStorage::url($attachment->file_path) }}" class="btn btn-sm btn-outline-success" target="_blank">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('attachment.download', $attachment->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif