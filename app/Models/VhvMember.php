<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VhvMember extends Model
{
    protected $table = 'vhv_members'; // ชื่อตารางตามจริงของคุณ

    protected $fillable = [
        'name','phone','address','village','household_range'
    ];

    public function households(): HasMany
    {
        return $this->hasMany(Household::class, 'member_id');
    }
}
