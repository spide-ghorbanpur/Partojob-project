@section('title', 'ایجاد حساب کاربری')
<div class="py-9 px-5 sm:p-9 w-full sm:w-[400px]">
    <h4 class="font-bold text-[20px] text-gray-heading-text mb-1 leading-9">ایجاد حساب کاربری</h4>
    <p class="font-light sm:text-[15px] text-gray-heading-text leading-[30px] mb-6">جهت ایجاد حساب کاربری لطفا اطلاعات زیر را تکمیل و تایید نمایید</p>
    <div class="relative">
        <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="registerSubmit" wire:loading.attr="disabled">
            <div class="field-box">
                <div class="flex flex-col relative">
                    @error('username')
                    <div class="order-2 validate-error [&+input]:!border-red-primary">{{ $message }}</div> @enderror
                    <input disabled value="{{$username}}" type="text" class="order-1" dir="ltr">
                    <label>{{ $usernameType }}</label>
                </div>
            </div>
            <x-admin.form.text-field name="first_name" title="نام" placeholder="نام خود را وارد نمایید" class="field-box"/>
            <x-admin.form.text-field name="last_name" title="نام خانوادگی" placeholder="نام خانوادگی خود را وارد نمایید" class="field-box"/>
            <x-admin.form.drop-down-field :ignore="true" title="نقش" searchable="false" name="role" id="role" placeholder="یک گزینه را انتخاب کنید">
                <option value="employer">مرکز تصویربرداری</option>
                <option value="job_seeker">همکار</option>
            </x-admin.form.drop-down-field>

            <div class="mt-3">
                <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] w-full"><span wire:loading.remove>ایجاد حساب کاربری</span><span wire:loading>درحال بررسی</span></button>
            </div>
        </form>
    </div>
</div>
