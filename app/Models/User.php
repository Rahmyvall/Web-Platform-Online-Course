<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'occupation',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke course yang diikuti user (student).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */

     
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_students', 'user_id', 'course_id')
            ->withTimestamps();
    }

    /**
     * Relasi ke transaksi langganan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subscribe_transactions()
    {
        return $this->hasMany(SubscribeTransaction::class,'user_id');
    }


    /**
     * Mengecek apakah user memiliki langganan aktif (1 bulan sejak tanggal mulai).
     *
     * @return bool
     */
    public function hasActiveSubscription(): bool
    {
        $latestSubscription = $this->subscribe_transactions()
            ->where('is_paid', true)
            ->latest('updated_at')
            ->first();

        if (!$latestSubscription || !$latestSubscription->subcription_start_date) {
            return false;
        }

        $startDate = Carbon::parse($latestSubscription->subcription_start_date);
        $endDate = $startDate->copy()->addMonth(); // langganan 1 bulan
        return now()->between($startDate, $endDate);
    }
    
}