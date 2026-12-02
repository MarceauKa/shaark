<?php

namespace App\Http\Controllers;

use App\Post;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function flash(string $message, string $level = "success")
    {
        session()->flash("alert", $message);
        session()->flash("level", $level);
    }

    protected function authorizePostOwner(?Post $post): void
    {
        $user = request()->user();

        abort_unless(
            $user && ($user->is_admin || ($post && (int) $post->user_id === (int) $user->id)),
            403
        );
    }
}
