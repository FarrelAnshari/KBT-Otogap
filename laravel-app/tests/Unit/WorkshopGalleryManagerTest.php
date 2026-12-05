<?php

namespace Tests\Unit;

use App\Support\GalleryManager;
use Tests\TestCase;

class WorkshopGalleryManagerTest extends TestCase
{
    public function test_merge_appends_unique_paths_up_to_limit(): void
    {
        $merged = GalleryManager::merge(
            ['workshops/gallery/a.jpg', ''],
            ['workshops/gallery/a.jpg', 'workshops/gallery/b.jpg', 'workshops/gallery/c.jpg', 'workshops/gallery/d.jpg']
        );

        $this->assertSame([
            'workshops/gallery/a.jpg',
            'workshops/gallery/b.jpg',
            'workshops/gallery/c.jpg',
        ], $merged);
    }

    public function test_remove_at_removes_valid_index_and_reindexes(): void
    {
        $result = GalleryManager::removeAt(
            ['workshops/gallery/a.jpg', 'workshops/gallery/b.jpg', 'workshops/gallery/c.jpg'],
            1
        );

        $this->assertSame('workshops/gallery/b.jpg', $result['removed']);
        $this->assertSame(['workshops/gallery/a.jpg', 'workshops/gallery/c.jpg'], $result['gallery']);

        $outOfBounds = GalleryManager::removeAt(['workshops/gallery/a.jpg'], 5);
        $this->assertNull($outOfBounds['removed']);
        $this->assertSame(['workshops/gallery/a.jpg'], $outOfBounds['gallery']);
    }

    public function test_remaining_slots_computes_available_capacity(): void
    {
        $this->assertSame(3, GalleryManager::remainingSlots(null));
        $this->assertSame(1, GalleryManager::remainingSlots(['a.jpg', 'b.jpg']));
        $this->assertSame(0, GalleryManager::remainingSlots(['a.jpg', 'b.jpg', 'c.jpg']));
    }
}
