<div x-data="AlpineSelect()">
    <x-admin.widget.page-heading title="لیست کاربران" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="لیست کاربران" class="widget-with-padding">
        @if(count($users))
            <div class="flex items-center justify-between mb-4">
                <div>
                    <form wire:offline.attr="disabled" wire:submit.prevent="actionSubmit" wire:loading.attr="disabled" class="form-group flex gap-2 items-center">
                        <div class="flex flex-col">
                            <input type="hidden" wire:model.live="action" value="delete">
                        </div>

                        <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="tights-field px-6 text-[12px] w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove>حذف </span><span wire:loading>درحال بررسی</span></button>
                    </form>
                </div>
                <div class="flex gap-2 items-center">
                    <a href="{{ url(route('users-create')) }}" wire:navigate class="text-white bg-blue-primary p-2 px-4 rounded-[6px] text-[13px] hover:saturate-[.7] duration-100">ایجاد کاربر</a>
                </div>
            </div>
            <div class="w-full overflow-x-auto" style="overflow: scroll;">
                <table class="w-full min-w-max border-collapse border border-gray-200">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border text-center text-sm md:text-base">#</th>
                        <th class="p-2 border text-left text-sm md:text-base">نام و نام خانوادگی</th>
                        <th class="p-2 border text-center text-sm md:text-base">نقش</th>
                        <th class="p-2 border text-center text-sm md:text-base">شرکت</th>
                        <th class="p-2 border text-center text-sm md:text-base">اگهی ها</th>
                        <th class="p-2 border text-center text-sm md:text-base">تاریخ ثبت نام</th>
                        <th class="p-2 border text-center text-sm md:text-base">
                            <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($users as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="p-2 text-center">
                                <input wire:key="checkbox-{{$item['id']}}" type="checkbox" wire:model="items.{{$item['id']}}" x-bind:checked="selectall"/>
                            </td>
                            <td class="p-2 cursor-pointer hover:text-blue-primary whitespace-nowrap text-sm md:text-base" wire:navigate>
                                {{ $item['name'] }}
                            </td>
                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base">{{ $item['userRole'] }}</td>
                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base">{{ $item['company'] }}</td>
                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base">
                            @if($item['userRole'] == 'کارفرما')
                                    <a href="{{ url(route('admin.advertisements.list',['user_id'=>$item['id'] ,'company' => $item['company'] ] )) }}"  class="text-blue-600 fill-blue-primary hover:fill-red-primary duration-100">
                                      مشاهده آگهی ها &nbsp; ( {{ \Modules\Advertisements\Models\Advertisements::where('user_id', $item['id'])->count() }} )
                                    </a>
                                @endif
                            </td>
                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base font-IranSansNumFa">{{ $item['registerDate'] }}</td>
                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base">
                                <div class="flex gap-3 justify-center">
                                    <a href="{{ url(route('users-edit', $item['id'])) }}" wire:navigate class="fill-blue-primary hover:fill-red-primary duration-100">
                                        <x-admin.icons.icon name="edit" class="w-5 h-5"/>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
                <div class="mt-4 flex w-full items-center justify-between">
                    <div>{{$users->links('vendor.pagination.default-numeric')}}</div>

                </div>
            </div>



        @else
            <x-admin.widget.empty-state-table :url='url()->current() . "/create"' />
        @endif
    </x-admin.widget.widget>

    <script>

        function AlpineSelect() {
            return {
                selectall: false,
            };
        }

    </script>
</div>
