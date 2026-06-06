<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCategory extends Model
{
    protected $fillable = ['name', 'role', 'page_permissions'];

    protected $casts = [
        'page_permissions' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function hasPagePermission(string $page, string $action = 'view'): bool
    {
        if (empty($this->page_permissions) || !is_array($this->page_permissions)) {
            return true;
        }

        $permission = $this->page_permissions[$page] ?? null;
        if (is_null($permission)) {
            return true;
        }

        return match ($action) {
            'view' => in_array($permission, ['view', 'edit', 'delete'], true),
            'edit' => $permission === 'edit',
            'delete' => $permission === 'delete',
            default => false,
        };
    }
}
