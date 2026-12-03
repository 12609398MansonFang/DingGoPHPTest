<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $table = 'Quotes';

    protected $primaryKey = 'QuoteID';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'CarID',
        'Price',
        'Repairer',
        'Overview_of_work'
    ];

    public function car()
    {
        return $this->belongsTo(Car::class, 'CarID', 'CarID');
    }
}
