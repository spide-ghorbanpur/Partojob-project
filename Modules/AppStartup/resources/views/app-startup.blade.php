@section('title', 'راه اندازی سیستم')
<form wire:offline.attr="disabled" wire:submit.prevent="{{ $databaseSelected !== '' ? 'databseOK' : 'nextStep' }}" wire:loading.attr="disabled">
    <div class="w-[500px] font-IranSansNumFa">
        <div class="flex gap-6 items-center p-9 py-7 pb-5 border-b border-gray-stroke-light">
            <div class="flex-none flex flex-col items-center gap-2">
                <div class="w-[40px] h-[40px] leading-[40px] text-center rounded-full border {{ $step == 1 ? 'border-blue-primary bg-blue-primary text-white' : ($step > 1 ? 'bg-gray-normal/20' : 'border-gray-normal/20 text-gray-stroke/70') }} text-[18px]">1</div>
                <span class="inline-block w-full text-center text-[11px] {{ $step == 1 ? 'text-blue-primary font-semibold' : 'text-gray-normal' }}">ارتباط با پایگاه داده</span>
            </div>
            <span class="w-full min-h-[2px] {{ $step > 1 ? 'bg-blue-primary/40' : 'bg-gray-normal/20' }} mb-[22px]"></span>
            <div class="flex-none flex flex-col items-center gap-2">
                <div class="w-[40px] h-[40px] leading-[40px] text-center rounded-full border {{ $step == 2 ? 'border-blue-primary bg-blue-primary text-white' : ($step > 2 ? 'bg-gray-normal/20' : 'border-gray-normal/20 text-gray-stroke/70') }} text-[18px]">2</div>
                <span class="inline-block w-full text-center text-[11px] {{ $step == 2 ? 'text-blue-primary font-semibold' : 'text-gray-normal' }}">اطلاعات پایه</span>
            </div>
            <span class="w-full min-h-[2px] {{ $step > 2 ? 'bg-green-primary/40' : 'bg-gray-normal/20' }} mb-[22px]"></span>
            <div class="flex-none flex flex-col items-center gap-2">
                <div class="w-[40px] h-[40px] leading-[40px] text-center rounded-full border {{ $step >= 3 ? 'border-green-primary bg-green-primary text-white' : 'border-gray-normal/20 text-gray-stroke/70' }} text-[18px]">3</div>
                <span class="inline-block w-full text-center text-[11px] {{ $step >= 3 ? 'text-green-primary font-semibold' : 'text-gray-normal' }}">شروع به کار</span>
            </div>
        </div>

        <div class="p-7 form-group">
            @if($step === 1)
                @if($databaseSelected === 'ok')
                    <div class="flex flex-col items-center gap-5 py-5">
                        <div>
                            <x-admin.icons.icon name="tick-circle" class="w-[100px] h-[100px] stroke-green-primary"/>
                        </div>
                        <div class="text-[20px] text-gray-stroke">ارتباط با پایگاه داده با موفقیت برقرار شد</div>
                    </div>
                @elseif($databaseSelected === 'nok')
                    <div class="flex flex-col items-center gap-5 py-5">
                        <div>
                            <x-admin.icons.icon name="close-circle" class="w-[100px] h-[100px] stroke-red-primary"/>
                        </div>
                        <div class="text-[20px] text-gray-stroke">ارتباط با پایگاه داده برقرار نشد</div>
                    </div>
                @else
                    <div class="flex flex-col gap-6">
                        <div class="flex flex-col gap-6">
                            <x-admin.form.text-field name="database_form.database_name" title="نام پایگاه داده" placeholder="نام پایگاه داده را وارد نمایید" class="field-box"/>
                            <x-admin.form.text-field name="database_form.database_user_name" title="نام کاربری پایگاه داده" placeholder="نام کاربری پایگاه داده را وارد نمایید" class="field-box"/>
                            <x-admin.form.text-field type="password" name="database_form.database_password" title="رمز عبور پایگاه داده" placeholder="رمز عبور پایگاه داده را وارد نمایید" class="field-box"/>
                            <x-admin.form.text-field name="database_form.database_host" title="هاست پایگاه داده" placeholder="هاست پایگاه داده را وارد نمایید" class="field-box" desc="ex: localhost - 127.0.0.1"/>
                        </div>
                    </div>
                @endif
            @elseif($step === 2)
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-6">
                        <x-admin.form.text-field name="website_form.website_name" title="عنوان پلتفرم" placeholder="عنوان پلتفرم را وارد نمایید" class="field-box" desc="مثال: سامانه مصاحبه آنلاین شرکت نمونه"/>
                        <x-admin.form.text-field name="website_form.first_name" title="نام مدیر" placeholder="نام مدیر را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="website_form.last_name" title="نام خانوادگی مدیر" placeholder="نام خانوادگی مدیر را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="website_form.email" title="ایمیل مدیر" placeholder="ایمیل مدیر را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field type="password" name="website_form.password" title="رمزعبور مدیر" placeholder="رمزعبور مدیر را وارد نمایید" class="field-box"/>
                    </div>
                </div>
            @elseif($step === 3)
                <div class="py-4">
                    <div class="mb-8 text-[15px]">پلتفرم <strong class="font-extrabold">{{ $website_form['website_name'] }}</strong> با موفقیت راه اندازی شد.</div>
                    <div class="flex gap-4 mb-2 text-gray-stroke">
                        <div class="font-extrabold">ایمیل مدیر:</div>
                        <div>{{ $website_form['email'] }}</div>
                    </div>
                    <div class="flex gap-2 items-center text-gray-stroke">
                        <div class="font-extrabold">رمز عبور مدیر:</div>
                        <div class="pt-2">************</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="border-t border-gray-stroke-light p-7 py-6 pt-5">
            @if($databaseSelected)
                <div class="flex justify-center">
                    <button wire:click="databseOK" wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="p-3 border border-blue-primary px-8 bg-blue-primary text-white rounded-[7px] cursor-pointer hover:contrast-150"><span wire:loading.remove>{{ $this->databaseSelected === 'ok' ? 'باشه' : 'تنظیم مجدد' }}</span><span wire:loading>درحال بررسی</span></button>
                </div>
            @else
                <div class="flex justify-between items-center">
                    <div>
                        @if(($this->step !== 2 && DB::connection()->getDatabaseName() === '') && $step > 1)
                            <button wire:click="prevStep" wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="p-3 px-8 border border-blue-primary text-blue-primary rounded-[7px] cursor-pointer hover:contrast-150">مرحله قبل</button>
                        @endif
                    </div>
                    <div>
                        <button wire:click="{{ $step !== 3 ? 'nextStep' : 'complete'  }}" wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="p-3 border border-blue-primary px-8 bg-blue-primary text-white rounded-[7px] cursor-pointer hover:contrast-150"><span wire:loading.remove>{{ $step === 3 ? 'ورود به پنل مدیریت' : 'ادامه' }}</span><span wire:loading>درحال بررسی</span></button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</form>
