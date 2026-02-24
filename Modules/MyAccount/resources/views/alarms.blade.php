<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">پیام ها</div>
            </div>
        </div>

        <div>
            <table id="example" class="table table-striped" style="width:100%">
                <thead class="bg-gray-100">
                <tr>

                    <th class="p-2 border text-left text-sm md:text-base  text-center">پیام </th>
                    <th class="p-2 border text-left text-sm md:text-base  text-center">    تاریخ  </th>
                </thead>
                <tbody>
                @foreach (\Modules\Alarm\Models\Alarm::where('user_id',auth()->user()->id)->orderBy('id','desc')->get() as $item)
                    @php
                        $item->status = 1;
                        $item->save();



                    @endphp
                    <tr class="hover:bg-gray-50">

                        <td class="p-2 cursor-pointer hover:text-blue-primary whitespace-nowrap text-sm md:text-base text-center"  >
                            {{ $item->body  }}
                        </td>
                        <td class="p-2 cursor-pointer hover:text-blue-primary whitespace-nowrap text-sm md:text-base text-center"  >
                            {{ \Morilog\Jalali\Jalalian::forge($item['created_at'])->format('H:i - Y/m/d') }}
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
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
        $(document).ready(function () {
            $('#example').DataTable({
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
