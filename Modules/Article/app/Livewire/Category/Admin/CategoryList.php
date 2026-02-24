<?php

namespace Modules\Article\Livewire\Category\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;
use Modules\Article\Models\Category;

class CategoryList extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $form = [];
    public $items = [];
    public $action;
    public $parentCategories;

    protected function rules()
    {
        return [
            'form.title' => ['required', 'min:1',],
        ];
    }

    protected $validationAttributes = [
        'form.title' => 'عنوان',
    ];

    public function mount()
    {
        $this->dispatch('initSomething');
        $this->parentCategories = \Modules\Article\Models\Category::query()->get();
    }

    public function formSubmit()
    {
        $this->dispatch('initUpdate');
        $this->validate();

        if (!empty($this->form['slug'])) {
            $this->form['slug'] = SlugService::createSlug(\Modules\Article\Models\Category::class, 'slug', strtolower($this->form['slug']));
        } else {
            $this->form['slug'] = SlugService::createSlug(\Modules\Article\Models\Category::class, 'slug', strtolower($this->form['title']));
        }

        $this->form['parent'] = isset($this->form['parent']['value']) ? intval($this->form['parent']['value']) : (isset($this->form['parent']) ? $this->form['parent'] : null);

        $Resource = resolve('ArticleCategoryResource');
        if ($Resource->create($this->form)) {
            $this->reset('form');
            Toaster::success('دسته بندی ایجاد شد!');
            $this->dispatch('initUpdate');
        }
    }

    public function actionSubmit()
    {
        $this->dispatch('initUpdate');
        if (isset($this->action) && $this->action['value'] === 'delete') {
            $numItems = count($this->items);
            $i = 0;

            foreach ($this->items as $key => $item) {
                \Modules\Article\Models\Category::find($key)->delete();

                if (++$i === $numItems) {
                    Toaster::success('موارد انتخاب شده حذف شد!');
                }
            }
        }
        return redirect()->to(url()->previous());
    }


    #[Layout('layouts.admin.master')]
    public function render()
    {
        $Categories = \Modules\Article\Models\Category::orderBy('created_at', 'desc')->paginate(6);
        $Categories->getCollection()->transform(function($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'slug' => $item->slug,
                'parent' => $item->parent ? CategoryEdit::GetCategoryTitleByID($item->parent) : '-',
            ];
        });
        return view('article::category.admin.category-list', [
            'Categories' => $Categories
        ]);
    }
}
