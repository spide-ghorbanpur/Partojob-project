<?php

namespace Modules\Article\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;

class ArticleCreate extends Component
{
    use WithFileUploads;

    public $thumbnail = null;
    public $form = [];
    public $Categories;
    public $PostType = 'article';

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

    public function mount()
    {
        $this->dispatch('initSomething');
        $this->Categories = \Modules\Article\Models\Category::query()->get();
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('article::article.admin.article-create');
    }

    public function formSubmit()
    {
        $this->validate();

        if ($this->thumbnail) {
            $this->form['thumbnail'] = $this->thumbnail;
        }
        $Resource = resolve('ArticleResource');
        if ($Resource->create($this->form)) {
            Toaster::success('مقاله ایجاد شد!');
            $this->redirectRoute('admin.article', navigate: true);
            $this->dispatch('initUpdate');
        }
    }

    public function onChangePostType()
    {
        $this->PostType = $this->form['post_type']['value'];
        $this->dispatch('initUpdate');
    }
}
