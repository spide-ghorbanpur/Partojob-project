<?php

namespace Modules\Advertisements\app\Providers\Advertisements\Services;

use App\Models\User;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Modules\Advertisements\Models\Advertisements;
use Morilog\Jalali\Jalalian;

class AdvertisementsResourceService
{
    public function create($Data)
    {
        $Data['user_id'] = auth()->id();
        $Data['company_id'] = User::find($Data['user_id'])->company->id;
        $Data['work_experience_id'] = $this->getSelectValue($Data['work_experience_id'] ?? 1);
        $Data['education_id'] = $this->getSelectValue($Data['education_id'] ?? 1);
        $Data['gender'] = $this->getSelectValue($Data['gender'] ?? 1);
        $Data['military_id'] = $this->getSelectValue($Data['military_id'] ?? 1);

        if (!empty($Data['slug'])) {
            $Data['slug'] = SlugService::createSlug(Advertisements::class, 'slug', strtolower($Data['slug']));
        } else {
            $Data['slug'] = SlugService::createSlug(Advertisements::class, 'slug', strtolower($Data['title']));
        }

        if (!isset($Data['status'])) {
            $Data['status'] = 'pre_publishing';
        } else {
            $Data['status'] = $this->getSelectValue($Data['status'] ?? null);

            if ($Data['status'] = 'published') {
                $Data['published_at'] = date('Y-m-d H:i:s');
                $Data['expire_at'] = (new \DateTime('+30 days'))->format('Y-m-d H:i:s');
            }
        }

        $Result = Advertisements::create($Data);

        return $Result;
    }

    public function update($Data)
    {
        $Data['work_experience_id'] = $this->getSelectValue($Data['work_experience_id'] ?? 1);
        $Data['education_id'] = $this->getSelectValue($Data['education_id'] ?? 1);
        $Data['gender'] = $this->getSelectValue($Data['gender'] ?? 1);
        $Data['military_id'] = $this->getSelectValue($Data['military_id'] ?? 1);

        $Model = Advertisements::find($Data['id']);

        if (empty($Data['slug'])) {
            $Data['slug'] = SlugService::createSlug(Advertisements::class, 'slug', strtolower($Data['title']));
        } else {
            if ($Model['slug'] != $Data['slug']) {
                $Data['slug'] = SlugService::createSlug(Advertisements::class, 'slug', strtolower($Data['slug']));
            }
        }


        if (isset($Data['status']) && $Data['status'] != $Model['status']) {
            if ($Model['status'] != 'published' && $Data['status'] == 'published') {
                $Data['published_at'] = date('Y-m-d H:i:s');
                $Data['expire_at'] = (new \DateTime('+30 days'))->format('Y-m-d H:i:s');
                if ($Model['expire_at']) {
                    $Data['renew_count'] = $Model['renew_count'] + 1;
                }
            }
        }

        $Model->update($Data);

        return $Model;
    }

    public function translateStatus($status)
    {
        return match ($status) {
            'published' => 'منتشر شده',
            'draft' => 'پیش نویس',
        };
    }

    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : $value;
    }
}
