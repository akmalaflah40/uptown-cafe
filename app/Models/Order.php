<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model { protected $fillable=['order_code','user_id','promo_id','order_type','table_no','subtotal','discount','total','points_earned','status','notes']; public function user(){return $this->belongsTo(User::class);} public function items(){return $this->hasMany(OrderItem::class);} public function review(){return $this->hasOne(Review::class);} }
