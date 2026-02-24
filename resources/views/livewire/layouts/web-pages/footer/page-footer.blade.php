<footer class="print:hidden">
    <div class="bg-gray-600 text-white py-[64px] pb-[70px] relative">
        <div class="container">
            <div class="xl-pt-0 pt-20 flex xl:flex-row flex-col xl:gap-[84px] gap-[60px] justify-between">
                <div class="flex lg:flex-row flex-col gap-[84px] justify-between">
                    <div class="-mt-3">
                        <div class="flex justify-between items-center mb-[20px]">
                            <div>
                                <img src="{{ asset('assets/images/logos/parto-job-white.svg') }}" alt="پرتوجاب">
                            </div>

                        </div>

                        <div class="font-semibold leading-[2.38] text-justify" style="text-align-last: center"> بانک آزمون و استخدام ایران</div>
                    </div>

                </div>
                <div class="flex-none xl:w-[390px]">
                    <div class="flex justify-between xl:mb-9 mb-2">
                        <div class="text-[15px] font-semibold">چگونه به پرتوجاب اعتماد کنیم</div>
                        <div>
                            <x-web-pages.icons.icon name="info" class="w-4 h-4 stroke-white"/>
                        </div>
                    </div>

                    <div class="font-semibold leading-[2.38] font-IranSansNum xl:mb-7 mb-2"> پرتوجاب، محصول شرکت تله رادیولوژی پیشرو طب ونداد، فعال در حوزهٔ تصویربرداری پزشکی میباشد</div>

                    <div class="bg-white rounded-[5px] flex items-center gap-6 p-1 px-8 justify-between mb-10 relative">
                    <img style="margin: 0px auto !important;;"  class="mx-auto" alt="image 1" src="{{ asset('assets/images/web-pages/logos/image-1.png') }}">

                    </div>

                    <div class="flex justify-between items-center gap-7">
                        <div><a href="#" class="opacity-60 duration-200 hover:opacity-100">
                                <x-web-pages.icons.icon name="whatsapp" class="w-[22px] h-[22px] stroke-white"/>
                            </a></div>
                        <div><a href="#" class="opacity-60 duration-200 hover:opacity-100">
                                <x-web-pages.icons.icon name="telegram" class="w-[22px] h-[22px] stroke-white"/>
                            </a></div>
                        <div><a href="#" class="opacity-60 duration-200 hover:opacity-100">
                                <x-web-pages.icons.icon name="x-social" class="w-[22px] h-[22px] stroke-white"/>
                            </a></div>
                        <div><a href="#" class="opacity-60 duration-200 hover:opacity-100">
                                <x-web-pages.icons.icon name="linkedin" class="w-[22px] h-[22px] stroke-white"/>
                            </a></div>
                        <div><a href="#" class="opacity-60 duration-200 hover:opacity-100">
                                <x-web-pages.icons.icon name="facebook" class="w-[22px] h-[22px] stroke-white"/>
                            </a></div>
                        <div><a href="#" class="opacity-60 duration-200 hover:opacity-100">
                                <x-web-pages.icons.icon name="instagram" class="w-[22px] h-[22px] stroke-white"/>
                            </a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-center right-0 top-0 absolute w-full pointer-events-none">
            <div class="absolute -top-[.5px] -ml-[1px]">
                <svg width="358" height="75" viewBox="0 0 358 75" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M0 0.100006H354.05H357.1C357.1 0.100006 346.569 0.100006 297.1 0.100006C252.376 0.100006 222.885 74.5 179.159 74.5C134.923 74.5 121.517 0.100006 62.1 0.100006C14.945 0.100006 0 0.100006 0 0.100006Z" fill="white"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M1 0.0999985L358.1 0.100006C358.1 0.100006 343.569 0.100006 294.1 0.100006C249.376 0.100006 223.885 70.1 180.159 70.1C135.923 70.1 122.517 0.100006 63.1 0.100006C15.945 0.100006 1 0.0999985 1 0.0999985Z" fill="{{ Request::routeIs('panel*') ? '#f7f9f9' : 'white' }}"/>
                </svg>

            </div>
            <div class="absolute right-0 top-0 w-full flex justify-center">
                <div class="w-[60px]">
                    <svg viewBox="0 0 113 105" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M56.1803 105C87.2057 105 112.361 81.4929 112.361 52.5C112.361 23.5071 87.2057 0 56.1803 0C25.155 0 0 23.5071 0 52.5C0 81.4929 25.155 105 56.1803 105C32.9114 105 14.0451 87.3696 14.0451 65.625C14.0451 43.8804 32.9114 26.25 56.1803 26.25C79.4493 26.25 98.3156 43.8804 98.3156 65.625C98.3156 87.3696 79.4493 105 56.1803 105Z" fill="#46C9CC"/>
                        <path d="M28.0902 78.75C28.0902 64.2536 40.6675 52.5 56.1803 52.5C71.6931 52.5 84.2705 64.2536 84.2705 78.75C84.2705 92.3428 73.1744 103.391 59.0126 104.731C65.411 103.507 70.2254 98.2197 70.2254 91.875C70.2254 84.6267 63.9367 78.75 56.1803 78.75C48.4239 78.75 42.1352 84.6267 42.1352 91.875C42.1352 98.2197 46.9496 103.507 53.348 104.731C39.1864 103.391 28.0902 92.3428 28.0902 78.75Z" fill="#044E8B"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="text-blue-600 flex justify-center right-0 bottom-0 absolute w-full">
            <div class="relative -bottom-[.5px] pointer-events-none">
                <svg width="127" height="34" viewBox="0 0 127 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.62939e-06 33.673H127C127 33.673 127 33.673 118.551 33.673C96.909 33.673 84.817 0.468002 64.075 0.468002C43.091 0.468002 36.732 33.673 8.97401 33.673C0 33.673 7.62939e-06 33.673 7.62939e-06 33.673Z" fill="{{ Request::routeIs('panel*') ? '#f7f9f9' : 'white' }}"/>
                </svg>
            </div>

            {{-- هشدار: از حذف یا تغییر در این نماد و یا پیوند آن جدا خود داری نمایید! --}}
            <img class="absolute rounded-full top-3 opacity-70 duration-200 hover:opacity-100 -mr-[1px]" width="40px" src="{{ asset('assets/images/deristech.jpeg') }}" alt="DerisTech">
            {{-- هشدار: از حذف یا تغییر در این نماد و یا پیوند آن جدا خود داری نمایید! --}}
        </div>
    </div>
    <div class="py-6 pb-5">
        <div class="sm:container">
            <div class="flex sm:flex-row gap-2 flex-col justify-between items-center text-[12px] text-[#7892a7]">
                <div class="text-center w-full sm:w-auto sm:text-start" >اين وبسايت متعلق به پرتوجاب مي باشد و تمامی حقوق آن محفوظ مي باشد.</div>
                {{-- هشدار: از حذف یا تغییر در این بخش جدا خود داری نمایید! --}}
                <div class="text-center w-full sm:w-auto sm:text-end" >با افتخار طراحی شده توسط پرتوجاب</div>
                {{-- هشدار: از حذف یا تغییر در این بخش جدا خود داری نمایید! --}}
            </div>
        </div>
    </div>
</footer>
