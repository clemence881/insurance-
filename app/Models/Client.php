<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';
    protected $primaryKey = 'client_id';

    protected $fillable = [
        'full_name',
        'phone',
        'address',
    ];

    public function policies()
    {
        return $this->hasMany(Policy::class, 'client_id', 'client_id');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'client_id', 'client_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'client_id', 'client_id');
    }
}
