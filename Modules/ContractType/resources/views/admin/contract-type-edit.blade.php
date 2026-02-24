<div>
    <x-admin.widget.page-heading title="ویرایش نوع قرارداد" :breadcrumb="['dashboard', 'contract-type']"/>
    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex gap-4 custom-flex ">
            <div class="w-full flex flex-col gap-4">
                <x-admin.widget.widget title="عنوان و نامک" class="widget-with-padding">
                    <div class="grid grid-cols-1 gap-4">
                        <x-admin.form.text-field name="form.contract_type_name" title="عنوان نوع قرارداد" placeholder="عنوان نوع قرارداد را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="form.contract_type_slug" title="نامک" placeholder="نامک را وارد نمایید" class="field-box"/>
                    </div>
                </x-admin.widget.widget>

                <x-admin.widget.widget title="محتوای نوع قرارداد" class="w-full widget-with-padding">
                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-1 gap-4">
                            <x-admin.form.rich-text-editor :ignore="true" name="form.description" id="form_description" :content="$form['description']"/>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>

            <div class="w-[320px] min-w-[320px] flex flex-col gap-4">
                <x-admin.widget.widget title="تنظیمات نوع قرارداد" class="widget-with-padding">
                    <div class="flex flex-col gap-4 justify-between h-full">
                        <div>
                            <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove wire:target="formSubmit">بروزرسانی</span><span wire:loading wire:target="formSubmit">درحال بررسی</span></button>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>

        </div>
    </form>
</div>
