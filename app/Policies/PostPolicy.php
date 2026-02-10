<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

// class created using the command: php artisan make:policy PostPolicy --model=Post
class PostPolicy
{
    public function before(User $user)
    {
        if ($user->name === 'SUPER')
            return true;

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Post $post): bool
    {
        return ($user->role === 'admin' || $user->id === $post->user_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        // // Log::info($user->role !== 'visitor');
        // // return $user->role !== 'visitor';

        // // checking permissions on database (more reliable) (v1)
        // // return $user->permissions()->where('permission', 'create_post')->exists();

        // // checking permissions on database (more reliable) (v2)
        // return $user->permissions->contains('permission', 'create_post');

        // // checking permissions using data from session (more performance)
        // // foreach(Auth::user()->permissions as $permission) {
        // //     if($permission['permission'] === 'create_post');
        // // }

        // // return false;

        // -------------------------------------------------------------------------------

        if ($user->permissions->contains('permission', 'create_post'))
            return Response::allow();
        else
            return Response::denyWithStatus(403, 'You don\'t have permission to perform this action.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Post $post): bool
    {
        // return $user->id === $post->user_id;
        return $user->permissions->contains('permission', 'update_post');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        // return $user->role === 'admin';
        return $user->permissions->contains('permission', 'delete_post');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Post $post): bool
    {
        return true;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return true;
    }
}
