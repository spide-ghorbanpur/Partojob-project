@push('scripts')
    @once
        <script src="{{ asset('assets/plugins/tinymce/tinymce.js') }}"></script>
    @endonce
@endpush
<div>
    <div @if($ignore) wire:ignore @endif class="flex flex-col relative field-box {{ $class }}">

        <div class="order-1">
            <textarea id="{{$id ?: $name}}">{{ $content }}</textarea>
        </div>
        @if($title)
            <div class="text-blue-600 font-semibold mb-2">{{ $title }}</div>
        @endif
    </div>

    @error($name)
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
</div>

@push('scripts')
    <script>
        function {{$id ?: $name}}() {
            const {{$id ?: $name}} = tinymce.init({
                selector: '#{{$id ?: $name}}', // Replace this CSS selector to match the placeholder element for TinyMCE
                directionality: "rtl",
                language: "fa",
                height: '{{ $height }}',
                forced_root_block: false,
                plugins: "code table lists advlist anchor autolink autosave charmap codesample directionality emoticons image link lists media nonbreaking pagebreak searchreplace table visualblocks visualchars wordcount",
                toolbar: "paste undo redo spellcheckdialog  | blocks fontsize | bold italic underline forecolor backcolor align code | blockquote | link image | lineheight checklist bullist numlist | indent outdent | removeformat typography",
                font_family_formats: 'ایران سنس=IranSans',
                paste_as_text: true,
                paste_block_drop: true,
                paste_merge_formats: true,
                paste_tab_spaces: 2,
                smart_paste: true,
                paste_remove_styles_if_webkit: true,
                promotion: false,
                branding: false,
                setup: function (editor) {
                    editor.on('change', function (e) {
                        @this.
                        set('{{ $name }}', editor.getContent(), false);
                    });
                },
            });
        }

        window.addEventListener('initUpdate', event => {
            setTimeout({{$id ?: $name}}, 200)
        })

        document.addEventListener('DOMContentLoaded', () => {
            setTimeout({{$id ?: $name}}, 200)
        });

        Livewire.on('initSomething', () => {
            setTimeout({{$id ?: $name}}, 200)
        })

        document.addEventListener('livewire:navigated', function () {
            setTimeout({{$id ?: $name}}, 200)
        });
    </script>
@endpush
