<?php

namespace App\Http\Requests\Concerns;

/** Rules for the photo and documents of a vehicle or driver. */
trait ValidatesRecordFiles
{
    protected function fileRules(): array
    {
        // 2 MB is also PHP's default upload_max_filesize.
        return [
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'documents' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        // PHP itself drops a file above upload_max_filesize, before the max rule sees it.
        return ['uploaded' => 'The :attribute could not be uploaded. A file may be at most 2 MB.'];
    }
}
