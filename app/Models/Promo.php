<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Promo extends Model { protected $fillable=['code','title','discount_type','discount_value','min_purchase','target_segment','min_level','valid_until','is_active']; protected $casts=['valid_until'=>'date','is_active'=>'boolean']; }
