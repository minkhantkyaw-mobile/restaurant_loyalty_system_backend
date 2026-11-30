<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantTable extends Model
{
    protected $table = 'restaurant_tables';

    protected $fillable = [
        'name',
        'capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function checkins(): HasMany
    {
        return $this->hasMany(TableCheckin::class);
    }

    public function activeCheckin()
    {
        return $this->hasOne(TableCheckin::class)->whereNull('checked_out_at')->latestOfMany();
    }
}
