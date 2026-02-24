@section('title', 'تایید بازنشانی حساب کاربری')
<div class="py-9 px-5 sm:p-9 w-full sm:w-[400px]">
    <h4 class="font-bold text-[20px] text-gray-heading-text mb-1 leading-9">تایید بازنشانی حساب کاربری</h4>
    <p class="font-light sm:text-[15px] text-gray-heading-text leading-[30px] mb-6 font-IranSansNumFa">یک کد تأیید به <strong>{{ $username }}</strong> ارسال شد.<br/> لطفا کد تایید ارسال شده را در فیلد زیر وارد نمایید.</p>

    <div class="flex flex-col gap-4">

        <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:loading.attr="disabled" wire:submit="otpSubmit">
            <div class="inputs flex gap-2" dir="ltr" id="otp">
                <div>
                    <input autofocus type="tel" inputmode="numeric" pattern="[0-9]*"
                           wire:model="form.code1"
                           class="otp__input border w-full h-[50px] rounded-[5px] text-center text-[20px] font-semibold font-IranSansNumFa text-gray-heading-text"
                           maxlength="1"/>
                </div>
                <div>
                    <input type="tel" inputmode="numeric" pattern="[0-9]*"
                           wire:model="form.code2"
                           class="otp__input border w-full h-[50px] rounded-[5px] text-center text-[20px] font-semibold font-IranSansNumFa text-gray-heading-text"
                           maxlength="1"/>
                </div>
                <div>
                    <input type="tel" inputmode="numeric" pattern="[0-9]*"
                           wire:model="form.code3"
                           class="otp__input border w-full h-[50px] rounded-[5px] text-center text-[20px] font-semibold font-IranSansNumFa text-gray-heading-text"
                           maxlength="1"/>
                </div>
                <div>
                    <input type="tel" inputmode="numeric" pattern="[0-9]*"
                           wire:model="form.code4"
                           class="otp__input border w-full h-[50px] rounded-[5px] text-center text-[20px] font-semibold font-IranSansNumFa text-gray-heading-text"
                           maxlength="1"/>
                </div>
                <div>
                    <input type="tel" inputmode="numeric" pattern="[0-9]*"
                           wire:model="form.code5"
                           class="otp__input border w-full h-[50px] rounded-[5px] text-center text-[20px] font-semibold font-IranSansNumFa text-gray-heading-text"
                           maxlength="1"/>
                </div>
            </div>
            <div>
                <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="mb-1 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] w-full" ><span wire:loading.remove>بازنشانی حساب کاربری</span><span wire:loading>درحال بررسی</span></button>
            </div>
        </form>

        <div class="justify-center flex items-center gap-2 text-gray-text text-[15px]">
            <p class="font-IranSansNumFa" id="timer"></p>
        </div>
    </div>

    <script>
        function otpResend() {
            const otpEle = document.getElementById('otp');
            const inputs = [...otpEle.querySelectorAll('input')];

            // حرکت بین فیلدها (سازگار با موبایل)
            inputs.forEach((input, index) => {
                input.addEventListener("input", (e) => {
                    const value = e.target.value;

                    if (/^[0-9]$/.test(value)) {
                        // رفتن به فیلد بعدی
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                    } else {
                        e.target.value = "";
                    }
                });

                input.addEventListener("keydown", (e) => {
                    // بک اسپیس → رفتن به قبلی
                    if (e.key === "Backspace" && !input.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });

                input.addEventListener("paste", (e) => {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData("text");

                    for (let i = 0; i < inputs.length; i++) {
                        inputs[i].value = pasted[i] ?? "";
                    }
                });

                input.addEventListener("focus", (e) => e.target.select());
            });

            // تایمر
            var timeLeft = 120;
            var elem = document.getElementById("timer");

            var timerId = setInterval(countdown, 1000);

            function secondsToMinutesSeconds(totalSeconds) {
                const minutes = Math.floor(totalSeconds / 60);
                const seconds = totalSeconds % 60;
                return { minutes, seconds };
            }

            function countdown() {
                if (timeLeft === 0) {
                    elem.innerHTML =
                        'کد را دریافت نکرده اید؟ <form class="inline-block" wire:submit.prevent="otpResend" onsubmit="otpResend()"><button wire:offline.attr="disabled" wire:loading.attr="disabled" class="text-blue-primary"><span wire:loading.remove>ارسال مجدد</span><span wire:loading>در حال ارسال</span></button></form>';
                    clearInterval(timerId);
                } else {
                    const t = secondsToMinutesSeconds(timeLeft);
                    elem.innerHTML =
                        `<span class="font-bold text-blue-primary">${t.minutes}:${t.seconds}</span> تا ارسال مجدد کد تایید`;
                    timeLeft--;
                }
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            otpResend();
        });

        Livewire.on("initSomething", () => {
            otpResend();
        });
    </script>
</div>

