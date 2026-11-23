<?php

class Ad extends Model
{
    protected static string $defaultTable = 'ads';

    // Оголошення належить одній категорії або не має її.
    public function category(): ?Category
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
