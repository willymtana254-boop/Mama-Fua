<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MamaFuaProfile extends Model
{
    protected $fillable = ['user_id','phone','area','services','bio','status','id_photo','reject_reason'];

    public function user() { return $this->belongsTo(user::class); }
    public function requests() { return $this->hasMany(ServiceRequest::class); }
    public function reviews() { return $this->hasMany(Review::class); }

    //the services she picked from the admin's list
    public function offeredServices()
    {
        return $this->belongsToMany(Service::class, 'mama_fua_profile_services');
    }

    public function scopeApproved($q) { return $q->where('status','approved'); }

    // 0712345678 or +254712345678 -> 254712345678(format wa.me needs)
    public function whatsappNumber(): string
    {
        $n = preg_replace('/\D/','',$this->phone);
        return str_starts_with($n, '0') ? '254' . substr($n,1) : $n;
    }
}
