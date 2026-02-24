<div class="text-center flex flex-col gap-4 justify-center items-center p-10">
    <x-admin.icons.icon name="empty-state" class="w-[167px] h-[88px] opacity-75 inline-block"/>
    <div class="font-bold text-[17px] text-gray-heading-text">موردی یافت نشد</div>
    @if($url)
        <div class="text-[15px] text-gray-stroke">هم اکنون می توانید اولین مورد را ایجاد کنید!</div>
        <div class="text-center mt-1">
            <a href="{{ $url }}" wire:navigate class="bg-blue-primary p-[8px_20px] w-[300px] rounded-full text-[14px] font-semibold max-w-full inline-block text-white duration-200 hover:scale-x-105">بزن بریم!</a>
        </div>
    @endif
</div>
