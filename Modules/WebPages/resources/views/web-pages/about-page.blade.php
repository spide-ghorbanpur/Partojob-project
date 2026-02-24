<!-- contact.blade.php -->
<div class="container">
<div class="min-h-screen  flex items-center justify-center bg-gradient-to-br from-sky-100 to-emerald-100 p-6" style="margin-top: 100px;" dir="rtl">
    <div class="w-full max-w-5xl">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold   mb-2" style="font-size: 20px">درباره ما  </h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
            <hr>
            <!-- Address -->
            <div class="bg-white p-8 rounded-2xl   transition-all duration-300 group">
                <div class="flex flex-col items-center text-center gap-4" style="font-size: 20px">
                    <p class="  leading-6 whitespace-pre-line" style="text-align: justify;color: rgb(62, 77, 89);">
                        {!! nl2br( (\Modules\AppSetting\Models\AppSetting::where('meta_key','about')->first())->meta_value)  !!}
                    </p>
                 </div>
            </div>



        </div>
    </div>
</div>
</div>
