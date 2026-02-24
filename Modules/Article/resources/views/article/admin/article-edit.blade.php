<div>
    <x-admin.widget.page-heading title="ویرایش مقاله" :breadcrumb="['dashboard', 'article']"/>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex custom-flex gap-4">
            <div class="w-full flex flex-col gap-4">
                <x-admin.widget.widget title="عنوان و نامک" class="widget-with-padding">
                    <div class="grid grid-cols-1 gap-4">
                        <x-admin.form.text-field name="form.title" title="عنوان" placeholder="عنوان را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="form.slug" title="نامک" placeholder="نامک را وارد نمایید" class="field-box"/>
                    </div>
                </x-admin.widget.widget>
                <x-admin.widget.widget title="دسته بندی و محتوا" class="w-full widget-with-padding">
                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-1 gap-4">
                            <x-admin.form.rich-text-editor :ignore="true" name="form.content_text" id="form_content_text" height="700px" :content="$form['content_text']"/>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
            <div class="flex-none w-[320px] flex flex-col gap-4">
                <x-admin.widget.widget title="تنظیمات مقاله" class="widget-with-padding">
                    <div class="flex flex-col gap-4 justify-between h-full">
                        {{-- Status --}}
                        <x-admin.form.drop-down-field :ignore="true" title="وضعیت" searchable="true" name="form.status" id="form_status">
                            <option @selected($form['status'] == 'published') value="published">انتشار</option>
                            <option @selected($form['status'] == 'draft') value="draft">پیش نویس</option>
                        </x-admin.form.drop-down-field>
                        {{-- Category --}}
                        <x-admin.form.drop-down-field :ignore="true" title="دسته" multiple searchable="true" name="form.category" id="form_category" placeholder="یک یا چند گزینه را انتخاب کنید">
                            @foreach ($Categories as $Category)
                                <option value="{{$Category->id}}" @selected(in_array($Category->id, $form['category'] ?? []))>{{$Category->title}}</option>
                            @endforeach
                        </x-admin.form.drop-down-field>

                        <div>
                            <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove wire:target="formSubmit">بروزرسانی</span><span wire:loading wire:target="formSubmit">درحال بررسی</span></button>
                        </div>
                    </div>
                </x-admin.widget.widget>
                <x-admin.widget.widget title="تصویر شاخص">
                    <div class="p-5"
                         x-data="{ uploading: false, progress: 0 }"
                         x-on:livewire-upload-start="uploading = true"
                         x-on:livewire-upload-finish="uploading = false"
                         x-on:livewire-upload-cancel="uploading = false"
                         x-on:livewire-upload-error="uploading = false"
                         x-on:livewire-upload-progress="progress = $event.detail.progress"
                         x-on:livewire-upload-finish.window="finished"
                    >
                        @if($thumbnail && \Illuminate\Support\Str::contains($thumbnail->getMimeType(), 'image'))
                            <img width="100%" src="{{ $thumbnail->temporaryUrl() }}"/>
                        @elseif(isset($form['current_thumbnail']))
                            <img width="100%" src="{{ asset($form['current_thumbnail']) }}">
                        @endif

                        <div class="mb-3">
                            <input type="file" id="upload-{{$thumbnail}}" wire:model="thumbnail" class="form-control">
                            {{--                            @error($thumbnail)--}}
                            {{--                            <div class="order-2 validate-error [&+input]:!border-red-primary font-IranSansNumFa">{{ $message }}</div> @enderror--}}
                        </div>
                        <div x-show="uploading">
                            <progress max="100" x-bind:value="progress"></progress>
                        </div>
                    </div>
                    {{--                    <x-image-upload name="thumbnail" />--}}
                    {{--                    <livewire:image-upload name="thumbnail" />--}}
                </x-admin.widget.widget>
            </div>
        </div>
    </form>
</div>
