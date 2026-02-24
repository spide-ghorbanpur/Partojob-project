<div x-data="AlpineSelect()">
    <x-admin.widget.page-heading title="لیست کاربران" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="لیست کاربران" class="widget-with-padding">
        @if(count($users))
            <div class="flex items-center justify-between mb-4">
                <div></div>
                <div class="flex gap-2 items-center">
                    <a href="{{ url(route('users-create')) }}" wire:navigate class="text-white bg-blue-primary p-2 px-4 rounded-[6px] text-[13px] hover:saturate-[.7] duration-100">ایجاد کاربر</a>
                </div>
            </div>
            <table class="tableview">
                <thead>
                <tr>
                    <th>
                        <div class="flex"></div>
                    </th>
                    <th>نام و نام خانوادگی</th>
                    <th class="w-[1%]">نقش</th>
                    <th class="w-[1%]">تاریخ ثبت نام</th>
                    <th class="text-center">
                        <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach ($users as $item)
                    <tr>
                        <td class="text-center">
                            <div class="flex"><input wire:key="checkbox-{{$item['id']}}" type="checkbox" wire:model="items.{{$item['id']}}"/></div>
                        </td>
                        <td class="cursor-pointer hover:text-blue-primary" href="{{url(route('users-edit', $item['id']))}}" wire:navigate>{{ $item['name'] }}</td>
                        <td>{{ $item['userRole'] }}</td>
                        <td class="font-IranSansNumFa">{{ $item['registerDate'] }}</td>
                        <td>
                            <div class="flex gap-3">
                                <a href="{{ url(route('users-edit', $item['id'])) }}" wire:navigate class="fill-blue-primary hover:fill-red-primary duration-100">
                                    <x-admin.icons.icon name="edit" class="w-5 h-5"/>
                                </a>
                                {{--                                <a href="{{ url(route('users-edit', $item['id'])) }}" class="fill-blue-primary hover:fill-red-primary duration-100">--}}
                                {{--                                <x-admin.icons.icon name="more" class="w-5 h-5"/>--}}
                                {{--                                </a>--}}
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>
                        <div class="flex checkbox-field"></div>
                    </th>
                    <th>نام و نام خانوادگی</th>
                    <th>نقش</th>
                    <th>تاریخ ثبت نام</th>
                    <th class="text-center">
                        <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                    </th>
                </tr>
                </tfoot>
            </table>

            <div class="mt-4 flex w-full items-center justify-between">
                <div>{{$users->links('vendor.pagination.default-numeric')}}</div>
                <div class="text-gray-stroke text-[12px]">
                    نمایش موارد {{ $users->firstItem() }} تا {{ $users->lastItem() }}
                    از {{ $users->total() }} مورد (صفحه {{ $users->currentPage() }}
                    از {{ $users->lastPage() }})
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
