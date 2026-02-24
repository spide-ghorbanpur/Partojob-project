<div wire:key="id-{{$name}}" class=" {{ $class }}">
    <div class="flex flex-col relative">
        @error($name)
        <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
        <textarea id="{{ $name }}" wire:model="{{ $name }}" type="text" class="order-1" rows="{{ $rows }}" placeholder="{{$placeholder}}" style="border-radius:5px;margin-top:5px;border: 2px solid #eee;"></textarea>
        @if($title)
            <label for="{{ $name }}">{{ $title }} @if($nullable) <span class="text-gray-subtitle">(اختیاری)</span> @endif</label>
        @endif
    </div>
</div>
