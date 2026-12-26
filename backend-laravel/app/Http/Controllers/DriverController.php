<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\DriverRequest;
use App\Http\Resources\DriverResource;
use App\Models\Driver;
use App\Models\User;
use App\Services\RecordFiles;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** The name and email of a driver are stored in `users`, everything else in `drivers`. */
class DriverController extends Controller
{
    private const USER_FIELDS = ['name', 'email'];

    private const FILE_FIELDS = ['photo', 'documents'];

    public function __construct(private readonly RecordFiles $files) {}

    public function index(): AnonymousResourceCollection
    {
        return DriverResource::collection(Driver::with('user')->get()->sortBy('user.name', SORT_NATURAL | SORT_FLAG_CASE)->values());
    }

    public function store(DriverRequest $request): DriverResource
    {
        // Drivers cannot log in, so nobody needs to know this password.
        $user = new User(['password' => Str::random(40)]);
        $user->role = UserRole::Driver;

        return new DriverResource($this->save(new Driver, $user, $request->validated()));
    }

    public function show(Driver $driver): DriverResource
    {
        return new DriverResource($driver);
    }

    public function update(DriverRequest $request, Driver $driver): DriverResource
    {
        return new DriverResource($this->save($driver, $driver->user, $request->validated()));
    }

    public function destroy(Driver $driver): Response
    {
        DB::transaction(function () use ($driver) {
            $user = $driver->user;
            $this->files->delete($driver, self::FILE_FIELDS);
            $user->delete();
        });

        return response()->noContent();
    }

    /** @param  array<string, mixed>  $data */
    private function save(Driver $driver, User $user, array $data): Driver
    {
        return DB::transaction(function () use ($driver, $user, $data) {
            $user->fill(Arr::only($data, self::USER_FIELDS))->save();
            $driver->user()->associate($user);
            // Last, because it cleans up the new files only when it fails itself.
            $this->files->save($driver, Arr::except($data, self::USER_FIELDS), self::FILE_FIELDS);

            return $driver;
        });
    }
}
