<input class="form-control @error(\App\Helpers\Helpers::formatAttributeNameToRequestName($name)) is-invalid @enderror" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" required>
@error(\App\Helpers\Helpers::formatAttributeNameToRequestName($name))
    <span class="invalid-feedback">{{ $message }}</span>
@enderror
