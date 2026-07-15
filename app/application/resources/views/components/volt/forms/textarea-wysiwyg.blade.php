@php
    $tinyId = \Illuminate\Support\Str::random(7);
    $tinyId = 'form-textarea-wysiwyg-' . $tinyId;

    $images = [];
    $files  = [];
    /** @var \App\Dto\View\Volt\Form\WysiwygStorageUpload | null $storageUpload */
    if ($storageUpload !== null) {
        $storages = old($storageUpload->getRequestInputName(), []);
        $images = $storages['content_images'] ?? [];
    }
@endphp
<div class="mb-3">
    <label for="{{ $tinyId }}">{{ $title }}</label>
    <textarea class="form-control {{ $attributes->get('class') }} textarea-tinymce @error($requestName) is-invalid @enderror" name="{{ $name }}" id="{{ $tinyId }}" style="height: 600px;">{{ $value }}</textarea>
    @foreach($images as $image)
        @continue( empty($image['file']) )
        <input type="hidden" value="{{ $image['file'] }}" name="{{ $storageUpload->getInputName() }}[content_images][][file]';">
    @endforeach
    @error($requestName)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
@include('admin._scripts._tinymce')
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if($storageUpload !== null)
                const textarea = document.querySelector('#{{ $tinyId }}');
                if (!textarea) {
                    return;
                }

                const storageImageType = '{{ \App\Enums\StorageType::ContentImages->value }}';
                const morph = '{{ $storageUpload->getMorph()->value }}';
                const storageInputName = '{{ $storageUpload->getInputName() }}';

                const imageUpload = (blobInfo, progress) => new Promise((resolve, reject) => {
                    const xhr = new XMLHttpRequest();
                    xhr.withCredentials = false;
                    xhr.open('POST', '{{ route('storage.image_upload_and_resize') }}');

                    xhr.upload.onprogress = (e) => {
                        progress(e.loaded / e.total * 100);
                    };

                    xhr.onload = () => {
                        if (xhr.status === 422) {
                            const json = JSON.parse(xhr.responseText);
                            let error = 'Error:<br><br>';
                            for (let key of Object.keys(json.errors)) {
                                error += json.errors[key] + '<br><br>';
                            }
                            reject(error);
                            return;
                        }

                        if (xhr.status === 403) {
                            reject({ message: 'HTTP Error: ' + xhr.status, remove: true });
                            return;
                        }

                        if (xhr.status < 200 || xhr.status >= 300) {
                            reject('HTTP Error: ' + xhr.status);
                            return;
                        }

                        const json = JSON.parse(xhr.responseText);

                        if (!json || typeof json.url != 'string') {
                            reject('Invalid JSON: ' + xhr.responseText);
                            return;
                        }

                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = storageInputName + '[content_images][][file]';
                        input.value = json.id;

                        textarea.after(input);

                        resolve(json.url);
                    };

                    xhr.onerror = () => {
                        reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
                    };

                    const formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                    formData.append('storage_type', storageImageType);
                    formData.append('morph', morph);

                    xhr.send(formData);
                });
            @endif

            tinymce.PluginManager.add('translateNo', (editor) => {
                const ATTR = 'translate';
                const VALUE = 'no';

                const isTranslateNo = (node) =>
                    node && node.nodeType === 1 && node.getAttribute(ATTR) === VALUE;

                const toggleTranslateNo = () => {
                    const selectedNode = editor.selection.getNode();

                    if (isTranslateNo(selectedNode)) {
                        // Remove translate="no", expand span
                        if (selectedNode.tagName === 'SPAN') {
                            editor.dom.remove(selectedNode, true); // true = сохранить детей
                        } else {
                            editor.dom.setAttrib(selectedNode, ATTR, null);
                        }
                        return;
                    }

                    // If inside translate="no", remove the mark
                    const wrapper = editor.dom.getParent(selectedNode, `[${ATTR}="${VALUE}"]`);
                    if (wrapper) {
                        if (wrapper.tagName === 'SPAN') {
                            editor.dom.remove(wrapper, true);
                        } else {
                            editor.dom.setAttrib(wrapper, ATTR, null);
                        }
                        return;
                    }

                    // Otherwise, wrap the selection
                    editor.formatter.register('translateNo', {
                        inline: 'span',
                        attributes: { [ATTR]: VALUE },
                        remove: 'all'
                    });
                    editor.formatter.apply('translateNo');
                };

                editor.ui.registry.addToggleButton('translateNo', {
                    icon: 'translate',
                    tooltip: '{{ __('editor.Do not translate') }}',
                    onAction: toggleTranslateNo,
                    onSetup: (api) => {
                        const setActive = () => {
                            const node = editor.selection.getNode();
                            api.setActive(
                                isTranslateNo(node) ||
                                !!editor.dom.getParent(node, `[${ATTR}="${VALUE}"]`)
                            );
                        };
                        editor.on('NodeChange', setActive);
                        return () => editor.off('NodeChange', setActive);
                    }
                });

                editor.ui.registry.addMenuItem('translateNo', {
                    text: '{{ __('editor.Mark as not to translate') }}',
                    icon: 'translate',
                    onAction: toggleTranslateNo
                });
            });

            tinymce.init({
                content_style: `
                    span[translate="no"] {
                      background: rgba(255, 215, 0, 0.35);
                      outline: 1px dashed #e0a800;
                      position: relative;
                    }
                    span[translate="no"]:hover::before {
                        position: absolute;
                        content: "{{ __('editor.Do not translate') }}";
                        left: 0;
                        bottom: 100%;
                        background: #e0a800;
                        white-space: nowrap;
                        padding: 0.25rem;
                        border: 1px solid #ddd;
                    }
              `,
                selector: '#{{ $tinyId }}',
                @if(in_array(app()->getLocale(), ['ru'], true))
                    language: '{{ app()->getLocale() }}',
                @endif
                license_key: '{{ $tinymceLicenseKey }}',
                plugins: 'advlist code emoticons link lists table codesample media my-image translateNo',
                toolbar: 'bold italic | bullist numlist | link image emoticons media codesample translateNo',
                referrer_policy: 'origin',
                @if($storageUpload !== null)
                    images_upload_handler: imageUpload,
                @endif
                relative_urls: false,
                convert_urls: false,
                codesample_global_prismjs: true,
                codesample_languages: [
                    {text: 'HTML/XML', value: 'markup'},
                    {text: 'JavaScript', value: 'javascript'},
                    {text: 'Bash', value: 'bash'},
                    {text: 'SH', value: 'sh'},
                    {text: 'Shell', value: 'shell'},
                    {text: 'CSS', value: 'css'},
                    {text: 'PHP', value: 'php'},
                    {text: 'Ruby', value: 'ruby'},
                    {text: 'Python', value: 'python'},
                    {text: 'Java', value: 'java'},
                    {text: 'C', value: 'c'},
                    {text: 'C#', value: 'csharp'},
                    {text: 'C++', value: 'cpp'},
                    {text: 'Go', value: 'go'},
                    {text: 'Nginx', value: 'nginx'},
                    {text: 'Docker', value: 'docker'},
                    {text: 'YAML', value: 'yaml'},
                    {text: 'TOML', value: 'toml'},
                    {text: 'Json', value: 'json'},
                    {text: "Treeview", value: "treeview"},
                    {text: "Diff", value: "diff"},
                ],
            });
        });
    </script>
@endpush
