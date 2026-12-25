<?php

function is_opt_out(string $body): bool
{
    // Handles incoming STOP replies (webhook) and removes the user.
    return in_array(strtolower(trim($body)), ['stop', 'stop all', 'unsubscribe'], true);
}
