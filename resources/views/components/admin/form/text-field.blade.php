<div wire:key="id-{{$name}}" class=" {{ $class }}" x-data="{ show: true }">
    <div class="flex flex-col relative">
        @if($type === 'password' )
            <div class="absolute left-3 top-[19px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'hidden': !show, 'block': show }">
                <x-admin.icons.icon name="eye" class="w-5 h-5"/>
            </div>
            <div class="absolute left-3 top-[19px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'block': !show, 'hidden': show }">
                <x-admin.icons.icon name="eye-hide" class="w-5 h-5"/>
            </div>
        @endif

        @error($name)
        <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
        <input @if($maxLength) x-data="{ maxLength: {{$maxLength}} }"
               x-ref="input"
               @input="if ($event.target.value.length > maxLength) $event.target.value = $event.target.value.slice(0, maxLength)" @endif dir="auto" id="{{ $name }}" wire:model="{{ $name }}" {{ $live ? 'wire:model.live='.$live.' ' : null }} @if($type === 'password' )  :type="show ? 'password' : 'text'" @else type="{{ $number ? 'number' : $type }}" @endif onkeydown="{{ $number ? 'return event.keyCode !== 69' : '' }}" class="order-1 {{ $type === 'password' ? '!pl-10' : '' }}" placeholder="{{$placeholder}}" value="{{ $value ?: '' }}">
        @if($title)
            <label for="{{ $name }}">{{ $title }} @if($nullable)
                    <span class="text-gray-subtitle">(اختیاری)</span>
                @endif</label>
        @endif

        @if($desc)
            <div class="order-3 text-gray-normal text-[11px] mt-1" dir="auto">{{ $desc }}</div>
        @endif
    </div>
</div>
