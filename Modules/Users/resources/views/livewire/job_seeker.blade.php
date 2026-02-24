<div x-data="AlpineSelect()">
    <x-admin.widget.page-heading title="لیست همکاران" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title="لیست همکاران" class="widget-with-padding">
        @if(count($users))
            <div class="flex flex-wrap gap-3 mb-3">

                <form action="">
                <div class="flex flex-wrap gap-3 mb-3">
                    @foreach($jobGroups as $item)
                        <div class="w-[120px] mt-2 flex items-center" style="margin-right: 25px;">
                            <input type="checkbox" {{ request()->input('jobGrouparr') ? in_array( $item->id ,request()->input('jobGrouparr') ) ?  'checked' : '' : '' }}  name="jobGrouparr[]" value="{{ $item->id }}">
                            <span class="ml-2">&nbsp;&nbsp;&nbsp;{{ $item->job_group_name }}</span>
                        </div>
                    @endforeach
                </div>

                <textarea
                 name="message"
                    class="w-full h-32 p-2 border rounded"
                    placeholder="پیام خود را بنویسید..."
                ></textarea>

                <button
                    type="submit" value="message" name="action"
                    class="mt-3 px-4 py-2 bg-blue-600 text-white rounded"
                >
                    ارسال
                </button>
                <button
                   type="submit" value="filter" name="action"
                    class="mt-3 px-4 py-2 bg-blue-600 text-white rounded"
                >
                    اعمال فیلتر
                </button>
                </form>
            </div>
            <hr>
            <div class="flex items-center justify-between mb-4 mt-5">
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

                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border text-center text-sm md:text-base">#</th>
                        <th class="p-2 border text-left text-sm md:text-base">نام و نام خانوادگی</th>
                        <th class="p-2 border text-left text-sm md:text-base">    شغل ها  </th>
                        <th class="p-2 border text-center text-sm md:text-base">تاریخ ثبت نام</th>
                        <th class="p-2 border text-center text-sm md:text-base">مشاهده رزومه</th>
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
                            <td class="p-2 cursor-pointer hover:text-blue-primary whitespace-nowrap text-sm md:text-base" wire:navigate>
                                {{  is_array($item['jobs']) ? implode(' , ',$item['jobs']) : ''}}
                            </td>

                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base font-IranSansNumFa">{{ $item['registerDate'] }}</td>
                            <td class="p-2 text-center whitespace-nowrap text-sm md:text-base">
                                <div class="flex gap-3 justify-center">
                                    <a href="{{ route('job_seeker.resume', array_merge(['id' => $item['id']], request()->all())) }}"  class="fill-blue-primary hover:fill-red-primary duration-100">
                                        <x-admin.icons.icon name="eye" class="w-5 h-5"/>
                                    </a>
                                </div>
                            </td>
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

@push('css')

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        /* استایل container Pagination دیتاتِیبل */
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 1em;
            margin-bottom: 20px;
            text-align: right; /* برای راست‌چین کردن می‌توانید left یا center هم بگذارید */
        }
        div.dataTables_wrapper div.dataTables_paginate {
            margin: 0;
            white-space: nowrap;
            text-align: right;
            margin-top: 20px;
        }
        /* استایل ul و li */
        .dataTables_wrapper .dataTables_paginate .pagination {
            justify-content: flex-end; /* راست‌چین */
            margin: 0;
        }

        .dataTables_wrapper .dataTables_paginate .pagination li.page-item {
            display: inline-block;
            margin-left: 2px;
        }

        .dataTables_wrapper .dataTables_paginate .pagination li.page-item a.page-link {
            color: #0d6efd; /* رنگ لینک‌ها */
            background-color: #fff;
            border: 1px solid #dee2e6;
            padding: 0.375rem 0.75rem;
            border-radius: 0.25rem;
            text-decoration: none;
        }

        .dataTables_wrapper .dataTables_paginate .pagination li.page-item.active a.page-link {
            background-color: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }

        .dataTables_wrapper .dataTables_paginate .pagination li.page-item.disabled a.page-link {
            color: #6c757d;
            pointer-events: none;
            cursor: default;
            background-color: #fff;
            border-color: #dee2e6;
        }
    </style>

    @endpush
@push('js')
    <!-- jQuery (DataTables نیاز دارد) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Bootstrap 5 JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            $('#example').DataTable({
                stateSave: false,
                "language": {
                    "sProcessing":   "در حال پردازش...",
                    "sLengthMenu":   "نمایش _MENU_ رکورد",
                    "sZeroRecords":  "هیچ رکوردی یافت نشد",
                    "sInfo":         "نمایش _START_ تا _END_ از _TOTAL_ رکورد",
                    "sInfoEmpty":    "نمایش 0 تا 0 از 0 رکورد",
                    "sInfoFiltered": "(فیلتر شده از _MAX_ رکورد)",
                    "sInfoPostFix":  "",
                    "sSearch":       "جستجو:",
                    "sUrl":          "",
                    "oPaginate": {
                        "sFirst":    "ابتدا",
                        "sPrevious": "قبلی",
                        "sNext":     "بعدی",
                        "sLast":     "آخر"
                    }
                }
            });
        });
    </script>
    @endpush
