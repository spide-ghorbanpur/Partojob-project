<div class="sticky top-5">
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px]">
        <div class="p-5 lg:p-7">
            <div class="flex items-center justify-around mb-6">
                <div>
                    <a href="{{ url(route('panel.account.security')) }}" wire:navigate class="relative group">
                        <x-web-pages.icons.icon name="lock" class="w-[17px] h-[17px] stroke-blue-600 group-hover:stroke-red-400 duration-200" stroke="2"/>
                        <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100">پشتیبانی</span>
                    </a>
                </div>
                <div class="relative">
                    <img wire:key="avatar-{{ time() }}" class="rounded-[20px] relative z-[1]" width="54" src="{{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["side_avatar"]) : $Avatar['path'] : $Avatar }}" srcset="{{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["side_avatar"]) : $Avatar['path'] : $Avatar }} 1x, {{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["side_avatar@2x"]) : $Avatar['path'] : $Avatar }} 2x" alt="{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}">
                    <img class="rounded-[20px] blur-[10px] opacity-50 absolute right-0 top-2 scale-95" width="54" src="{{ is_array($Avatar) ? isset($Avatar["sizes"]) ? asset($Avatar["sizes"]["side_avatar"]) : $Avatar['path'] : $Avatar }}" alt="">
                </div>
                <div>
                    <a href="{{ url(route('logout')) }}" class="relative group">
                        <x-web-pages.icons.icon name="logout" class="w-[17px] h-[17px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/>
                        <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100">خروج</span>
                    </a>
                </div>
            </div>

            <div class="flex flex-col items-center">
                <div class="text-[16px] lg:text-[19px] font-bold text-blue-600 mb-2">
                    @if(!empty( auth()->user()->company->name))
                  {{ auth()->user()->company->name }}
                        @else
                        {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                        @endif

                </div>
            </div>

            <div class="h-[1px] w-full bg-gray-300 my-4"></div>

            <div class="flex flex-col pt-1 font-bold text-blue-600 gap-1">
                <div>
                    <a href="{{ url(route('panel.account.alarms')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.account.alarms') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="chat" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span  style="position: relative" class="">    پیام ها

                                <span style="position: absolute;
  right: 140px;
  top: -2px;" class="inline-block bg-blue-500 text-red-400 text-xs font-semibold px-2 py-1 rounded-full">
 {{ \Modules\Alarm\Models\Alarm::where('user_id',auth()->user()->id)->where('status',0)->orderBy('id','desc')->count() }}
</span>


                                </span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>


                @role('job_seeker')
                <div>
                    <a href="{{ url(route('panel.resume.builder')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.resume.builder') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                            <span class="flex items-center gap-[14px]">
                                <span><x-web-pages.icons.icon name="personal" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                                <span class="">رزومه من</span>
                            </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>
                <div>
                    <a href="{{ url(route('panel.jobseeker.partoyar.list')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.jobseeker.partoyar.list')  ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">  پرتویار</span>
                        </span>
                        <span><x-web-pages.icons.icon name="file" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>
                <div>
                    <a href="{{ url(route('advertisements')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">مشاغل پیشنهاد شده</span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>
                @endrole

                @role('employer')
                <div>
                    <a href="{{ url(route('panel.my-advertisements.list')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.my-advertisements.list') || Request::routeIs('panel.advertisements*') || Request::routeIs('panel.resume-received*') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">آگهی های شغلی من</span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>



                <div>
                    <a href="{{ url(route('panel.company.edit')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.company.edit') || Request::routeIs('panel.company*') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">پروفایل مرکز</span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>

                <div>
                    <a href="{{ url(route('panel.employer.partoyar.list')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.employer.partoyar.list')  ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">  پرتویار</span>
                        </span>
                        <span><x-web-pages.icons.icon name="file" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>


                <div>
                    <a href="{{ url(route('panel.my-teams.list')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.my-teams.list') || Request::routeIs('panel.teams*') || Request::routeIs('panel.resume-received*') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">همکاران ما</span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>
                @endrole
                <div>
                    <a href="{{ url(route('panel.account.security')) }}" wire:navigate class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel.account.security') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="lock" stroke="2" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">تنظیمات امنیتی</span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>
                <div>
                    <a href="{{ url(route('logout')) }}" class="flex items-center justify-between duration-200 p-2.5 rounded-[5px] {{ Request::routeIs('panel') ? 'bg-blue-400/10' : 'hover:text-red-400 group' }}">
                        <span class="flex items-center gap-[14px]">
                            <span><x-web-pages.icons.icon name="logout" class="w-[18px] h-[18px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span>
                            <span class="">خروج از حساب</span>
                        </span>
                        <span><x-web-pages.icons.icon name="arrow-left" class="w-1 h-[7px] fill-gray-400 group-hover:fill-red-400/40 ml-1 duration-200 group-hover:ml-0"/></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
