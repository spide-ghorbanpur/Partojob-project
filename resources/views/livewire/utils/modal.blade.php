<div x-data class="modal-section">
    <div x-show="$wire.isOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-25 backdrop-blur-[7px]" @click="$wire.closeModal()">

        <div x-show="$wire.isOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95" class="bg-white p-6 rounded-lg shadow-lg min-w-96" @click.stop>

            <div class="modal-content">
                {!! $content ?? '' !!}
            </div>

{{--            <button wire:click="closeModal" class="mt-4 bg-red-500 text-white px-4 py-2 rounded">--}}
{{--                بستن مودال--}}
{{--            </button>--}}
        </div>
    </div>
</div>
