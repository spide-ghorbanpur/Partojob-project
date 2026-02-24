<div class="h-screen fixed right-0 w-[280px] flex flex-col border-l border-dashed"   x-bind:class="!open ? 'show' : 'hide'">


    <a href="{{ url('') }}" class="p-[22px] flex justify-center mb-2">
        <img class="inline-block max-h-[50px] w-full h-full" src="{{asset('assets/images/logos/logo-symbol.svg')}}" alt="{{ config('app.name') }}">
    </a>
    <div class="overflow-hidden h-full relative">
        <div class="absolute bg-gradient-to-b from-gray-bg to-transparent right-0 duration-[1s] top-0 opacity-0 pointer-events-none w-full h-10" id="sidebar-shadow"></div>
        <div class="overflow-auto h-full px-[14px] scroll-hide text-[13px]" id="navigation-sidebar">
            <ul class="flex flex-col gap-2 [&>li>ul]:pr-[22px] [&>li>ul>li]:text-gray-stroke">
                <li>
                    <a wire:navigate href="{{ url(route('api.dashboard.index')) }}" class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ (Request::routeIs('dashboard')) ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="status-up" class="w-5 h-5"/></span>
                        <span>پیشخوان</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url(route('admin.advertisements.list')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ Request::routeIs('admin.advertisement*') ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="job" class="w-5 h-5"/></span>
                        <span>آگهی های شغلی</span>
                    </a>
                </li>

                <li x-data="{open:false}">
                    <div @click="open=!open" class="cursor-pointer flex items-center justify-between text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ Request::routeIs('admin.article*') ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span class="flex items-center gap-2">
                            <span><x-admin.icons.icon name="article" class="w-5 h-5"/></span>
                            <span>مقالات</span>
                        </span>
                        @if($commentsCount)
                            <span class="font-IranSansNumFa bg-gray-text/20 text-gray-text {{ Request::routeIs('admin.article*') ? '!bg-blue-primary/20 !text-blue-primary' : '' }} h-5 leading-[18px] pt-[2px] min-w-5 text-center px-1.5 rounded-[7px] text-[13px]">{{ $commentsCount }}</span>
                        @endif
                    </div>
                    <ul @if(Request::routeIs('admin.article*') ) x-data="{open:true}" @endif x-show="open" x-transition class="[&>li]:my-3">
                        <li><a href="{{ url(route('admin.article')) }}" wire:navigate class="flex items-center gap-3.5 group hover:text-blue-primary {{ Request::routeIs('admin.article*') && !Request::routeIs('admin.article.category*') && !Request::routeIs('admin.article.comments*') ? 'text-blue-primary [&>span:first-child]:bg-blue-primary' : '' }}"><span class="w-2 h-2 rounded-full bg-gray-stroke duration-100 group-hover:bg-blue-primary"></span><span>همه مقالات</span></a></li>
                        <li><a href="{{ url(route('admin.article.category')) }}" wire:navigate class="flex items-center gap-3.5 group hover:text-blue-primary {{ Request::routeIs('admin.article.category*') ? 'text-blue-primary [&>span:first-child]:bg-blue-primary' : '' }}"><span class="w-2 h-2 rounded-full bg-gray-stroke duration-100 hover:text-blue-primary group-hover:bg-blue-primary"></span><span>دسته بندی</span></a></li>
                        <li><a href="{{ url(route('admin.article.comments')) }}" wire:navigate class="flex items-center gap-3.5 group hover:text-blue-primary {{ Request::routeIs('admin.article.comments*') ? 'text-blue-primary [&>span:first-child]:bg-blue-primary' : '' }}"><span class="w-2 h-2 rounded-full bg-gray-stroke duration-100 group-hover:bg-blue-primary"></span><span>دیدگاه کاربران</span>@if($commentsCount)
                                    <span class="font-IranSansNumFa bg-gray-text/20 text-gray-text {{ Request::routeIs('admin.article.comments*') ? '!bg-blue-primary/20 !text-blue-primary' : '' }} h-5 leading-[18px] pt-[2px] min-w-5 text-center px-1.5 rounded-[7px] text-[13px]">{{ $commentsCount }}</span>
                                @endif</a></li>
                    </ul>
                </li>

                <li>
                    <a href="{{ url(route('admin.partoyar.list')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ (request()->is('admin/partoyar/list')) ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="article" class="w-5 h-5"/></span>
                        <span>پرتویار - آگهی ها</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url(route('admin.partoyar.jobseeker.list')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ (request()->is('admin/partoyar/jobseeker/list')) ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="article" class="w-5 h-5"/></span>
                        <span>پرتویار - بانک اطلاعاتی</span>
                    </a>
                </li>


                <li x-data="{open:false}">
                    <div @click="open=!open" class="cursor-pointer flex items-center justify-between text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ Request::routeIs('resources*') ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span class="flex items-center gap-2">
                            <span><x-admin.icons.icon name="data" class="w-5 h-5"/></span>
                            <span>مدیریت منابع</span>
                        </span>
                    </div>
                    <ul @if((Request::routeIs('resources*'))) x-data="{open:true}" @endif x-show="open" x-transition class="[&>li]:my-3">
                        <li><a href="{{ url(route('resources.job_group.list')) }}" wire:navigate class="flex items-center gap-3.5 group hover:text-blue-primary {{ Request::routeIs('resources.job_group*') ? 'text-blue-primary [&>span:first-child]:bg-blue-primary' : '' }}"><span class="w-1.5 h-1.5 rounded-full bg-gray-stroke duration-100 group-hover:bg-blue-primary"></span><span>گروه های شغلی</span></a></li>
                        <li><a href="{{ url(route('resources.contract_type.list')) }}" wire:navigate class="flex items-center gap-3.5 group hover:text-blue-primary {{ Request::routeIs('resources.contract_type*') ? 'text-blue-primary [&>span:first-child]:bg-blue-primary' : '' }}"><span class="w-1.5 h-1.5 rounded-full bg-gray-stroke duration-100 group-hover:bg-blue-primary"></span><span>نوع قرارداد</span></a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ url(route('file-manager')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ Request::routeIs('file-manager*') ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="folder-open" class="w-5 h-5"/></span>
                        <span>مدیریت فایل</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url(route('admin.list')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ (request()->is('admin/admin/list')) ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="user" class="w-5 h-5"/></span>
                        <span>مدیران</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url(route('employer.list')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ (request()->is('admin/employer/list')) ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="user" class="w-5 h-5"/></span>
                        <span>کارفرما(مرکز)</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url(route('job_seeker.list')) }}" wire:navigate class="cursor-pointer flex items-center gap-2 text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ (request()->is('admin/job_seeker/list')) ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span><x-admin.icons.icon name="user" class="w-5 h-5"/></span>
                        <span>همکاران</span>
                    </a>
                </li>


                <li x-data="{open:false}">
                    <div @click="open=!open" class="cursor-pointer flex items-center justify-between text-gray-stroke fill-gray-stroke hover:text-blue-primary hover:fill-blue-primary p-3 px-4 duration-100 rounded-[7px] {{ request()->is('admin/setting*') ? '!fill-blue-primary bg-blue-primary/10 !text-blue-primary' : '' }}">
                        <span class="flex items-center gap-2">
                            <span><x-admin.icons.icon name="setting" class="w-5 h-5"/></span>
                            <span>تنظیمات</span>
                        </span>
                    </div>
                    <ul @if((request()->is('admin/setting*'))) x-data="{open:true}" @endif x-show="open" x-transition class="[&>li]:my-3">
                        <li><a href="{{ url(route('general-setting')) }}" wire:navigate class="flex items-center gap-3.5 group {{ Request::routeIs('general-setting*') ? 'text-blue-primary [&>span:first-child]:bg-blue-primary' : '' }}"><span class="w-2 h-2 rounded-full bg-gray-stroke duration-100 group-hover:bg-blue-primary"></span><span>تنظیمات عمومی</span></a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
    <div dir="ltr" class="text-center flex justify-center items-center gap-2 text-[10px] p-2 text-gray-stroke pointer-events-none">
        <span>Deris tech CMS</span> <span class="bg-blue-bg text-blue-primary pt-0.5 px-1.5 rounded-[5px] -top-[1px] relative">v {{config('app.version')}}</span>
    </div>
</div>
