<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'eventcategory'; // 'eventcategory' em minúsculo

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
    protected $primaryKey = ['event_id', 'category_id'];

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'category_id',
    ];
}