<?php

class Order extends Eloquent
{
    protected $table = 'orders';

    protected $fillable = array('external_id', 'status', 'total');

    public function items()
    {
        return $this->hasMany('OrderItem');
    }
}
