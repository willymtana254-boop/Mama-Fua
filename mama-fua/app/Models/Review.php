<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['service_request_id', 'client_id','mama_fua_profile_id','rating','comment'];

    public function client() {return $this->belongsTo(User::class,'client_id');}
    public function serviceRequest() {return $this->belongsTo(ServiceRequest::class); }
    public function mamaFua() {return $this->belongsTo(MamaFuaProfile::class, 'mama_fua_profile_id');}
}