<?php

namespace Modules\Article\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;

class ArticleEdit extends Component
{
    use WithFileUploads;

    public $thumbnail = null;
    public $form = [];
    public $Categories;
    public $data;

    protected function rules()
    {
        return [
            'form.title' => ['required', 'min:3',],
            'form.content_text' => ['required', 'min:10',],
        ];
    }

    protected $validationAttributes = [
        'form.title' => 'نام',
        'form.content_text' => 'محتوای مقاله',
    ];

    public function mount($id)
    {
        $FileManagerResource = resolve('FileManagerResource');
        $this->dispatch('initSomething');
        $this->Categories = \Modules\Article\Models\Category::query()->get();
        $Article = \Modules\Article\Models\Article::find($id);
        $this->form = $Article->toArray();
        $this->form['current_thumbnail'] = $Article->thumbnail_tbl ? $FileManagerResource->getPath($Article->thumbnail_tbl)['preview'] ?: $FileManagerResource->getPath($Article->thumbnail_tbl)['path'] : '';
        $this->form['thumbnail'] = null;
        $this->form['category'] = $Article->category->pluck('id')->toArray() ?? null;
    }

    public function formSubmit()
    {
        $this->validate();

        $this->form['uid'] = auth()->user()->id;

        if ($this->thumbnail) {
            $this->form['thumbnail'] = $this->thumbnail;
        }
        $Resource = resolve('ArticleResource');
        if ($Article = $Resource->update($this->form)) {
            $FileManagerResource = resolve('FileManagerResource');
            $this->form['current_thumbnail'] = $Article->thumbnail_tbl ? $FileManagerResource->getPath($Article->thumbnail_tbl)['preview'] ?: $FileManagerResource->getPath($Article->thumbnail_tbl)['path'] : '';

            Toaster::success('مقاله بروزرسانی شد!');
            $this->dispatch('initUpdate');
            /* Reset Thumbnail */
            $this->form['thumbnail'] = null;
            $this->reset('thumbnail');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('article::article.admin.article-edit');
    }

    public function onChangePostType()
    {
        $this->PostType = $this->form['post_type']['value'];
        $this->dispatch('initUpdate');
    }
}
