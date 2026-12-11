<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PointTransaction extends Model { protected $fillable=['user_id','source','points','description','expires_at']; protected $casts=['expires_at'=>'date']; }
