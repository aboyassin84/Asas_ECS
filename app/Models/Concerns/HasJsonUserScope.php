<?php

namespace App\Models\Concerns;

trait HasJsonUserScope
{
    public function scopeWhereJsonUser($query, string $column, $userId)
    {
        return $query->where(function ($inner) use ($column, $userId) {
            $inner->whereJsonContains($column, (string) $userId)
                ->orWhereJsonContains($column, (int) $userId);
        });
    }
}
