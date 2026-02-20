<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CiexToken extends Model
{
    protected $table = 'ciex_tokens';

    protected $primaryKey = 'id_token';

    protected $fillable = [
        'access_token',
        'expires_in',
        'refresh_expires_in',
        'refresh_token',
        'token_type',
        'not_before_policy',
        'session_state',
        'scope',
        'created_at'
    ];

    public $timestamps = false;
}