<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'discount', 'quantity',
        'target', 'start_date', 'end_date'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
        'discount'   => 'float',
    ];

    public function setCodeAttribute($value)
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    public function isValid()
    {
        $now = now();

        return $this->quantity > 0
            && (!$this->start_date || $now->gte($this->start_date))
            && (!$this->end_date || $now->lte($this->end_date));
    }
}
