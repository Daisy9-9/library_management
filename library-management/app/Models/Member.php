<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'member_id';
    public $timestamps = false;

    protected $fillable = ['full_name', 'email', 'phone', 'address', 'joined_at'];

    protected $casts = [
        'joined_at' => 'date',
    ];

    // $member->code  →  "MEM-0001"
    public function getCodeAttribute(): string
    {
        return 'MEM-' . str_pad($this->member_id, 4, '0', STR_PAD_LEFT);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }
}