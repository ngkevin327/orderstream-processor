<?php

class DispatchFulfillmentJob
{
    public function fire($job, $data)
    {
        $orderId = isset($data['order_id']) ? (int) $data['order_id'] : 0;
        if ($orderId < 1) {
            $job->delete();
            return;
        }

        $job->delete();
    }
}
