@props(['label' => 'Upload File', 'name', 'preview' => null, 'error' => ''])

<div x-data="fileUpload('{{ $preview }}')" class="mb-3">
  <label class="form-label">{{ $label }}</label>

  <div class="d-flex align-items-start gap-4">
    <div x-show="previewUrl" class="flex-shrink-0">
      <img :src="previewUrl" alt="Preview" class="d-block rounded" height="100" width="100"
        style="object-fit: cover;">
    </div>

    <div class="flex-grow-1">
      <input type="file" name="{{ $name }}" @change="handleFileChange" {!! $attributes->merge(['class' => 'form-control ' . ($error ? 'is-invalid' : '')]) !!}
        accept="image/*">
      <div class="form-text">Allowed types: png, jpg, jpeg. Max size: 2MB</div>
      @if ($error)
        <div class="invalid-feedback d-block">
          {{ $error }}
        </div>
      @endif
    </div>
  </div>
</div>

<script>
  document.addEventListener('alpine:init', () => {
    Alpine.data('fileUpload', (initialPreview) => ({
      previewUrl: initialPreview,
      handleFileChange(event) {
        const file = event.target.files[0];
        if (file) {
          this.previewUrl = URL.createObjectURL(file);
        }
      }
    }));
  });
</script>
