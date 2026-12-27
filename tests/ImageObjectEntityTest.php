<?php

declare(strict_types=1);

namespace JDZ\JsonLd\Tests;

use PHPUnit\Framework\TestCase;
use JDZ\JsonLd\ImageObjectEntity;

class ImageObjectEntityTest extends TestCase
{
    public function testReadSizeReadsALocalImage(): void
    {
        $tmpFile = sys_get_temp_dir() . '/jdz_test_' . uniqid() . '.png';

        // Create a minimal 1x1 PNG
        $img = imagecreatetruecolor(100, 50);
        imagepng($img, $tmpFile);

        try {
            $image = new ImageObjectEntity();
            $result = $image->make($tmpFile)->readSize();

            $this->assertEquals($tmpFile, $image->get('url'));
            $this->assertEquals(100, $image->get('width'));
            $this->assertEquals(50, $image->get('height'));
            $this->assertSame($image, $result);
        } finally {
            unlink($tmpFile);
        }
    }

    /** 2.0.0: make() reads nothing (it downloaded the image while the page rendered) */
    public function testMakeReadsNoImage(): void
    {
        $tmpFile = sys_get_temp_dir() . '/jdz_test_' . uniqid() . '.png';
        imagepng(imagecreatetruecolor(100, 50), $tmpFile);

        try {
            $image = (new ImageObjectEntity())->make($tmpFile);

            $this->assertSame(['@type' => 'ImageObject', 'url' => $tmpFile], $image->json);
        } finally {
            unlink($tmpFile);
        }
    }

    public function testMakeTakesTheSize(): void
    {
        $image = (new ImageObjectEntity())->make('https://example.com/a.jpg', 640, 480);

        $this->assertSame([640, 480], [$image->get('width'), $image->get('height')]);
        // an image that cannot be read keeps the size given
        $missing = (new ImageObjectEntity())->make(sys_get_temp_dir() . '/jdz-jsonld-missing.jpg', 640, 480)->readSize();
        $this->assertSame([640, 480], [$missing->get('width'), $missing->get('height')]);
    }

    public function testReadSizeOfAnUnreadableImageSetsNothing(): void
    {
        // A local path that does not exist: no network, and no PHP warning (failOnWarning)
        $missing = sys_get_temp_dir() . '/jdz-jsonld-missing-' . uniqid() . '.jpg';

        $image = new ImageObjectEntity();
        $image->make($missing)->readSize();

        $this->assertEquals($missing, $image->get('url'));
        $this->assertFalse($image->has('width'));
        $this->assertFalse($image->has('height'));
    }

    /** 1.1.0: a NUL byte is no image either (getimagesize() threw a ValueError, @ or not) */
    public function testAUrlWithANulByteSetsOnlyTheUrl(): void
    {
        $image = (new ImageObjectEntity())->make("https://example.com/a\0b.jpg")->readSize();

        $this->assertSame("https://example.com/a\0b.jpg", $image->get('url'));
        $this->assertFalse($image->has('width'));
    }

    public function testUrlToImageObjectEntityFromBaseEntity(): void
    {
        $tmpFile = sys_get_temp_dir() . '/jdz_test_' . uniqid() . '.png';

        $img = imagecreatetruecolor(200, 100);
        imagepng($img, $tmpFile);

        try {
            $entity = new ImageObjectEntity();
            $imageObj = $entity->urlToImageObjectEntity($tmpFile);

            $this->assertInstanceOf(ImageObjectEntity::class, $imageObj);
            $this->assertEquals($tmpFile, $imageObj->get('url'));
            $this->assertFalse($imageObj->has('width'));
        } finally {
            unlink($tmpFile);
        }
    }
}
