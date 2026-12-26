<?php

namespace Tests\Feature;

use App\Services\RecordFiles;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Uses a real disk, because a fake one does not serve files. */
class FileLinkTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = storage_path('framework/testing/file-links');
        config(['filesystems.disks.local.root' => $this->root]);
        Storage::forgetDisk('local');
        Storage::put('vehicles/a.txt', 'secret');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);
        parent::tearDown();
    }

    public function test_file_opens_only_with_a_valid_link(): void
    {
        $url = RecordFiles::url('vehicles/a.txt');

        $this->assertSame('secret', $this->get($url)->assertOk()->streamedContent());
        $this->get(strtok($url, '?'))->assertForbidden();
        $this->get(str_replace('a.txt', 'b.txt', $url))->assertForbidden();

        $this->travel(31)->minutes();
        $this->get($url)->assertForbidden();
    }

    public function test_no_file_has_no_link(): void
    {
        $this->assertNull(RecordFiles::url(null));
    }
}
