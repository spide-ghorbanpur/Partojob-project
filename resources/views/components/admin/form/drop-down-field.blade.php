@push('head')
    @once
        <link href="{{ asset('assets/plugins/choices/choices.min.css') }}" rel="stylesheet"/>
        <script src="{{ asset('assets/plugins/choices/choices.min.js') }}" defer></script>
    @endonce
@endpush

<div class="flex flex-col relative field-box {{ $multiple ? 'multiple-choice' : '' }} {{ $class }}">

    @error($name)
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
    @error($name.'.value')
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
    <div class="relative order-1 flex flex-col" @if($ignore) wire:ignore @endif>
        <select @if($onChangeAction) wire:change="{{ $onChangeAction }}" name="{{ $multiple ? $name . '[]' : $name }}" @endif wire:model="{{$name}}" type="select" id="{{$id ?: $name}}" dir="rtl" {{ $multiple ? 'multiple="multiple"' : '' }}>
            @if($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            {{ $slot }}
        </select>
        <div class="arrow w-[10px] h-[10px] absolute left-3 z-[1]">
            <x-admin.icons.icon name="arrow-down" class="w-[10px] h-[10px] stroke-[#CBCBCB]"/>
        </div>
        @if($title)
            <label class="order-0" for="{{$id}}">{{ $title }} @if($nullable)
                    <span class="text-gray-subtitle">(اختیاری)</span>
                @endif</label>
        @endif
    </div>

    @push('scripts')
        <script>
            function {{$id ?: $name}}() {
                const {{$id ?: $name}} = new Choices('#{{$id ?: $name}}', {
                    noResultsText: 'گزینه ای وجود ندارد',
                    noChoicesText: 'گزینه ای یافت نشد',
                    searchEnabled: {{ $searchable }},
                    searchPlaceholderValue: 'جستجو...',
                    searchFloor: 2,
                    place: 'گزینه ای یافت نشد',
                    itemSelectText: '',
                    placeholder: true,
                    renderSelectedChoices: 'auto',
                    placeholderValue: 'یک گزینه را انتخاب نمایید',
                    shouldSort: false,
                    {{ $multiple ? 'removeItemButton: true,' : '' }}
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    maxItemCount: {{$maxItemCount}},
                    maxItemText: (maxItemCount) => {
                        return `حداکثر ${maxItemCount} مورد را می توانید انتخاب کنید.`;
                    },
                });

                @if($multiple)

                document.getElementById('{{$id ?: $name}}').addEventListener('change', (e) => {
                    const selectedValues = {{$id ?: $name}}.getValue(true);
                    if (selectedValues.length) {
                        @this.
                        set('{{ $name }}', selectedValues, false);
                    }
                });

                @endif
            }

            window.addEventListener('initUpdate', event => {
                setTimeout({{$id ?: $name}}, 1)
            })

            document.addEventListener('DOMContentLoaded', () => {
                setTimeout({{$id ?: $name}}, 1)
            });

            Livewire.on('initSomething', () => {
                setTimeout({{$id ?: $name}}, 1)
            })

            document.addEventListener('livewire:navigated', function () {
                setTimeout({{$id ?: $name}}, 1)
            });

        </script>
    @endpush
</div>
