<select class="form-select @error(\App\Helpers\Helpers::formatAttributeNameToRequestName($name)) is-invalid @enderror" name="{{ $name }}">
    <option value=""></option>
    @foreach(\App\Enums\Lang::cases() as $lang)
        <option @if($lang->value === $value) selected @endif value="{{ $lang->value }}">{{ $lang->getTitle() }}</option>
    @endforeach
</select>
@error(\App\Helpers\Helpers::formatAttributeNameToRequestName($name))
    <span class="invalid-feedback">{{ $message }}</span>
@enderror
