<?php

namespace Modules\WebPages\Livewire\WebPages\Widget;

use Livewire\Component;
use Modules\Company\Models\Company;

class CompaniesCarousel extends Component
{
    public function render()
    {
        $Companies = Company::query()
            ->where('slug', '!=', '')
            ->orderBy('created_at', 'DESC')
            ->paginate(10)
            ->through(function ($company) {
                $FileManagerResource = resolve('FileManagerResource');
                return [
                    'id' => $company->id,
                    'name' => $company->name,
                    'subtitle' => $company->subtitle,
                    'slug' => $company->slug,
                    'personnel' => $company->personnel,
                    'advertisements_count' => $company->advertisements->count(),
                    'desc' => \Illuminate\Support\Str::limit(htmlspecialchars(trim(html_entity_decode(strip_tags($company->biography)))), 160, '...'),
                    'avatar' => $FileManagerResource->getImage($company->avatars_tbl, 'small', 'assets/images/panel/avatar-company.svg'),
                ];
            });

        return view('webpages::web-pages.widget.companies-carousel', [
            'Companies' => $Companies,
        ]);
    }
}
