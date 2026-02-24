<div>
    <x-admin.widget.page-heading title="مشاهده دیدگاه" :breadcrumb="['dashboard', 'article', 'comments']"/>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex gap-4 custom-flex">
            <div class="w-full flex flex-col gap-4">
                <x-admin.widget.widget title="اطلاعات ارسال کننده" class="widget-with-padding">
                    <div class="grid grid-cols-1 gap-4">
                        <x-admin.form.text-field name="form.name" title="نام" placeholder="نام را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="form.email" title="ایمیل" placeholder="ایمیل را وارد نمایید" class="field-box"/>
                    </div>
                </x-admin.widget.widget>
                <x-admin.widget.widget title="محتوای دیدگاه" class="w-full widget-with-padding">
                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-1 gap-4">
                            <x-admin.form.text-area-field name="form.comment_message" placeholder="متن پیام" class="field-box w-full [&_textarea]:min-h-[247px]"/>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
            <div class="min-w-[320px] flex flex-col gap-4">
                <x-admin.widget.widget title="وضعیت دیدگاه" class="widget-with-padding">
                    <div class="flex flex-col gap-4 justify-between h-full">
                        <x-admin.form.drop-down-field :ignore="true" searchable="true" name="form.status" id="form_status">
                            <option @selected($form['status'] == 'published') value="published">انتشار</option>
                            <option @selected($form['status'] == 'reject') value="reject">رد</option>
                            <option @selected($form['status'] == 'pending') value="pending">در انتظار تایید</option>
                        </x-admin.form.drop-down-field>

                        <div>
                            <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove wire:target="formSubmit">بروزرسانی</span><span wire:loading wire:target="formSubmit">درحال بررسی</span></button>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
        </div>
    </form>
</div>
