<div x-data="AlpineSelect()">
    <x-admin.widget.page-heading title="لیست برگه" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="لیست برگه" class="widget-with-padding">
        <table class="tableview">
            <thead>
            <tr>
                <th class="!w-full">برگه</th>
                <th class="text-center">
                    <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                </th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="cursor-pointer hover:text-blue-primary" href="{{url(route('admin.editor.home-page'))}}" wire:navigate>صفحه نخست</td>
                <td>
                    <div class="flex gap-3">
                        <a href="{{url(route('admin.editor.home-page'))}}" wire:navigate class="fill-blue-primary hover:fill-red-primary duration-100">
                            <x-admin.icons.icon name="edit" class="w-5 h-5"/>
                        </a>
                        <a target="_blank" href="{{ url('/') }}" class="fill-blue-primary hover:fill-red-primary duration-100">
                            <x-admin.icons.icon name="more" class="w-5 h-5"/>
                        </a>
                    </div>
                </td>
            </tr>
            </tbody>
            <tfoot>
            <tr>
                <th>برگه</th>
                <th class="text-center">
                    <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                </th>
            </tr>
            </tfoot>
        </table>
    </x-admin.widget.widget>
</div>
