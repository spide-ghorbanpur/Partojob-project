<form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
    <div class="mb-2">
        <x-admin.widget.widget title="آپلود تصویر">
            <div class="text-center flex items-center p-5 flex-col"
                 x-data="{ uploading: false, progress: 0 }"
                 x-on:livewire-upload-start="uploading = true"
                 x-on:livewire-upload-finish="uploading = false"
                 x-on:livewire-upload-cancel="uploading = false"
                 x-on:livewire-upload-error="uploading = false"
                 x-on:livewire-upload-progress="progress = $event.detail.progress"
                 x-on:livewire-upload-finish.window="finished"
            >
                @if($thumbnail && substr($thumbnail->getMimeType(), 0, 5) == 'image')
                    <div>
                        <img width="300" class="mb-2" src="{{ $thumbnail->temporaryUrl() }}"/>
                    </div>
                @endif

                <div class="mb-3">
                    <input type="file" id="upload-{{$thumbnail}}" wire:model="thumbnail" class="form-control">
                    {{--                            @error($thumbnail)--}}
                    {{--                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror--}}
                </div>
                <div x-show="uploading">
                    <progress max="100" x-bind:value="progress"></progress>
                </div>
            </div>

            {{--                    <x-image-upload name="thumbnail" />--}}
            {{--                    <livewire:image-upload name="thumbnail" />--}}
        </x-admin.widget.widget>
    </div>


    @if($fileInfo)
        <div class="card bg-white p-5 text-center text-[16px] text-gray-stroke cursor-pointer" onclick="navigator.clipboard.writeText('{{ url($fileInfo)  }}')" wire:click="copy">
            {{ url($fileInfo) }}
        </div>
    @else
        <div class="m-2">
            <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove wire:target="formSubmit">آپلود تصویر</span><span wire:loading wire:target="formSubmit">درحال بررسی</span></button>
        </div>
    @endif
</form>
