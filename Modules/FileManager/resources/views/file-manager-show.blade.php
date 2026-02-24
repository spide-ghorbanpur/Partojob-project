<form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
    <div class="mb-2">
        <x-admin.widget.widget title="آپلود تصویر">
            <div class="p-5 flex justify-center">
                <img width="300" src="{{ url($fileInfo) }}"/>
            </div>
        </x-admin.widget.widget>
    </div>

    @if($fileInfo)
        <div class="card bg-white p-5 text-center text-[16px] text-gray-stroke cursor-pointer" onclick="navigator.clipboard.writeText('{{ url($fileInfo)  }}')" @click="Toaster.success('آدرس رسانه کپی شد!')">
            {{ url($fileInfo) }}
        </div>
    @endif
</form>
