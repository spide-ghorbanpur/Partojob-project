<div x-data="{ show: true }">
    <x-admin.widget.page-heading title="ویرایش کاربران" :breadcrumb="['dashboard', 'users']"/>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <x-admin.widget.widget title="اطلاعات کاربر" class="w-full widget-with-padding">
            <div class="flex flex-col gap-4">
                <div class="grid grid-cols-3 gap-4">
                    <div class="field-box">
                        <div class="flex flex-col relative">
                            @error('form.first_name')
                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
                            <input id="form.first_name" wire:model="form.first_name" type="text" class="order-1" placeholder="نام را وارد نمایید">
                            <label for="form.first_name">نام</label>
                        </div>
                    </div>
                    <div class="field-box">
                        <div class="flex flex-col relative">
                            @error('form.last_name')
                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
                            <input id="form.last_name" wire:model="form.last_name" type="text" class="order-1" placeholder="نام خانوادگی را وارد نمایید">
                            <label for="form.last_name">نام خانوادگی</label>
                        </div>
                    </div>
                    <div class="field-box">
                        <div class="flex flex-col relative">
                            @error('form.mobile')
                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
                            <input id="form.mobile" wire:model="form.mobile" type="text" dir="ltr" class="order-1 font-IranSansNumFa" placeholder="شماره موبایل را وارد نمایید">
                            <label for="form.mobile">شماره موبایل</label>
                        </div>
                    </div>
                    <div class="field-box">
                        <div class="flex flex-col relative">
                            @error('form.email')
                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
                            <input id="form.email" wire:model="form.email" type="text" dir="ltr" class="order-1 font-IranSansNumFa" placeholder="ایمیل را وارد نمایید">
                            <label for="form.email">ایمیل</label>
                        </div>
                    </div>

                    <x-admin.form.drop-down-field :ignore="true" title="نقش" searchable="true" name="form.role" id="form_role" placeholder="یک گزینه را انتخاب کنید">
                        <option @selected($form['role'] == 'admin') value="admin">مدیر</option>
                        <option @selected($form['role'] == 'user') value="user">کاربر</option>
                        <option @selected($form['role'] == 'employer') value="employer">کارفرما</option>
                        <option @selected($form['role'] == 'job_seeker') value="job_seeker">همکار</option>
                    </x-admin.form.drop-down-field>
                </div>

            </div>
        </x-admin.widget.widget>

        <x-admin.widget.widget title="تنظیم رمز عبور" class="w-full widget-with-padding">
            <div class="flex flex-col gap-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="field-box">
                        <div class="flex flex-col relative">
                            @error('password')
                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
                            <div class="order-1 relative">
                                <div class="absolute left-3 bottom-[14px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'hidden': !show, 'block': show }">
                                    <x-admin.icons.icon name="eye" class="w-5 h-5"/>
                                </div>
                                <div class="absolute left-3 bottom-[14px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'block': !show, 'hidden': show }">
                                    <x-admin.icons.icon name="eye-hide" class="w-5 h-5"/>
                                </div>
                                <input id="password" wire:model="password" dir="ltr" :type="show ? 'password' : 'text'" class="w-full !pl-10 !text-[19px] !duration-0 tracking-normal placeholder:!font-bold placeholder:!tracking-widest placeholder:text-[44px]" :class="{'!text-[44px]' : show, ' !pt-4' : show, 'placeholder:!text-[0px]' : !show}" placeholder="············">
                            </div>
                            <label for="password" class="order-0 text-gray-text flex justify-between items-center"><span>رمز عبور</span></label>
                        </div>
                    </div>
                    <div class="field-box">
                        <div class="flex flex-col relative">
                            @error('password_confirmation')
                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror
                            <div class="order-1 relative">
                                <div class="absolute left-3 bottom-[14px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'hidden': !show, 'block': show }">
                                    <x-admin.icons.icon name="eye" class="w-5 h-5"/>
                                </div>
                                <div class="absolute left-3 bottom-[14px] cursor-pointer w-5 h-5" @click="show = !show" :class="{'block': !show, 'hidden': show }">
                                    <x-admin.icons.icon name="eye-hide" class="w-5 h-5"/>
                                </div>

                                <input id="password_confirmation" dir="ltr" wire:model="password_confirmation" :type="show ? 'password' : 'text'" class="w-full !pl-10 !text-[19px] !duration-0 tracking-normal placeholder:!font-bold placeholder:!tracking-widest placeholder:text-[44px]" :class="{'!text-[44px]' : show, ' !pt-4' : show, 'placeholder:!text-[0px]' : !show}" placeholder="············">
                            </div>

                            <label for="password_confirmation" class="order-0 text-gray-text flex justify-between items-center"><span>تایید رمز عبور</span></label>
                        </div>
                    </div>
                </div>

            </div>
        </x-admin.widget.widget>

        <div class="flex justify-end">
            <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 px-10 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove>بروزرسانی</span><span wire:loading>درحال بررسی</span></button>
        </div>
    </form>
</div>
