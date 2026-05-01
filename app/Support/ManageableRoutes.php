<?php

namespace App\Support;

class ManageableRoutes
{
    public static function all(): array
    {
        return [
            ['name' => 'products.index', 'label' => 'View product list'],
            ['name' => 'products.create', 'label' => 'Open create product form'],
            ['name' => 'products.store', 'label' => 'Create products'],
            ['name' => 'products.edit', 'label' => 'Open edit product form'],
            ['name' => 'products.update', 'label' => 'Update products'],
            ['name' => 'products.destroy', 'label' => 'Delete products'],
            ['name' => 'tasks.index', 'label' => 'View task list'],
            ['name' => 'tasks.create', 'label' => 'Open create task form'],
            ['name' => 'tasks.store', 'label' => 'Create tasks'],
            ['name' => 'tasks.edit', 'label' => 'Open edit task form'],
            ['name' => 'tasks.update', 'label' => 'Update tasks'],
            ['name' => 'tasks.destroy', 'label' => 'Delete tasks'],
        ];
    }

    public static function names(): array
    {
        return collect(self::all())->pluck('name')->all();
    }
}
