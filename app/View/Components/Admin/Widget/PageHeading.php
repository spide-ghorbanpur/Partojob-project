<?php

namespace App\View\Components\Admin\Widget;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PageHeading extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $title = '',
        public string $class = '',
        public array $breadcrumb = [],
    )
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
                    'file-manager' => array_push($renderBreadcrumb,['name' => 'مدیریت فایل ها', 'url' => 'admin/file-manager']),
                    'setting' => array_push($renderBreadcrumb,['name' => 'تنظیمات', 'url' => '']),
                    'general-setting' => array_push($renderBreadcrumb,['name' => 'تنظیمات عمومی', 'url' => 'admin/setting/general']),
                    'article' => array_push($renderBreadcrumb,['name' => 'مقالات', 'url' => 'admin/article']),
                    'article-create' => array_push($renderBreadcrumb,['name' => 'افزودن مقاله', 'url' => 'admin/article/create']),
                    'article-categories' => array_push($renderBreadcrumb,['name' => 'دسته بندی', 'url' => 'admin/article/category']),
                    'article-categories-create' => array_push($renderBreadcrumb,['name' => 'افزودن دسته بندی', 'url' => 'admin/article/categories/create']),
                    'job-group' => array_push($renderBreadcrumb,['name' => 'گروه شغلی', 'url' => 'admin/resources/job-group']),
                    'job-group-create' => array_push($renderBreadcrumb,['name' => 'افزودن گروه شغلی', 'url' => 'admin/resources/job-group/create']),
                    'contract-type' => array_push($renderBreadcrumb,['name' => 'نوع قرارداد', 'url' => 'admin/resources/contract-type']),
                    'page-editor' => array_push($renderBreadcrumb,['name' => 'ویرایشگر برگه', 'url' => 'admin/editor']),
                    default => []
                };
            }
        }

        $this->breadcrumb = $renderBreadcrumb;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.widget.page-heading');
    }
}
