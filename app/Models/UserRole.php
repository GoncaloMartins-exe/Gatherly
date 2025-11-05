<?php

namespace App\Models; // Corrigido

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'userrole'; // 'userrole' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * Esta tabela não tem timestamps.
     */
    public $timestamps = false;

    /**
     * Informa o Eloquent que a chave primária não é um 'id' auto-incrementado.
     */
    public $incrementing = false;

    /**
     * Define a chave primária composta.
     *
     * @var array
     */
    protected $primaryKey = ['user_id', 'role_id'];

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'role_id',
    ];
    
    // Nota: Normalmente não definimos relações (BelongsTo) num Model
    // de pivot que é usado por uma relação BelongsToMany,
    // a menos que seja estritamente necessário. 
    // O Model Role.php já define a relação M-M.
}