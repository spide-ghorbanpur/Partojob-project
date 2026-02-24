<div>
    <x-admin.widget.page-heading title="دسته بندی مقالات" :breadcrumb="['dashboard', 'article']"/>
    <div class="flex gap-4 items-start custom-flex">
        <x-admin.widget.widget title="افزودن دسته بندی" class="flex-none w-[300px] widget-with-padding">
            <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
                <div class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 gap-4">
                        <x-admin.form.text-field name="form.title" title="نام دسته" placeholder="نام دسته را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="form.slug" title="نامک دسته" placeholder="نامک دسته را وارد نمایید" class="field-box"/>
                        <x-admin.form.drop-down-field :ignore="false" title="سر دسته" searchable="true" name="form.parent" id="form_parent" placeholder="یک گزینه را انتخاب کنید">
                            @foreach ($parentCategories as $parentCategory)
                                <option value="{{$parentCategory->id}}">{{$parentCategory->title}}</option>
                            @endforeach
                        </x-admin.form.drop-down-field>

                        <div class="flex justify-end">
                            <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove wire:target="formSubmit">افرودن</span><span wire:loading wire:target="formSubmit">درحال بررسی</span></button>
                        </div>
                    </div>
                </div>
            </form>
        </x-admin.widget.widget>

        <x-admin.widget.widget title="لیست دسته بندی ها" class="w-full widget-with-padding">
            @if(count($Categories))
                <div class="flex items-center justify-between mb-4">
                    <form wire:offline.attr="disabled" wire:submit.prevent="actionSubmit" wire:loading.attr="disabled" class="form-group flex gap-2 items-center">
                        <div class="flex flex-col relative">
                            <x-admin.form.drop-down-field :ignore="false" class="tights-field w-[150px]" name="action" id="form_action" placeholder="انتخاب کنید" title="عملیات گروهی">

                                <option value="delete">حذف</option>
                            </x-admin.form.drop-down-field>
                        </div>

                        <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="tights-field px-6 text-[12px] w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove>اجرا</span><span wire:loading>درحال بررسی</span></button>
                    </form>
                    <div></div>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[600px] border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border text-center">#</th>
                            <th class="p-2 border text-left">عنوان</th>
                            <th class="p-2 border text-center">نامک</th>
                            <th class="p-2 border text-center">سردسته</th>
                            <th class="p-2 border text-center">
                                <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($Categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="p-2 text-center">
                                    <input wire:key="checkbox-{{$category['id']}}" type="checkbox" wire:model="items.{{$category['id']}}" x-bind:checked="selectall"/>
                                </td>
                                <td class="p-2 cursor-pointer hover:text-blue-primary" href="{{url(route('admin.article.category.edit', $category['id']))}}" wire:navigate>
                                    {{ $category['title'] }}
                                </td>
                                <td class="p-2 text-center">{{ $category['slug'] }}</td>
                                <td class="p-2 text-center font-IranSansNumFa">{{ $category['parent'] }}</td>
                                <td class="p-2 text-center">
                                    <div class="flex gap-3 justify-center">
                                        <a wire:navigate href="{{ url(route('admin.article.category.edit', $category['id'])) }}" class="fill-blue-primary hover:fill-red-primary duration-100">
                                            <x-admin.icons.icon name="edit" class="w-5 h-5"/>
                                        </a>
                                        <a href="{{ route('article.category.show', $category['slug']) }}" class="fill-blue-primary hover:fill-red-primary duration-100">
                                            <x-admin.icons.icon name="more" class="w-5 h-5"/>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="bg-gray-100">
                        <tr>
                            <th class="p-2 border"></th>
                            <th class="p-2 border text-left">عنوان</th>
                            <th class="p-2 border text-center">نامک</th>
                            <th class="p-2 border text-center">سردسته</th>
                            <th class="p-2 border text-center">
                                <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                            </th>
                        </tr>
                        </tfoot>
                    </table>
                </div>


                <div class="mt-4 flex w-full items-center justify-between items-center">
                    <div>{{$Categories->links('vendor.pagination.default-numeric')}}</div>
                    <div class="text-gray-stroke text-[12px]">
                        نمایش موارد {{ $Categories->firstItem() }} تا {{ $Categories->lastItem() }}
                        از {{ $Categories->total() }} مورد (صفحه {{ $Categories->currentPage() }}
                        از {{ $Categories->lastPage() }})
                    </div>
                </div>
            @else
                <x-admin.widget.empty-state-table url=''/>
            @endif
        </x-admin.widget.widget>
    </div>
</div>
