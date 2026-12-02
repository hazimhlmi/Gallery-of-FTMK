<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Staff extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'staff_users';
    protected $fillable = [
        'staff_id',
        'username',
        'email',
        'password',
        'status',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get the staff's real name from the whitelist table.
     */
    public function getNameAttribute()
    {
        $details = \Illuminate\Support\Facades\DB::table('staff_list')
            ->where('staff_number', $this->staff_id)
            ->first();

        return $details ? $details->name : $this->username;
    }
}
