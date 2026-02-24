<?php

namespace Modules\Article\app\Providers\Category\Services;


use Modules\Article\Models\Category;

class ArticleCategoryResourceService
{
    public function create($Data)
    {
        return Category::create($Data);
    }

    public function update($Data)
    {
        $Model = Category::find($Data['id']);

        return $Model->update($Data);
    }
}
