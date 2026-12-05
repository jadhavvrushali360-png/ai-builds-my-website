<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Site extends Model {
    protected $guarded = [];
    protected $casts = ['inputs'=>'array','candidates'=>'array','extracted'=>'array','questions'=>'array',
        'confirmed'=>'array','content'=>'array','published_at'=>'datetime'];
    public function sources() { return $this->hasMany(SiteSource::class); }
}
