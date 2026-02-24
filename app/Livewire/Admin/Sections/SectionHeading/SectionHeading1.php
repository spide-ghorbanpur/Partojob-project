<?php

namespace App\Livewire\Admin\Sections\SectionHeading;

use Livewire\Component;

class SectionHeading1 extends Component
{
    public $title = '';
    public $class = '';
    public $breadcrumb = [];

    public function mount()
    {
        $renderBreadcrumb = [];
        if ($this->breadcrumb) {
            foreach ($this->breadcrumb as $item) {
                 match ($item) {
                    'home' => array_push($renderBreadcrumb,['name' => 'خانه', 'url' => '/']),
                    'dashboard' => array_push($renderBreadcrumb,['name' => 'پیشخوان', 'url' => 'admin']),
                    'dashboard2' => array_push($renderBreadcrumb,['name' => 'میزکار', 'url' => 'admin']),
                    'users' => array_push($renderBreadcrumb,['name' => 'کاربران', 'url' => 'admin/users']),
                    'user-edit' => array_push($renderBreadcrumb,['name' => 'ویرایش کاربر', 'url' => 'admin/users']),
                    'user-create' => array_push($renderBreadcrumb,['name' => 'افزودن کاربر', 'url' => 'admin/users/create']),
                    'article' => array_push($renderBreadcrumb,['name' => 'مقالات', 'url' => 'admin/article']),
                    'article-create' => array_push($renderBreadcrumb,['name' => 'افزودن مقاله', 'url' => 'admin/article/create']),
                    'article-categories' => array_push($renderBreadcrumb,['name' => 'دسته بندی', 'url' => 'admin/article/categories']),
                    'article-categories-create' => array_push($renderBreadcrumb,['name' => 'افزودن دسته بندی', 'url' => 'admin/article/categories/create']),
                    default => []
                };
            }
        }

        $this->breadcrumb = $renderBreadcrumb;
    }

    public function render()
    {
        return view('admin.sections.section-heading.section-heading1');
    }
}
