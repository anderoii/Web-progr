<?php

class Category extends Model
{
    protected static string $defaultTable = 'categories';

    public function ads(): array
    {
        return $this->hasMany(Ad::class, 'category_id');
    }
}
