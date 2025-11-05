<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // Importar

class Category extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'category'; // 'category' em minúsculo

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
        'name',
        'description',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém todos os eventos (Events) associados a esta categoria.
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(
            Event::class,      // O Model relacionado
            'eventcategory',   // O nome da tabela pivot
            'category_id',     // A chave estrangeira deste Model (Category) na pivot
            'event_id'         // A chave estrangeira do Model (Event) na pivot
        );
    }
}