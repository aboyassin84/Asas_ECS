<!-- عرض المرفقات -->
@if ($document->attachments->count() > 0)
    <div class="card mt-4 shadow-sm border-0 attachments-section d-print-none">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="fas fa-paperclip me-2"></i>المرفقات
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach ($document->attachments as $attachment)
                    @php
                        $extension = pathinfo($attachment->original_name, PATHINFO_EXTENSION);
                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="border p-3 rounded bg-light text-center">
                            @if ($isImage)
                                <img src="{{ \App\Support\PublicStorage::url($attachment->file_path) }}" class="img-fluid rounded mb-2" style="max-height: 150px; object-fit: cover;" alt="{{ $attachment->original_name }}">
                            @else
                                <div class="mb-2">
                                    <i class="fas fa-file-alt fa-3x text-secondary"></i>
                                </div>
                            @endif
                            <h6 class="mb-1">{{ Str::limit($attachment->original_name, 25) }}</h6>
                            <small class="text-muted">{{ number_format($attachment->size / 1024, 1) }} KB</small>
                            <div class="d-flex justify-content-center gap-2 mt-2">
                                <a href="{{ \App\Support\PublicStorage::url($attachment->file_path) }}" class="btn btn-sm btn-outline-success" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('attachment.download', $attachment->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif