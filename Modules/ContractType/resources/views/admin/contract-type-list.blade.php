<div x-data="AlpineSelect()">
    <x-admin.widget.page-heading title="نوع قرارداد" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="لیست نوع قرارداد" class="widget-with-padding">
        @if(count($ContractType))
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
                    <a href="{{ url(route('resources.contract_type.create')) }}" wire:navigate class="text-white bg-blue-primary p-2 px-4 rounded-[6px] text-[13px] hover:saturate-[.7] duration-100">ایجاد نوع قرارداد</a>
                </div>
            </div>

            <table class="tableview">
                <thead>
                <tr>
                    <th>
                    </th>
                    <th>عنوان</th>
                    <th class="text-center">
                        <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach ($ContractType as $item)
                    <tr>
                        <td class="text-center">
                            <div class="flex"><input wire:key="checkbox-{{$item['id']}}" type="checkbox" wire:model="items.{{$item['id']}}" x-bind:checked="selectall"/></div>
                        </td>
                        <td class="cursor-pointer hover:text-blue-primary" href="{{url(route('resources.contract_type.edit', $item['id']))}}" wire:navigate>{{ $item['title'] }}</td>
                        <td>
                            <div class="flex gap-3">
                                <a href="{{ url(route('resources.contract_type.edit', $item['id'])) }}" wire:navigate class="fill-blue-primary hover:fill-red-primary duration-100">
                                    <x-admin.icons.icon name="edit" class="w-5 h-5"/>
                                </a>

                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>
                    </th>
                    <th>عنوان</th>
                    <th class="text-center">
                        <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                    </th>
                </tr>
                </tfoot>
            </table>

            <div class="mt-4 flex w-full items-center justify-between">
                <div>{{$ContractType->links('vendor.pagination.default-numeric')}}</div>
                <div class="text-gray-stroke text-[12px]">
                    نمایش موارد {{ $ContractType->firstItem() }} تا {{ $ContractType->lastItem() }}
                    از {{ $ContractType->total() }} مورد (صفحه {{ $ContractType->currentPage() }}
                    از {{ $ContractType->lastPage() }})
                </div>
            </div>
        @else
            <div class="text-center flex flex-col gap-4 justify-center p-10">
                <x-admin.widget.empty-state-table :url='route("resources.contract_type.create")'/>
            </div>
        @endif
    </x-admin.widget.widget>
</div>
