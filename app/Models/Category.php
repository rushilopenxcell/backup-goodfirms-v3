<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends App
{
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'category_id');
    }

    public function abilities(): HasMany
    {
        return $this->hasMany(Ability::class, 'category_id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class, 'category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'category_id');
    }

    public static function getActiveCategoriesId(): array
    {
        return Category::select('id')
            ->where([
                'is_active' => 1,
                'is_hide' => 0
            ])
            ->get()
            ->pluck('id')
            ->toArray();
    }

    public static function getActiveCategoriesList(): array
    {
        return Category::select('id','name')
            ->where([
                'is_active' => 1,
                'is_hide' => 0
            ])
            ->whereNotIn('id',[4,15,38,51])
            ->pluck('name','id')
            ->toArray();
    }
}
