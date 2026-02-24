<div>
    <x-admin.widget.page-heading title="ویرایش دسته بندی مقالات" :breadcrumb="['dashboard', 'article', 'article-categories']"/>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <x-admin.widget.widget title="ویرایش دسته بندی" class="w-full widget-with-padding">
            <div class="flex flex-col gap-4">
                <div class="grid grid-cols-3 gap-4">
                    <x-admin.form.text-field name="form.title" title="نام دسته" placeholder="نام دسته را وارد نمایید" class="field-box"/>
                    <x-admin.form.text-field name="form.slug" title="نامک دسته" placeholder="نامک دسته را وارد نمایید" class="field-box"/>
                    <x-admin.form.drop-down-field :ignore="true" title="سر دسته" searchable="true" name="form.parent" id="form_parent" placeholder="یک گزینه را انتخاب کنید">
                        @foreach ($parentCategories as $parentCategory)
                            <option @selected($form['parent'] === $parentCategory->id) value="{{$parentCategory->id}}">{{$parentCategory->title}}</option>
                        @endforeach
                    </x-admin.form.drop-down-field>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <x-admin.form.rich-text-editor :ignore="true" name="form.description" id="form_description" :content="$form['description']"/>
                </div>

            </div>
        </x-admin.widget.widget>

        <div class="flex justify-end">
            <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 px-10 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove>بروزرسانی</span><span wire:loading>درحال بررسی</span></button>
        </div>
    </form>
</div>
