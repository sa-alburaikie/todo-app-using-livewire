<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    protected $fillable=['title','status'];
    use HasFactory;
    protected $guarded = [];
    public function user()
    {

        return $this->belongsTo(User::class);
    }
}
