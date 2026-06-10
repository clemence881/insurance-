<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Policy extends Model
{
    use HasFactory;

    protected $table = 'policies';
    protected $primaryKey = 'policy_id';

    protected $fillable = [
        'client_id',
        'policy_type',
        'coverage_amount',
        'start_date',
        'end_date',
        'premium_amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'coverage_amount' => 'decimal:2',
        'premium_amount' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'policy_id', 'policy_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'policy_id', 'policy_id');
    }
}
