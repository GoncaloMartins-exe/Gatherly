<?php

namespace App\Models; // Corrigido

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Importar

class Role extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'role'; // 'role' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * Esta tabela não tem timestamps.
     */
    public $timestamps = false;

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'name', // O teu ENUM
    ];

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém todos os utilizadores (Users) que têm este papel (Role).
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     * A tabela 'userrole' serve como tabela pivot.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,     // O Model relacionado
            'userrole',      // O nome da tabela pivot
            'role_id',       // A chave estrangeira deste Model (Role) na pivot
            'user_id'        // A chave estrangeira do Model (User) na pivot
        );
    }
}