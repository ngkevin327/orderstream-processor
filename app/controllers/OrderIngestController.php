<?php

class OrderIngestController extends BaseController
{
    public function store()
    {
        $payload = Input::json()->all();

        if (empty($payload)) {
            return Response::json(array('error' => 'empty payload'), 400);
        }

        return Response::json(array('status' => 'accepted'), 202);
    }
}
