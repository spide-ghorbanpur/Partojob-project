<div wire:key="id-{{$name}}" class=" {{ $class }}" x-data="{ show: true }">
    <div class="flex flex-col gap-5 form-group">
        <label for="{{ $id }}" class="flex items-center gap-3 cursor-pointer">
            <div class="flex-none text-[0]">
                <input class="hidden checkbox-input" type="{{$type}}" wire:model="{{ $name }}" wire:model.lazy="{{ $lazy }}" {{ $live ? 'wire:model.live='.$live.' ' : null }} id="{{ $id }}" value="{{ $value ?: '' }}" wire:key="{{ $id }}">
                <span class="flex justify-center items-center">
                    <x-web-pages.icons.icon name="tick" class="w-[9px] h-[9px]" stroke="5"/>
                </span>
            </div>
            @if($title)
                <div>{!! $title !!}</div>
            @endif
        </label>
    </div>
</div>
