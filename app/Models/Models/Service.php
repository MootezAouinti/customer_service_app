<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id','title','description','status','price','started_at','ended_at'
    ];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}
