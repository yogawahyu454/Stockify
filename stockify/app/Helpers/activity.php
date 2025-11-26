<?php

use App\Models\ActivityLog;

if (!function_exists('logActivity')) {
    function logActivity($action, $target, $description)
    {
        ActivityLog::create([
            'user_id'    => auth()->id(),   // otomatis isi user yang login
            'action'     => $action,        // create / update / delete / login / logout
            'target'     => $target,        // product / supplier / user / stock / auth
            'description'=> $description,
        ]);
    }
}
