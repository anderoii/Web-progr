<?php

class Category extends Model
{
    protected static string $defaultTable = 'categories';

    // Одна категорія має багато оголошень.
    public function ads(): array
    {
        return $this->hasMany(Ad::class, 'category_id');
    }
}
