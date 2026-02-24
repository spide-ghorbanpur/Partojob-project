<div class="flex flex-col relative field-box {{ $class }}">
    @error($name)
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
    <select class="order-1" wire:model="{{$name}}">
        {{ $slot }}
    </select>
    @if($title)
        <label for="{{$name}}">انتخاب سر دسته</label>
    @endif
</div>
