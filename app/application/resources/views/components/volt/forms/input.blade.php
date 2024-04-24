<div class="mb-4">
    @if(!empty($title) || !empty($example))
        <label for="form-input-{{ $requestName }}">{{ $title }}
            @if(!empty($example))
                <span class="label__example">({{ __('example:') }} {!! $example !!})</span>
            @endif
        </label>
    @endif
    <input id="form-input-{{ $requestName }}" class="form-control @error($requestName) is-invalid @enderror" name="{{ $name }}" type="{{ $type }}" @if($type !== 'password') value="{{ $value }}" @endif {{ $attributes }}>
    @error($requestName)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
