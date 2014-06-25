<?php

class FulfillmentAttempt extends Eloquent
{
    protected $table = 'fulfillment_attempts';

    protected $fillable = array('order_id', 'warehouse', 'status', 'error');
}
