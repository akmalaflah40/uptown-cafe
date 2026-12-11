<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Complaint extends Model { protected $fillable=['ticket_no','user_id','subject','message','status','response']; }
