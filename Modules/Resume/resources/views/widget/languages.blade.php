<div x-data="{ isOpen: false}" class="grid-item mb-5 w-full lg:w-[calc(50%-10px)] bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9">
    <div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
        <div class="flex items-center gap-4">
            <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
                <x-web-pages.icons.icon name="translate" class="w-[19px] h-[19px] stroke-blue-600 stroke-2"/>
                <span>زبان ها</span>
            </div>
        </div>

        <div @click="isOpen = !isOpen" @keydown.escape="isOpen = false" class="relative group cursor-pointer">
            <x-web-pages.icons.icon name="edit" class="w-5 h-5 stroke-blue-600 group-hover:stroke-red-400"/>
            <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100">ویرایش</span>
        </div>
    </div>

    <div class="flex flex-col gap-2.5 font-IranSansNum">
        <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
            <div class="text-blue-600 font-medium">انگلیسی</div>
            <div class="text-gray-700 font-medium" dir="auto">پیشرفته</div>
        </div>
        <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
            <div class="text-blue-600 font-medium">آلمانی</div>
            <div class="text-gray-700 font-medium" dir="auto">متوسط</div>
        </div>
    </div>

    <div class="modal-section">
        <div x-show="isOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-25 backdrop-blur-[7px]" @click="isOpen = false">

            <div x-show="isOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95" class="bg-white p-6 rounded-lg shadow-lg min-w-96" @click.stop>

                <div class="modal-content">
                    زبان ها
                </div>
            </div>
        </div>
    </div>
</div>
