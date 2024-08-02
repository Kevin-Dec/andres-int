<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorizacion extends Model
{
    use HasFactory;
    protected $table = 'categorizacion';
    protected $primaryKey = 'CATE_ID';
    protected $guarded = [];
}
