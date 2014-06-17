<?php

class OrderItem extends Eloquent
{
    protected $table = 'order_items';

    protected $fillable = array('order_id', 'sku', 'quantity', 'unit_price');

    public function order()
    {
        return $this->belongsTo('Order');
    }
}
