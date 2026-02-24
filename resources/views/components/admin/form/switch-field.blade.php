<div @if($ignore) wire:ignore @endif wire:key="id-{{$name}}" class=" {{ $class }}" x-data="{ show: true }">
    @error($name)
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
    <div class="switch flex">
        <input class="order-0 hidden" id="{{ $id }}" type="{{$type}}" wire:change="onChangeOnWorking" wire:model="{{$name}}">
        @if($title)
            <label class="order-2 flex gap-3 items-center" for="{{ $id }}">
                <span class="switch-btn"><span class="toggle"></span></span>
                <span class="label-text">{{ $title }} @if($nullable)
                        <span class="text-gray-subtitle">(اختیاری)</span>
                    @endif</span>
            </label>
        @endif
        @if($desc)
            <div class="order-3 text-gray-normal text-[11px] mt-1" dir="auto">{{ $desc }}</div>
        @endif
    </div>
</div>
