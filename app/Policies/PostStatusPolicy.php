<?php

namespace App\Policies;

use App\Models\PostStatus;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostStatusPolicy
{
    /**
     * Create a new policy instance.
     */
    // public function modify(User $user , PostStatus $postStatus): Response {
    //     return $user->id == $postStatus->user_id
    //         ? Response::allow()
    //         : Response::deny('You do not own this post');
    // }
}
