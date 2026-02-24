document.addEventListener('DOMContentLoaded', () => {
    const otpEle = document.getElementById('otp');
    const inputs = [...otpEle.querySelectorAll('input')];

    const handleKeyDown = (e) => {
        const {target} = e;
        const currentValue = target.value;
        const index = inputs.indexOf(target);
        switch (e.key) {
            case 'ArrowDown':
                target.value = (currentValue === '' || !/^[0-9]{1}$/.test(currentValue))
                    ? 0
                    : Math.max(parseInt(currentValue, 10) - 1, 0);
                break;
            case 'ArrowUp':
                target.value = (currentValue === '' || !/^[0-9]{1}$/.test(currentValue))
                    ? 0
                    : Math.min(parseInt(currentValue, 10) + 1, 9);
                break;
            default:
                if (!/^[0-9]{1}$/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete') {
                    e.preventDefault();
                }
                break;
        }
    };

    const handleKeyUp = (e) => {
        const index = inputs.indexOf(e.target);
        switch (e.key) {
            case '0':
            case '1':
            case '2':
            case '3':
            case '4':
            case '5':
            case '6':
            case '7':
            case '8':
            case '9':
            case 'ArrowRight':
                if (index < inputs.length - 1) {
                    // Jump to the next field
                    inputs[index + 1].focus();
                }
                break;
            case 'ArrowLeft':
            case 'Backspace':
                if (index > 0) {
                    // Jump to the previous field
                    inputs[index - 1].focus();
                }
                break;
            case 'Home':
                // Jump to the first field
                inputs[0].focus();
                break;
            case 'End':
                // Jump to the first field
                inputs[inputs.length - 1].focus();
                break;
            default:
                break;
        }
    };

    const handlePaste = (e) => {
        e.preventDefault();

        const pastedValue = (e.clipboardData || window.clipboardData).getData(
            "text"
        );
        const otpLength = inputs.length;

        for (let i = 0; i < otpLength; i++) {
            if (i < pastedValue.length) {
                inputs[i].value = pastedValue[i];
            } else {
                inputs[i].value = "";
            }
        }
    };

    const handleFocus = (e) => {
        e.target.select();
    };

    inputs.forEach((input) => {
        input.addEventListener('keydown', handleKeyDown);
        input.addEventListener('keyup', handleKeyUp);
        input.addEventListener('focus', handleFocus);
        input.addEventListener('paste', handlePaste);
    });

    var timeLeft = 0;
    var elem = document.getElementById('timer');

    var timerId = setInterval(countdown, 1000);

    function countdown() {
        if (timeLeft == 0) {
            elem.innerHTML = 'کد را دریافت نکرده اید؟ <form wire:submit.prevent="otpResend"><button className="text-blue-primary">ارسال مجدد</button wire:offline.attr="disabled"></form>';
            clearTimeout(timerId);
            doSomething();
        } else {
            elem.innerHTML = '<span class="font-bold text-blue-primary">00:' + timeLeft + '</span>' + " تا ارسال مجدد کد تایید";
            timeLeft--;
        }
    }
});
