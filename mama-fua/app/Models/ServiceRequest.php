<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $casts = [
        'day'=>'date',
        'service_ids'=> 'array',
        'brings_supplies'=> 'boolean',
    ];
    protected $fillable = [
        'client_id','mama_fua_profile_id','services',
        'size','day','time','location','note','status',
        'estate','location_link','brings_supplies',
        'total',
    ];
    
    public function client() { return $this->belongsTo(User::class,'client_id'); }
    public function mamaFua() { return $this->belongsTo(MamaFuaProfile::class,'mama_fua_profile_id'); }
    public function review() { return $this->hasOne(Review::class); }
}