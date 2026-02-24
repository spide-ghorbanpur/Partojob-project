@section('title', 'ورود به حساب کاربری')
<div class="py-9 px-5 sm:p-9 w-full sm:w-[400px]">
    <h4 class="text-center sm:text-start font-bold text-[20px] text-gray-heading-text mb-1 leading-9">ورود به حساب کاربری/ ثبت نام</h4>
    <p class="text-center sm:text-start font-light sm:text-[15px] text-gray-heading-text leading-[30px] mb-6">لطفا جهت ورود به حساب کاربری  و یا ثبت نام ایمیل و یا شماره موبایل خود را وارد نمایید</p>
    <div class="relative">
        <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="usernameSubmit"  wire:loading.attr="disabled">
            <div class="field-box">
                <div class="flex flex-col relative">
                    <x-admin.form.text-field name="username" title="ایمیل و یا شماره موبایل" placeholder="ایمیل و یا شماره موبایل را وارد نمایید" class="field-box"/>
                    @isset($error)
                        <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $error }}</div>
                    @endisset
                </div>
            </div>
            <div>
                <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] w-full"><span wire:loading.remove>ورود به حساب / ثبت نام</span><span wire:loading>درحال بررسی</span></button>
            </div>
        </form>
        <div class="text-center text-[12px] mt-3">
            <a class="text-gray-stroke flex items-center justify-center" href="{{ route('home') }}">
                بازگشت به وب سایت
            </a>
        </div>
    </div>
</div>
