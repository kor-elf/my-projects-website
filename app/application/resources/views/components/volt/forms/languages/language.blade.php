<td>
    @if(isset($lang['id']))
        <input type="hidden" name="{{ $name . '[items][' .$index . '][id]' }}" value="{{ $lang['id'] }}">
    @endif
    @include('components.volt.forms.languages.input', [
        'value' => $lang['title'],
        'name'  => $name . '[items][' .$index . '][title]',
        'type'  => 'text',
    ])
</td>
<td>
    @include('components.volt.forms.languages.input', [
        'value' => $lang['code'],
        'name'  => $name . '[items][' . $index . '][code]',
        'type'  => 'text',
    ])
</td>
<td>
    @include('components.volt.forms.languages.input', [
        'value' => $lang['sort'],
        'name'  => $name . '[items][' . $index . '][sort]',
        'type'  => 'number',
    ])
</td>
<td class="align-middle">
    @include('components.volt.forms.languages.radio', [
        'value'   => $index,
        'checked' => $lang['is_default'],
        'name'    => $name . '[default]',
    ])
</td>
<td>
    <button class="btn btn-danger delete" type="button">X</button>
</td>
