<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis',
        'nilai',
        'status',
        'mulai',
        'selesai',
    ];

    protected $casts = [
        'mulai' => 'date',
        'selesai' => 'date',
        'nilai' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        $today = Carbon::today();

        return $query->where('status', true)
            ->where(function ($q) use ($today) {
                $q->whereNull('mulai')->orWhere('mulai', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('selesai')->orWhere('selesai', '>=', $today);
            });
    }
}
