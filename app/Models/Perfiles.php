<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \DateTimeInterface;

class Perfiles extends Model
{
    use HasFactory;
    protected $table = 'perfiles';
    protected $primaryKey = 'PERF_ID';
    protected $guarded = [];

    public function fromDateTime($value)
    {
        $fecha = Carbon::parse(parent::fromDateTime($value))->format('Y-m-d H:i:s');
        return Carbon::createFromFormat('Y-d-m H:i:s', $fecha);
    }
}
