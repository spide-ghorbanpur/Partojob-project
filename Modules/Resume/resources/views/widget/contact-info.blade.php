<div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
    <div class="flex items-center gap-4">
        <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
            <x-web-pages.icons.icon name="link" class="w-[19px] h-[19px] stroke-blue-600 stroke-2"/>
            <span>اطلاعات تماس</span>
        </div>
    </div>

    {{-- @if($form['mobile'])
        <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
            <div class="text-blue-600 font-medium text-[12px]">موبایل</div>
            <div class="text-gray-700 font-medium" dir="auto">{{ $form['mobile'] }}</div>
        </div>
    @endif
    @if($form['email'])
        <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
            <div class="text-blue-600 font-medium text-[12px]">ایمیل</div>
            <div class="text-gray-700 font-medium" dir="auto">{{ $form['email'] }}</div>
        </div>
    @endif --}}

    <div class="flex flex-col gap-4">
        @if(isset($form['mobile']) && $form['mobile'])
            <div class="bg-gray-100 flex justify-between items-center rounded-[10px] p-4">
                <div class="font-IranSansNum flex items-center gap-2">
                    <span class="text-blue-600 font-medium text-[12px]">موبایل:</span>
                    <strong class="text-gray-700">{{ $form['mobile'] }}</strong>
                </div>
                <div>
                    <a href="#" wire:navigate class="relative group cursor-pointer">
                        <x-web-pages.icons.icon name="edit" class="w-5 h-5 stroke-blue-600 group-hover:stroke-red-400"/>
                        <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100">ویرایش</span>
                    </a>
                </div>
            </div>
        @endif
        @if(isset($form['email']) && $form['email'])
            <div class="bg-gray-100 flex justify-between items-center rounded-[10px] p-4">
                <div class="font-IranSansNum flex items-center gap-2">
                    <span class="text-blue-600 font-medium text-[12px]">ایمیل:</span>
                    <strong class="text-gray-700">{{ $form['email'] }}</strong>
                </div>
                <div>
                    <a href="#" wire:navigate class="relative group cursor-pointer">
                        <x-web-pages.icons.icon name="edit" class="w-5 h-5 stroke-blue-600 group-hover:stroke-red-400"/>
                        <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100">ویرایش</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
