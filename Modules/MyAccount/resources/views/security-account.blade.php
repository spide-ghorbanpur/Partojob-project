<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">تنظیمات امنیتی حساب کاربری</div>
            </div>
        </div>

        <div>
            <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
                <div class="flex flex-col gap-7">
                    <div class="grid md:grid-cols-3 gap-7">
                        <div>
                            <x-admin.form.text-field name="current_password" title="رمز عبور فعلی" placeholder="رمز عبور فعلی  را وارد نمایید" type="password" class="field-box text-gray-700 text-[14px] font-medium"/>
                        </div>
                        <div>
                            <x-admin.form.text-field name="new_password" title="رمز عبور جدید" placeholder="رمز عبور جدید را وارد نمایید" type="password" class="field-box text-gray-700 text-[14px] font-medium"/>
                        </div>
                        <div>
                            <x-admin.form.text-field name="new_password_confirmation" title="تکرار رمز عبور جدید" placeholder="تکرار رمز عبور جدید را وارد نمایید" type="password" class="field-box text-gray-700 text-[14px] font-medium"/>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-5">
                            <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 py-4 text-[16px] font-medium !rounded-[6px] !h-auto submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                                <div wire:loading.remove wire:target="formSubmit" class="w-max">تغییر رمز عبور</div>
                                <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
