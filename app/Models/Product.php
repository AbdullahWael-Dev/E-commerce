<?php

namespace App\Models;

use App\Models\Size;
use App\Models\Photo;
use App\Models\Category;
use App\Models\Sub_Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['mainTitle','subTitle','slug','description','price','sale_price','qty','color','size','image','category_id','sub__category_id'];
    public function category(){
        return $this->belongsTo(Category::class,'category_id','id');
    }
    public function sub_category(){
        return $this->belongsTo(Sub_Category::class,'sub__category_id','id');
    }
    public function images(){
        return $this->hasMany(Photo::class,'product_id');
    }
}
