<?php

namespace App\Models; // Corrigido

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'userrole'; 

    public $timestamps = false;

    public $incrementing = false;

    /**
     * Define a chave primária composta.
     * @var array
     */
    protected $primaryKey = ['user_id', 'role_id'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'role_id',
    ];
}