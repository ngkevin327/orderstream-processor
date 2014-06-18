<?php

class RetryPolicy
{
    public function delaySecondsForAttempt($attempt)
    {
        $attempt = max(1, (int) $attempt);
        $base = 5;
        $cap = 900;

        $delay = min($cap, $base * pow(2, $attempt - 1));

        return (int) $delay;
    }
}
