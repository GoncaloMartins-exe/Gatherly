<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'eventcategory'; 

    public $timestamps = false;

    public $incrementing = false;

    /**
     * @var array
     */
    protected $primaryKey = ['event_id', 'category_id'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'category_id',
    ];
}