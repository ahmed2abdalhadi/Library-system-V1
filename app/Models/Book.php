<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Routing\CreatesRegularExpressionRouteConstraints;

class Book extends Model
{

            protected $fillable = [
        'title',
        'auther_name',
        'price',
        'description',
        'quantity',
        'book_img',
        'auther_img',
        'category_id',

    ];

    use HasFactory;



//   عشان يظهر  اسم الصنف  بدل رقمه في  جدول العرض
  public function category(){
    return $this->belongsTo(Category::class);


   }







}