<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reservation extends Model { protected $fillable=['reservation_code','user_id','package_id','event_date','start_time','end_time','pax','total_estimate','status','notes']; protected $casts=['event_date'=>'date']; public function user(){return $this->belongsTo(User::class);} public function package(){return $this->belongsTo(EventPackage::class,'package_id');} }
