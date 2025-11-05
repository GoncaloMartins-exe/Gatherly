<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     * @var string
     */
    protected $table = 'category';

    public $timestamps = false;

    /**
     * @var string[]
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
            Event::class,    
            'eventcategory',   
            'category_id',     
        );
    }
}