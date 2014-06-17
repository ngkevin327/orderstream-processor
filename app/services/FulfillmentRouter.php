<?php

class FulfillmentRouter
{
    public function routeForOrder(Order $order)
    {
        $warehouse = 'east';
        if ($order->total > 500) {
            $warehouse = 'priority';
        }

        return array('warehouse' => $warehouse);
    }
}
