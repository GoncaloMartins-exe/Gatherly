<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'vote';

    public $timestamps = true;
    const CREATED_AT = 'voted_at';
    const UPDATED_AT = null; 
    
    public $incrementing = false;

    /**
     * Define a chave primária composta.
     * @var array
     */
    protected $primaryKey = ['user_id', 'option_id'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'option_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'voted_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador que fez este voto.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém a PollOption que foi votada.
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(PollOption::class, 'option_id');
    }
}