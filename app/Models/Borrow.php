<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{



     public function book(){
    return $this->belongsTo(book::class);


   }

     public function user(){
    return $this->belongsTo(user::class);


   }

          protected $fillable = [
        'book_id',
        'user_id',
        'status',

    ];

    use HasFactory;
}
