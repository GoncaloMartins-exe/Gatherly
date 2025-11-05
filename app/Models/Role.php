<?php

namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; 

class Role extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'role'; 

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name', 
    ];

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém todos os utilizadores que têm este papel Role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,     
            'userrole',      
            'role_id',       
            'user_id'     
        );
    }
}