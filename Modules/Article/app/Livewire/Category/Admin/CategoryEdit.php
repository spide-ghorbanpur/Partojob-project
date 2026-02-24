<?php

namespace Modules\Article\Livewire\Category\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class CategoryEdit extends Component
{
    public $form = [];
    public $parent = [];
    public $data;
    public $parentCategories;

    public function mount($id)
    {
        $this->dispatch('initSomething');
        $this->data = \Modules\Article\Models\Category::find($id);
        $this->parentCategories = \Modules\Article\Models\Category::query()->whereNotIn('id', [$this->data->id])->get();

        if (empty($this->data)) {
            Toaster::error('دسته بندی یافت نشد!');
            $this->redirectRoute('admin.article.category.edit');
        } else {
            $this->form['id'] = $id;
            $this->form['title'] = $this->data->title;
            $this->form['slug'] = $this->data->slug;
            $this->form['parent'] = $this->data->parent;
            $this->form['description'] = $this->data->description ? : '';
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('article::category.admin.category-edit');
    }

    protected function rules()
    {
        return [
            'form.title' => ['required', 'min:3'],
        ];
    }

    protected $validationAttributes = [
        'form.title' => 'نام',
    ];

    public function formSubmit()
    {
        $this->validate();
        if (!empty($this->form['slug'])) {
            if ($this->form['slug'] != $this->data->slug) {
                $this->form['slug'] = SlugService::createSlug(\Modules\Article\Models\Category::class, 'slug', strtolower($this->form['slug']));
            }
        } else {
            if ($this->form['slug'] != $this->data->slug) {
                $this->form['slug'] = SlugService::createSlug(\Modules\Article\Models\Category::class, 'slug', strtolower($this->form['title']));
            }
        }

        $this->form['parent'] = isset($this->form['parent']['value']) ? intval($this->form['parent']['value']) : $this->form['parent'];

        $Resource = resolve('ArticleCategoryResource');
        if ($Resource->update($this->form)) {
            Toaster::success('دسته بندی بروزرسانی شد!');
        }
    }

    public static function GetCategoryTitleByID($id)
    {
        if ($id) {
            return \Modules\Article\Models\Category::find($id)->title;
        }
    }
}
