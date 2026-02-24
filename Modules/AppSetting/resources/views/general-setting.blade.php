<div>
    <x-admin.widget.page-heading title="تنظیمات عمومی" :breadcrumb="['dashboard', 'setting']"/>

    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex custom-flex gap-4">
            <div class="w-full flex flex-col gap-4">
                <x-admin.widget.widget title="مدیریت عنوان ها" class="widget-with-padding">
                    <div class="flex flex-col gap-7">
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">عنوان پلتفرم</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-field name="form.site_title" title="عنوان پلتفرم را وارد نمایید" desc="این عنوان در تب ها و همه صفحات پلتفرم نشان داده می شود"/>
                            </div>
                        </div>
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">  آدرس</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-field name="form.address" title="آدرس را وارد نمایید"  />
                            </div>
                        </div>
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">  تلفن</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-field name="form.phone" title="تلفن را وارد نمایید"  />                            </div>
                        </div>
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">  موبایل</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-field name="form.mobile" title="موبایل را وارد نمایید"  />                            </div>
                        </div>
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">  موبایل واتس آپ</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-field name="form.whatsapp" title="موبایل واتس آپ را وارد نمایید"  />                            </div>
                        </div>
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">   متن درباره ما</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-area-field title="  متن درباره ما" :ignore="true"  name="form.about" id="form_about"/>
                             </div>
                        </div>
                        <div class="field-box flex gap-6">
                            <div class="flex-none mt-4 font-[500] text-[15px] min-w-[120px]">   متن   قوانین پرتویار</div>
                            <div class="flex flex-col relative w-full">
                                <x-admin.form.text-area-field title="  متن   قوانین پرتویار" :ignore="true"  name="form.partoyar_rule" id="form_partoyar_rule"/>
                            </div>
                        </div>
                    </div>
                </x-admin.widget.widget>


            </div>

            <div class="min-w-[320px] w-[320px] flex flex-col gap-6 sticky h-full top-[100px]">
                <x-admin.widget.widget title="تنظیمات پلتفرم" class="widget-with-padding">
                    <div class="flex flex-col gap-4 justify-between h-full">
                        <div>
                            <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="w-full mb-1 px-10 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] font-[500]"><span wire:loading.remove>بروزرسانی تنظیمات</span><span wire:loading>درحال بررسی</span></button>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
        </div>
    </form>
</div>
