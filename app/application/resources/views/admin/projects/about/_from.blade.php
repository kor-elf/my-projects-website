@csrf
<x-volt.forms.input :title="__('validation.attributes.title')" name="title" type="text" :value="$content->title" required autofocus />
<x-volt.forms.textarea-wysiwyg :title="__('validation.attributes.description')" name="description" :value="$content->description" />

@canany(['create', 'update'], $content)
    <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
@endcanany
