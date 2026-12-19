<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $casts = ['day'=>'date'];
    protected $fillable = ['client_id','mama_fua_profile_id','services','size','day','time','location','note','status'];
    
    public function client() { return $this->belongsTo(User::class,'client_id'); }
    public function mamaFua() { return $this->belongsTo(MamaFuaProfile::class,'mama_fua_profile_id'); }
}