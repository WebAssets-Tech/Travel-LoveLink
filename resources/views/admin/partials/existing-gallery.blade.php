@php
    $galleryItems = $images ?? \App\Support\GalleryHelper::normalizeList($record->{$column ?? 'gallery'} ?? null);
    $sectionLabel = $label ?? 'Existing Images';
@endphp

@if(!empty($galleryItems))
<div class="mb-3 js-existing-gallery-block">
    <label class="form-label">{{ $sectionLabel }}</label>
    <div class="row g-2 js-existing-gallery-grid">
        @foreach($galleryItems as $imgPath)
            <div class="col-6 col-sm-4 col-md-2 js-gallery-item">
                <div class="border rounded p-1 text-center bg-light h-100 d-flex flex-column justify-content-between">
                    <img src="{{ asset('storage/' . $imgPath) }}" alt="Gallery Image" class="img-thumbnail border-0 p-0 w-100" style="height: 85px; object-fit: cover;">
                    <button
                        type="button"
                        class="btn btn-danger btn-sm w-100 mt-1 js-remove-gallery-btn"
                        data-model="{{ $model }}"
                        data-id="{{ $record->id }}"
                        data-column="{{ $column ?? 'gallery' }}"
                        data-image="{{ $imgPath }}"
                    >
                        <i class="bx bx-trash-alt me-1"></i> Remove
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
