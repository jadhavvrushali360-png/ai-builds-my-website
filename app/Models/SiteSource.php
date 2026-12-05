<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SiteSource extends Model {
    protected $guarded = [];
    public function site() { return $this->belongsTo(Site::class); }
}
