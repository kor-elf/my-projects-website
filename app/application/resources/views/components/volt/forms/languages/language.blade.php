<td>
    @if(isset($lang['id']))
        <input type="hidden" name="{{ $name . '[items][' .$index . '][id]' }}" value="{{ $lang['id'] }}">
    @endif
    @include('components.volt.forms.languages.input', [
        'value'    => $lang['title'],
        'name'     => $name . '[items][' .$index . '][title]',
        'type'     => 'text',
        'required' => true,
    ])
</td>
<td>
    @include('components.volt.forms.languages.input', [
        'value'    => $lang['code'],
        'name'     => $name . '[items][' . $index . '][code]',
        'type'     => 'text',
        'required' => true,
    ])
</td>
<td>
    @include('components.volt.forms.languages.input', [
        'value'    => $lang['sort'],
        'name'     => $name . '[items][' . $index . '][sort]',
        'type'     => 'number',
        'required' => true,
    ])
</td>
<td>
    @include('components.volt.forms.languages.input', [
        'value'    => $lang['iso_code'] ?? null,
        'name'     => $name . '[items][' . $index . '][iso_code]',
        'type'     => 'text',
        'required' => false,
    ])
</td>
<td>
    @include('components.volt.forms.languages.system_lang', [
        'value' => $lang['system_lang'] ?? null,
        'name'  => $name . '[items][' . $index . '][system_lang]',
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
