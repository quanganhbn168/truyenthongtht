<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'map_url',
        'working_hours',
        'note',
        'sort_order',
        'is_active',
        'is_main',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderByDesc('is_main')->orderBy('sort_order');
    }

    /**
     * Danh sách địa chỉ cho khách xem. Chưa khai chi nhánh nào là trụ sở chính
     * thì lấy địa chỉ trụ sở trong Cài đặt đặt lên đầu, để không bị mất.
     *
     * @param  iterable<object>  $branches
     */
    public static function withHeadOffice(iterable $branches, ?string $mainAddress): Collection
    {
        $branches = collect($branches)->toBase();

        if (blank($mainAddress) || $branches->contains(fn (object $branch): bool => (bool) $branch->is_main)) {
            return $branches;
        }

        return $branches->prepend((object) [
            'name' => 'Trụ sở chính',
            'address' => $mainAddress,
            'phone' => null,
            'is_main' => true,
        ]);
    }
}
