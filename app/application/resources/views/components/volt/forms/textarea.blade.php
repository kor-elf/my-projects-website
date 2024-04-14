<div class="mb-3">
    <label for="form-textarea-{{ $requestName }}">{{ $title }}</label>
    <textarea class="form-control @error($requestName) is-invalid @enderror" name="{{ $name }}" id="form-textarea-{{ $requestName }}" rows="3">{{ $value }}</textarea>
    @error($requestName)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
