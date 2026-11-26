<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUserController extends Controller
{
    public function __invoke(Request $request, User $user, DeletesUsers $deleter): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        $deleter->delete($user);

        return to_route('admin.users');
    }
}
