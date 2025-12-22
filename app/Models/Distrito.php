<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distrito extends Model
{
    protected $table = 'distrito'; 
    
    protected $primaryKey = 'DIST_ID'; 
    
    public $timestamps = false;

    // 3. Relación con MunicipioMTP
    public function municipio()
    {
        return $this->belongsTo(MunicipioMTP::class, 'MUNI_ID', 'MUNI_ID');
    }
}