<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = ['name','email','phone','password','role','segment','member_level','points','last_login'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','last_login'=>'datetime']; }
    public function reviews(){ return $this->hasMany(Review::class); }
    public function complaints(){ return $this->hasMany(Complaint::class); }
    public function orders(){ return $this->hasMany(Order::class); }
    public function reservations(){ return $this->hasMany(Reservation::class); }
    public function pointTransactions(){ return $this->hasMany(PointTransaction::class); }
}
