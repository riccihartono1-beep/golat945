<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyBook extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Atribut-atribut yang dapat diisi secara massal.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'start_balance',
        'end_balance',
        'cash_in',
        'cash_out',
        'net_revenue',
        'note',
        'is_closed',
    ];

    /**
     * Get the user that owns the daily book.
     * Dapatkan pengguna (user) yang memiliki buku harian ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
