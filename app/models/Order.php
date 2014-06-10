<?php

class Order extends Eloquent
{
    protected $table = 'orders';

    protected $fillable = array('external_id', 'status', 'total');
}
