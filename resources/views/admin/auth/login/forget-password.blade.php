@section('title', 'بازنشانی حساب کاربری')
<div class="py-9 px-5 sm:p-9 w-full sm:w-[400px]">
    <h4 class="font-bold text-[20px] text-gray-heading-text mb-1 leading-9">بازنشانی رمز عبور</h4>
    <p class="font-light sm:text-[15px] text-gray-heading-text leading-[30px] mb-6">لطفا جهت بازنشانی حساب کاربری، ایمیل و یا شماره موبایل خود را وارد نمایید</p>
    <div class="relative">
        <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
            <div class="field-box">
                <div class="flex flex-col relative">
                    @error('username')
                    <div class="order-2 validate-error [&+input]:!border-red-primary">{{ $message }}</div> @enderror
                    @if($error)
                        <div class="order-2 validate-error [&+input]:!border-red-primary">{{ $error }}</div>
                    @endif
                    <input autofocus id="username" wire:model="username" type="text" class="order-1" dir="ltr" placeholder="ایمیل و یا شماره موبایل خود را وارد نمایید">
                </div>
            </div>
            <div>
                <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] w-full"><span wire:loading.remove>بازنشانی حساب کاربری</span><span wire:loading>درحال بررسی</span></button>
            </div>
        </form>
        <div class="text-center text-[12px] mt-3">
            <a class="text-gray-stroke flex items-center justify-center" href="{{ route('home') }}">
                بازگشت به وب سایت
            </a>
        </div>
    </div>
</div>
