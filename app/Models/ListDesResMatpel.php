<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListDesResMatpel extends Model
{
    use HasFactory;
    protected $table = 'list_des_res_matpel';
    protected $primaryKey = 'ID_CORRIENTE';
    public $timestamps = false;
}
