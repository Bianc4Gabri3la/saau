<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','species','breed','sex','age_months','size','city','description','status','cover_url'
    ];

    public function scopeAvailable($q){ return $q->where('status','available'); }
}
