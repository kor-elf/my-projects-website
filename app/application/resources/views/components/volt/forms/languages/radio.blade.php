<input class="form-check-input @error(\App\Helpers\Helpers::formatAttributeNameToRequestName($name)) is-invalid @enderror" type="radio" @checked($checked) name="{{ $name }}" value="{{ $value }}">
@error(\App\Helpers\Helpers::formatAttributeNameToRequestName($name))
    <span class="invalid-feedback">{{ $message }}</span>
@enderror
