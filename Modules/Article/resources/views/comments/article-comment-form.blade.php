<div class="border-t-gray-200 border-t-[4px] pt-10">
    <form wire:offline.attr="disabled" wire:submit.prevent="formSubmit" wire:loading.attr="disabled" wire:offline.attr="disabled" class="form-group w-full flex flex-col gap-6">
        @guest()
            <div class="flex lg:flex-row flex-col gap-6 w-full">
                <x-admin.form.text-field name="form.name" title="نام و نام خانوادگی" class="field-box [&_input]:bg-[#f7fafc] [&_input]:!border-none [&_label]:mix-blend-multiply w-full [&_input]:!h-[56px]"/>
                <x-admin.form.text-field name="form.email" title="ایمیل" class="field-box [&_input]:bg-[#f7fafc] [&_input]:!border-none [&_label]:mix-blend-multiply w-full [&_input]:!h-[56px]"/>
            </div>
        @else
            <div class="flex items-center gap-6">
                <img wire:key="avatar-{{ time() }}" class="rounded-full relative z-[1]" width="45" src="{{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["small"]) : $Avatar['path'] : $Avatar }}" srcset="{{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["small"]) : $Avatar['path'] : $Avatar }} 1x, {{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["small@2x"]) : $Avatar['path'] : $Avatar }} 2x" alt="{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}">
                <div class="text-blue-600 text-[16px] font-YekanBakhNum"><span class="font-bold">{{ $User['fullName'] }}</span> می توانید دیدگاه برای این پست ارسال کنید</div>
            </div>
        @endguest
        <x-admin.form.text-area-field name="form.comment_message" title="متن پیام" placeholder="متن دیدگاه خود را اینجــــــــا وارد نمایید ...." class="field-box w-full [&_label]:mix-blend-multiply [&_textarea]:leading-[38px] [&_textarea]:!border-[10px] [&_textarea]:!border-[#f7fafc]  [&_textarea]:text-gray-800  [&_textarea]:bg-[#f7fafc] [&_textarea]:min-h-[161px] "/>
        <div class="flex justify-between items-center">
            <div></div>
            <div>
                <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="submit-btn bg-blue-600 text-white !font-semibold w-[155px] text-[16px] !h-[51px] duration-200 hover:bg-blue-750"><span wire:loading.remove>ارسال دیدگاه</span><span wire:loading>درحال بررسی</span></button>
            </div>
        </div>
    </form>
</div>
