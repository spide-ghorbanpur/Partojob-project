<div>
    <x-admin.widget.page-heading title="مدیریت فایل ها" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="فایل های بارگذاری شده" class="widget-with-padding">
        @if(count($Files))
            <div class="flex items-center justify-between mb-4">
                <div></div>
                <div class="flex gap-2 items-center">
                    <a href="{{ url(route('file-manager-upload')) }}" wire:navigate class="text-white bg-blue-primary p-2 px-4 rounded-[6px] text-[13px] hover:saturate-[.7] duration-100">آپلود رسانه</a>
                </div>
            </div>
            <table class="tableview">
                <thead>
                <tr>
                    {{--                    <th>--}}
                    {{--                        --}}{{--                        <div class="flex"><input type="checkbox" @click="selectall=!selectall" x-bind:checked="selectall"/></div>--}}
                    {{--                    </th>--}}
                    <th>نام فایل</th>
                    <th>لینک</th>
                    <th class="text-center">
                        <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach ($Files as $item)
                    <tr>
                        {{--                        <td class="text-center">--}}
                        {{--                            <div class="flex"><input wire:key="checkbox-{{$item['id']}}" type="checkbox" wire:model="items.{{$item['id']}}"/></div>--}}
                        {{--                        </td>--}}
                        <td class="w-full cursor-pointer hover:text-blue-primary fill-gray-stroke hover:fill-blue-primary" href="{{url(route('file-manager-show', $item['id']))}}" wire:navigate>@if($item['file_type'] === 'image')
                                <x-admin.icons.icon name="gallery" class="w-5 h-5 inline-block"/>
                            @endif <span style="">{{ $item['org_name'] }}</span></td>
                        <td class="w-[1%] cursor-pointer fill-blue-primary hover:fill-red-primary duration-100 text-center" onclick="navigator.clipboard.writeText('{{ url( $item['thumbnail']['path'] . '')  }}')" @click="Toaster.success('آدرس رسانه کپی شد!')">
                            <x-admin.icons.icon name="copy" class="w-5 h-5 inline-block"/>
                        </td>
                        <td>
                            <div class="flex gap-3">
                                <a href="{{ url(route('file-manager-show', $item['id'])) }}" class="fill-blue-primary hover:fill-red-primary duration-100">
                                    <x-admin.icons.icon name="more" class="w-5 h-5"/>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    {{--                    <th>--}}
                    {{--                        --}}{{--                        <div class="flex checkbox-field"><input type="checkbox" @click="selectall=!selectall" x-bind:checked="selectall"/></div>--}}
                    {{--                    </th>--}}
                    <th>نام فایل</th>
                    <th>لینک</th>
                    <th class="text-center">
                        <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                    </th>
                </tr>
                </tfoot>
            </table>

            <div class="mt-4 flex w-full items-center justify-between">
                <div>{{$Files->links('vendor.pagination.default-numeric')}}</div>
                <div class="text-gray-stroke text-[12px]">
                    نمایش موارد {{ $Files->firstItem() }} تا {{ $Files->lastItem() }}
                    از {{ $Files->total() }} مورد (صفحه {{ $Files->currentPage() }}
                    از {{ $Files->lastPage() }})
                </div>
            </div>
        @else
            <div class="text-center flex flex-col gap-4 justify-center p-10">
                <x-admin.widget.empty-state-table :url='"file-manager/upload"'/>
            </div>
        @endif
    </x-admin.widget.widget>
</div>
