<?php

namespace Modules\JobHistory\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use MojtabaaHN\PersianNumberToWords\Dictionary;
use MojtabaaHN\PersianNumberToWords\PersianNumberToWords;
use Morilog\Jalali\Jalalian;

class JobHistory extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'job_history';
    protected $fillable = [
        'resume_id',
        'job_title',
        'company_name',
        'from_year',
        'from_month',
        'to_year',
        'to_month',
        'on_working',
    ];

    public function getDurationLabelAttribute()
    {
        $dictionary = new Dictionary();

        $converter = new PersianNumberToWords($dictionary);

        $fromYear = $this->from_year;
        $fromMonth = $this->from_month;

        // اگر on_working فعال باشد از تاریخ فعلی استفاده میکنیم
        $toDate = isset($this->on_working) && (int)$this->on_working
            ? Carbon::createFromDate(Jalalian::now()->getYear(), Jalalian::now()->getMonth())
            : Carbon::createFromDate($this->to_year, $this->to_month, 2);

        $fromDate = Carbon::createFromDate($fromYear, $fromMonth, 1);

        // بررسی معتبر بودن تاریخها
        if ($toDate->lt($fromDate)) {
            return 'تاریخ نامعتبر';
        }

        // محاسبه کل ماههای همکاری
        $totalMonths = $fromDate->diffInMonths($toDate);

        // حالت خاص: کمتر از ۱۲ ماه
        if ($totalMonths < 12) {
            return 'حدود ۱ سال';
        }

        // محاسبه سال و ماه باقیمانده
        $years = floor($totalMonths / 12);
        $remainingMonths = $totalMonths % 12;

        // گرد کردن به بالا برای ۶ ماه یا بیشتر
        if ($remainingMonths >= 6) {
            $years += 1;
            return "حدود {$converter->convert($years)} سال";
        }

        // نمایش بر اساس شرایط
        return $remainingMonths > 0
            ? "حدود {$converter->convert($years)} سال" // کمتر از ۶ ماه باقیمانده
            : "{$converter->convert($years)} سال";      // مدت دقیق
    }
}
