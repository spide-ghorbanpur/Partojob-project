<div wire:key="id-{{$name}}" class=" {{ $class }}" x-data="{ show: true }">
    <div
        x-data="{ uploading: false, progress: 0 }"
        x-on:livewire-upload-start="uploading = true"
        x-on:livewire-upload-finish="uploading = false"
        x-on:livewire-upload-cancel="uploading = false"
        x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
    >

        <div>
            @if($thumbnail && substr($thumbnail->getMimeType(), 0, 5) == 'image')
                <img class="w-full" src="{{ $thumbnail->temporaryUrl() }}"/>
            @elseif(isset($currentImage))
                <img width="100%" src="{{ asset($currentImage) }}">
            @endif

            <label class="mb-3 cursor-pointer" for="upload-{{$name}}">
                <input type="file" id="upload-{{$name}}" wire:model="{{$name}}" class="form-control">
                @if($btnTitle != '')
                    <div class="btn-name">{{ $btnTitle }}</div>
                @endif
            </label>
        </div>
        <div x-show="uploading" class="upload-progress w-full mt-4 font-0 overflow-hidden rounded-full h-3">
            <progress class="w-full h-3" max="100" x-bind:value="progress"></progress>
        </div>
    </div>
    @error($name)
    <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
</div>
