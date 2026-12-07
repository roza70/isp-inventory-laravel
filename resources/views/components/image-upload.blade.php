@props(['currentUrl' => null, 'removable' => false, 'label' => 'Product image'])
<div class="col-12">
    <label for="image" class="form-label fw-semibold">{{ $label }}</label>
    <div class="d-flex flex-wrap align-items-center gap-3">
        <img id="image-preview" src="{{ $currentUrl ?? asset('images/device-placeholder.svg') }}" alt="Image preview" class="device-image-preview">
        <div class="flex-grow-1">
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
            <small class="text-muted d-block mt-1">JPG, PNG, or WebP. Maximum 5 MB.</small>
            @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @if($removable && $currentUrl)
                <label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_image" value="1"><span class="form-check-label">Remove individual image and use product image</span></label>
            @endif
        </div>
    </div>
</div>
<script>
document.getElementById('image')?.addEventListener('change', function (event) {
    const file = event.target.files?.[0];
    if (file) document.getElementById('image-preview').src = URL.createObjectURL(file);
});
</script>
