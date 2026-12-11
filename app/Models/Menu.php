<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Menu extends Model { protected $fillable=['category_id','name','description','price','image','is_bestseller','is_active']; protected $casts=['is_bestseller'=>'boolean','is_active'=>'boolean']; public function category(){return $this->belongsTo(Category::class);} }
