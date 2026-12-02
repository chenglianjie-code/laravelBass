<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Reply;

class ReplyPolicy extends Policy
{
    public function update(User $user, Reply $reply)
    {
        return (int) $reply->user_id === (int) $user->id;
    }

    public function destroy(User $user, Reply $reply)
    {
        return (int) $reply->user_id === (int) $user->id;
    }
}
