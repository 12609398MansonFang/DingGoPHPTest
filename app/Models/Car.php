<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $table = 'Cars';

    protected $primaryKey = 'CarID';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'License_plate',
        'License_state',
        'Vin',
        'Year',
        'Color',
        'Make',
        'Model'
    ];

    public function quotes()
    {
        return $this->hasMany(Quote::class, 'CarID', 'CarID');
    }
}
