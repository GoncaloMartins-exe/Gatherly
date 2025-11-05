<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class File extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'file'; // 'file' em minúsculo

    /**
     * O teu schema tem 'uploaded_at' como o timestamp de criação.
     */
    public $timestamps = true;
    const CREATED_AT = 'uploaded_at';
    const UPDATED_AT = null; // Não temos 'updated_at'

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'path',
        'event_id',
    ];

    /**
     * Converte atributos para tipos de dados específicos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o evento ao qual este ficheiro pertence.
     *
     * Define uma relação muitos-para-um:
     * um File pertence a um Event.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}