<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-4 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <div class="pointer-events-none z-[1] w-[34px] h-[34px] rounded-full bg-green-300 overflow-hidden relative before:absolute before:w-full before:h-full before:right-1/2 before:top-0 before:rounded-[17px] before:-rotate-[30deg] before:scale-110 before:bg-[#053964] before:opacity-10 flex items-center justify-center flex-col font-IranSansNum text-white shadow-[0px_2px_4px_0_rgba(145,168,186,0.52)]">
                        <span class="relative z-[2] drop-shadow-[0px_2px_5px_rgba(19,19,19,0.75)] text-[14px] font-bold">65</span>
                    </div>
                    <span class="hidden sm:block absolute text-[250px] font-[900] text-green-400 opacity-[.07] -right-[77px] -top-[145px]">%</span>
                </div>

                <div class="text-blue-600 font-[900] text-[17px]">رزومه من</div>
            </div>
            <div class="flex items-center gap-[11px]">
                <div><a href="#" target="_blank" class="group hover:text-red-400 duration-200 text-blue-600 font-bold p-1.5 px-6 border border-gray-200 hover:border-red-400/20 rounded-full flex items-center gap-4"><span><x-web-pages.icons.icon name="export" class="w-[13px] h-[13px] stroke-blue-600 group-hover:stroke-red-400 duration-200"/></span><span>مشاهده رزومه</span></a></div>
            </div>
        </div>
    </div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-4 sm:p-9 mb-5 overflow-hidden">
        <livewire:resume::widget.about-me/>
        <livewire:resume::widget.job-preferences />
        <livewire:resume::widget.basic-info />
        <livewire:resume::widget.contact-info />
        <livewire:resume::widget.job-history />
        <livewire:resume::widget.educations.education-history />
        <livewire:resume::widget.languages.languages /> 
        <livewire:resume::widget.biography-description />
        {{-- <livewire:resume::widget.job-preferences /> --}}
    </div>
  
    {{-- <div class="grid-container lg:block flex flex-col"> --}}
        {{-- <livewire:resume::widget.about-me/> --}}
        {{-- <livewire:resume::widget.job-preferences /> --}}
        {{-- <livewire:resume::widget.basic-info /> --}}
        {{-- <livewire:resume::widget.contact-info />
        <livewire:resume::widget.job-history />
        <livewire:resume::widget.educations.education-history />
        <livewire:resume::widget.languages.languages /> --}}
        {{-- <livewire:resume::widget.biography-description /> --}}
        {{-- <livewire:resume::widget.my-skills />--}}
    {{-- </div> --}}
</div>

@push('scripts')
    @once
        <script src="{{ asset('assets/plugins/masonry/masonry.pkgd.min.js') }}"></script>
        <script>
            function msnryLunch() {
                var msnry = new Masonry('.grid-container', {
                    itemSelector: '.grid-item',
                    columnWidth: '.grid-item',
                    gutter: 20,
                    horizontalOrder: false,
                    percentPosition: true,
                    originLeft: false,
                });
            };

            setTimeout(msnryLunch, 100);

            // پس از هر آپدیت Livewire
            Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
                succeed(() => {
                    setTimeout(msnryLunch, 1);
                });
            });

            window.addEventListener('resize', () => msnryLunch());

            document.addEventListener('livewire:navigated', function () {
                setTimeout(msnryLunch, 100)
            });
            window.addEventListener('initUpdate', event => {
                setTimeout(msnryLunch, 100)
            })

            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(msnryLunch, 100)
            });

            Livewire.on('initSomething', () => {
                setTimeout(msnryLunch, 100)
            })
        </script>
    @endonce
@endpush
