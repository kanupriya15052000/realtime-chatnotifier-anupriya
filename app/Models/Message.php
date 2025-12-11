<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
     use HasFactory;
    protected $fillable = ['sender_id','message','metadata','processed','processed_at'];
    protected $casts = ['metadata' => 'array','processed' => 'boolean'];
}
