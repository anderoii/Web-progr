<?php

class Ad extends Model
{
    protected static string $defaultTable = 'ads';

    public function category(): ?Category
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
