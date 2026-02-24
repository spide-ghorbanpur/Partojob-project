@section('title', 'تنظیم رمز عبور')
<div class="py-9 px-5 sm:p-9 w-full sm:w-[400px]" x-data="{ show: true }">
    <h4 class="font-bold text-[20px] text-gray-text mb-1 leading-9">تنظیم رمز عبور</h4>
    <p class="font-light sm:text-[15px] text-gray-text leading-[30px] mb-6">در این بخش میتوانید برای حساب کاربری خود رمز عبور تنظیم نمایید و یا از این مرحله رد شوید.</p>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="setPasswordSubmit" wire:loading.attr="disabled">
        <x-admin.form.text-field name="password" title="رمز عبور" placeholder="رمز عبور را وارد نمایید" type="password" class="field-box text-gray-700 text-[14px] font-medium"/>
        <div class="field-box">
            <x-admin.form.text-field name="password_confirmation" title="تایید رمز عبور" placeholder="تایید رمز عبور را وارد نمایید" type="password" class="field-box text-gray-700 text-[14px] font-medium"/>
        </div>

        <div>
            <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] w-full"><span wire:loading.remove>تنظیم رمز عبور</span><span wire:loading>درحال بررسی</span></button>
        </div>
        <div class="justify-center flex items-center gap-2 text-gray-text text-[15px]"><a href="{{ route('dashboard') }}" class="text-gray-heading-text">رد کردن</a></div>
    </form>
</div>
