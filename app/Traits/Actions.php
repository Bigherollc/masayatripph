<?php

namespace App\Traits;

use App\Models\ActionHistory;

trait Actions
{
/**
     * Save an action to the ActionHistory table.
     *
     * @param int $userId The ID of the user.
     * @param string $action The action performed.
     * @param string $description The description of the action.
     * @return void
     */
    function saveAction($userId, $action, $description): void
    {
        ActionHistory::create([
            'userId' => $userId,
            'action' => $action,
            'description' => $description,
        ]);
    }
}