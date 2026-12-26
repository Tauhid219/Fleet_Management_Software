<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\AdminRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/** The {admin} route parameter finds only users with the admin role; see AppServiceProvider. */
class AdminController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(User::where('role', UserRole::Admin)->orderBy('name')->get());
    }

    public function store(AdminRequest $request): UserResource
    {
        $admin = new User($request->validated());
        $admin->role = UserRole::Admin;
        $admin->save();

        return new UserResource($admin);
    }

    public function show(User $admin): UserResource
    {
        return new UserResource($admin);
    }

    public function update(AdminRequest $request, User $admin): UserResource
    {
        $data = $request->validated();
        $newPassword = filled($data['password'] ?? null);

        DB::transaction(function () use ($request, $admin, $data, $newPassword) {
            $admin->update($newPassword ? $data : Arr::except($data, 'password'));
            if ($newPassword) {
                // End the other sessions of this admin, in case the old password leaked.
                $admin->tokens()->whereKeyNot($request->user()->currentAccessToken()->getKey())->delete();
            }
        });

        return new UserResource($admin);
    }

    public function destroy(Request $request, User $admin): Response
    {
        // This also guarantees that at least one admin remains.
        abort_if($admin->is($request->user()), 422, 'You cannot delete your own account.');

        DB::transaction(function () use ($admin) {
            $admin->tokens()->delete();
            $admin->delete();
        });

        return response()->noContent();
    }
}
