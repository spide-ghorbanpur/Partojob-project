@section('title', 'ورود به حساب کاربری')
<div class="py-9 px-5 sm:p-9 w-full sm:w-[400px]" x-data="{ show: true }">
    <h4 class="font-bold text-[20px] text-gray-text mb-1 leading-9">ورود به حساب کاربری</h4>
    <p class="font-light sm:text-[15px] text-gray-text leading-[30px] mb-6">لطفا جهت ورود به حساب کاربری ایمیل و یا شماره موبایل خود را وارد نمایید</p>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="passwordSubmit" wire:loading.attr="disabled">
        <div class="field-box">
            <div class="flex flex-col relative">
                <x-admin.form.text-field type="password" name="password" title="رمز عبور" placeholder="رمز عبور را وارد نمایید" class="field-box"/>
                <span class="order-3 mt-2 mb-3"><div wire:click.prevent="forgetPasswordSubmit" class="text-blue-primary cursor-pointer">رمز عبور خود را فراموش کرده‌اید؟</div></span>
                @if($error)
                    <div class="order-2 validate-error [&+input]:!border-red-primary">{{ $error }}</div>
                @endif
                {{--                    @error('password')--}}
                {{--                    <div class="order-2 validate-error [&+input]:!border-red-primary">{{ $message }}</div> @enderror--}}

                {{--                <div class="order-1 relative" x-data x-init="$refs.answer.focus()">--}}
                {{--                    <div class="absolute left-3 bottom-[14px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'hidden': !show, 'block': show }">--}}
                {{--                        <x-admin.icons.icon name="eye" class="w-5 h-5"/>--}}
                {{--                    </div>--}}
                {{--                    <div class="absolute left-3 bottom-[14px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'block': !show, 'hidden': show }">--}}
                {{--                        <x-admin.icons.icon name="eye-hide" class="w-5 h-5"/>--}}
                {{--                    </div>--}}
                {{--                    <input autofocus x-ref="answer" id="password" wire:model="password" required :type="show ? 'password' : 'text'" dir="ltr" class="w-full !pl-10 !text-[19px] !duration-0 tracking-normal placeholder:!font-bold placeholder:!tracking-widest placeholder:!text-[44px]" :class="{'!text-[44px]' : show, ' !pt-4' : show, 'placeholder:!text-[0px]' : !show}" placeholder="············">--}}
                {{--                </div>--}}

                {{--                <label for="password" class="order-0 text-gray-text flex justify-between items-center"><span>رمز عبور</span></label>--}}
            </div>

        </div>
        <div>
            <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] w-full"><span wire:loading.remove>ورود به حساب کاربری</span><span wire:loading>درحال بررسی</span></button>
        </div>
    </form>
    <div class="text-center text-[12px] mt-3">
        <a class="text-gray-stroke flex items-center justify-center" href="{{ route('home') }}">
            بازگشت به وب سایت
        </a>
    </div>
</div>
