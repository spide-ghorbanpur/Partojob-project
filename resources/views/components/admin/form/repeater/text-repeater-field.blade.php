<div class="flex flex-col relative field-box {{ $class }}">
    @if($title)
        <label for="{{$name}}">{{$title}}</label>
    @endif

    @if($slot)
        <div class="hidden" id="content-element-{{$id}}">
            {!! $slot !!}
        </div>
        <div class="repeater-field" wire:ignore>
            <div id="container-{{$id}}">
                <div id="clone-element-{{$id}}">
                </div>
            </div>
        </div>
    @endif

    <div id="repeater-action-{{$id}}" class="flex justify-end">
        <div class="add border border-blue-primary inline-block text-blue-primary lg:text-[14px] font-normal rounded-[7px] p-2 px-6 cursor-pointer">{{ $addButtonLabel ?:'افزودن مورد'}}</div>
    </div>

    @error($name)
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div>@enderror

    <script>
        function repeater{{$id ?: $name}}() {
            const container = document.querySelector("#container-{{$id}}");
            const addElement = document.querySelector("#repeater-action-{{$id}} .add")
            let i = 0;

            function cloneElement() {
                const formHtml = '<div class="border-b mb-5 pb-5 flex items-end gap-2" id="repeat-item-{{$id ?: $name}}-' + i + '"> <span class="w-full">' + document.getElementById('content-element-{{$id}}').children[0].outerHTML + '</span> <span id="remove" class="remove-item" onclick="remove_element_{{$id ?: $name}}(' + i + ')">-</span> </div class="border-b mb-5 pb-5 flex items-end gap-2" id="repeat-item-{{$id ?: $name}}-' + i + '"><div>';
                container.innerHTML += formHtml;
                const el = document.getElementById('repeat-item-{{$id ?: $name}}-' + i);
                let getElement = el.querySelectorAll('[type]')
                for (let item = 0; item < getElement.length; item++) {
                    getElement[item].setAttribute('wire:model', '{{$name}}.' + i + '.' + getElement[item].getAttribute('wire:model'))
                }
                i++
            }

            cloneElement()

            addElement.addEventListener("click", cloneElement)

            @forelse($hasCurrentData as $item)
            cloneElement()
            @empty
            @endforelse
        }

        function remove_element_{{$id ?: $name}}(i) {
            let item = document.getElementById("repeat-item-{{$id ?: $name}}-" + i).remove();
            @this.
            deleteItem('{{$id}}', i, true);
        }


        setTimeout(repeater{{$id ?: $name}}, 1)
        window.addEventListener('initUpdate', event => {
            repeater{{$id ?: $name}}
        })
        //
        // document.addEventListener('DOMContentLoaded', () => {
        {{--    setTimeout(repeater{{$id ?: $name}}, 1)--}}
        // });
        //
        // Livewire.on('initSomething', () => {
        {{--    setTimeout(repeater{{$id ?: $name}}, 1)--}}
        // })
        //
        // document.addEventListener('livewire:navigated', function () {
        {{--    setTimeout(repeater{{$id ?: $name}}, 100)--}}
        // });
    </script>
</div>
