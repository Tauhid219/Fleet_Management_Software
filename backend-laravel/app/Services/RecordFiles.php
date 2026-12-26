<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Saves and deletes records together with their uploaded files. The files are
 * private: outside public/, and readable only through a link from url().
 */
class RecordFiles
{
    private const LINK_LIFETIME_MINUTES = 30;

    /**
     * Fills and saves the record. A file field without a new upload keeps its old file.
     *
     * @param  array<string, mixed>  $data  validated input
     * @param  list<string>  $fileFields
     */
    public function save(Model $record, array $data, array $fileFields): void
    {
        $new = $replaced = [];

        try {
            foreach ($fileFields as $field) {
                $upload = $data[$field] ?? null;
                unset($data[$field]);
                if ($upload instanceof UploadedFile) {
                    $data[$field] = $new[] = $upload->store($record->getTable());
                    $replaced[] = $record->getAttribute($field);
                }
            }
            $record->fill($data)->save();
        } catch (Throwable $e) {
            Storage::delete($new);

            throw $e;
        }

        $this->deleteAfterCommit($replaced);
    }

    /** @param  list<string>  $fileFields */
    public function delete(Model $record, array $fileFields): void
    {
        $record->delete();
        $this->deleteAfterCommit($record->only($fileFields));
    }

    /**
     * Inside a transaction the old files stay until it succeeds.
     *
     * @param  array<string|null>  $paths
     */
    private function deleteAfterCommit(array $paths): void
    {
        DB::afterCommit(fn () => Storage::delete(array_filter($paths)));
    }

    /** A signed link, because an <img> tag cannot send the login token. */
    public static function url(?string $path): ?string
    {
        return $path ? Storage::temporaryUrl($path, now()->addMinutes(self::LINK_LIFETIME_MINUTES)) : null;
    }
}
