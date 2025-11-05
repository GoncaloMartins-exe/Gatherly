<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'report'; // 'report' em minúsculo

    /**
     * O teu schema tem 'created_at' como o timestamp de criação.
     */
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; // Não temos 'updated_at'

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'reporter_user_id',
        'reason', // O teu ENUM
        'details',
        'status', // O teu ENUM
    ];

    /**
     * Converte atributos para tipos de dados específicos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o evento que foi reportado.
     *
     * Define uma relação muitos-para-um.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém o utilizador (reporter) que fez o report.
     *
     * Define uma relação muitos-para-um.
     */
    public function reporter(): BelongsTo
    {
        // A chave estrangeira 'reporter_user_id' aponta para um User
        return $this->belongsTo(User::class, 'reporter_user_id');
    }
}