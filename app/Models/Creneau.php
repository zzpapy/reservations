<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Creneau extends Model
{
    protected $table = 'creneaux';

    protected $fillable = ['jour', 'debut', 'fin'];

    protected function casts(): array
    {
        return [
            'jour' => 'date',
        ];
    }

    protected function debutCourt(): Attribute
    {
        return Attribute::get(fn () => substr($this->debut, 0, 5));
    }

    protected function finCourt(): Attribute
    {
        return Attribute::get(fn () => substr($this->fin, 0, 5));
    }

    public function reservation(): HasOne
    {
        return $this->hasOne(Reservation::class);
    }
}