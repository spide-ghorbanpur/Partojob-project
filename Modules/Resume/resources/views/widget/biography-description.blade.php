<div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
    
    <div class="flex items-center gap-4">
        <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
            <x-web-pages.icons.icon name="info" class="w-[18px] h-[18px] stroke-blue-600"/>
            <span>معرفی من</span>
        </div>
    </div>

    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex flex-col gap-6">
            <div>
                <x-admin.form.text-area-field placeholder="خود را در چند خط معرفی کنید" :fo name="form.biography" rows="5" class="field-box text-gray-700 text-[14px] font-medium"/>
            </div>
        </div>

        <div class="flex justify-end pt-5 mt-6 border-t border-gray-200">
            <div class="flex items-center gap-5">
                <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                    <div wire:loading.remove wire:target="formSubmit" class="w-max">ذخیره تغییرات</div>
                    <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                </button>
            </div>
        </div>
    </form>
</div>
  
