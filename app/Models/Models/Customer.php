<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
        use HasFactory, SoftDeletes;

        protected $fillable = ['name','email','phone','address'];

        public function services() {
        return $this->hasMany(Service::class);
    }

}
