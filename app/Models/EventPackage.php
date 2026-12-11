<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventPackage extends Model { protected $fillable=['name','includes','price_per_pax','min_pax','max_pax','duration_hours','is_active']; protected $casts=['includes'=>'array','is_active'=>'boolean']; }
