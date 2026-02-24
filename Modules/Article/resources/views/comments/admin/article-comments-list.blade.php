<div>
    <x-admin.widget.page-heading title="مدیریت دیدگاه ها" :breadcrumb="['dashboard', 'article']"/>

    <x-admin.widget.widget title="دیدگاه کاربران" class="widget-with-padding">
        @if(count($comments))
            <div class="flex items-center justify-between mb-4">
                <div>
                    <form wire:offline.attr="disabled" wire:submit.prevent="actionSubmit" wire:loading.attr="disabled" class="form-group flex gap-2 items-center">
                        <div class="flex flex-col relative">
                            <x-admin.form.drop-down-field :ignore="false" class="tights-field" name="action" id="form_action" placeholder="عملیات">
                                <option value="delete">حذف</option>
                            </x-admin.form.drop-down-field>
                        </div>

                        <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="tights-field px-6 text-[12px] w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove>اجرا</span><span wire:loading>درحال بررسی</span></button>
                    </form>
                </div>
                <div class="flex gap-2 items-center">
                </div>
            </div>
            <div class="overflow-x-auto w-full">
                <table class="w-full min-w-[700px] border-collapse border border-gray-200">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border text-center">#</th>
                        <th class="p-2 border text-left">عنوان</th>
                        <th class="p-2 border text-left">در مقاله</th>
                        <th class="p-2 border text-center">وضعیت/تاریخ</th>
                        <th class="p-2 border text-center">
                            <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($comments as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="p-2 text-center">
                                <input wire:key="checkbox-{{$item['id']}}" type="checkbox" wire:model="items.{{$item['id']}}" x-bind:checked="selectall"/>
                            </td>
                            <td class="p-2 cursor-pointer hover:text-blue-primary" href="{{url(route('admin.article.comments.edit', $item['id']))}}" wire:navigate>
                                {{ $item['comment_message'] }}
                            </td>
                            <td class="p-2 cursor-pointer hover:text-blue-primary" href="{{url( route('admin.article.edit',  $item['article_id'] ) )}}" wire:navigate>
                                {{ $item['article'] }}
                            </td>
                            <td class="p-2 text-center">{{ $item['status'] }} / {{ $item['created_at'] }}</td>
                            <td class="p-2 text-center">
                                <div class="flex gap-3 justify-center">
                                    <a href="{{ url(route('admin.article.comments.edit', $item['id'])) }}" class="fill-blue-primary hover:fill-red-primary duration-100">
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
                        <th class="p-2 border text-left">در مقاله</th>
                        <th class="p-2 border text-center">توسط</th>
                        <th class="p-2 border text-center">وضعیت</th>
                        <th class="p-2 border text-center">تاریخ</th>
                        <th class="p-2 border text-center">
                            <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                        </th>
                    </tr>
                    </tfoot>
                </table>
            </div>


            <div class="mt-4 flex w-full items-center justify-between">
                <div>{{$comments->links('vendor.pagination.default-numeric')}}</div>
                <div class="text-gray-stroke text-[12px]">
                    نمایش موارد {{ $comments->firstItem() }} تا {{ $comments->lastItem() }}
                    از {{ $comments->total() }} مورد (صفحه {{ $comments->currentPage() }}
                    از {{ $comments->lastPage() }})
                </div>
            </div>
        @else
            <div class="text-center flex flex-col gap-4 justify-center p-10">
                <x-admin.widget.empty-state-table url=''/>
            </div>
        @endif
    </x-admin.widget.widget>
</div>
