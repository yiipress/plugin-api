<?php

declare(strict_types=1);

namespace YiiPress\Tests\Unit\Content\Model;

use YiiPress\Content\Model\Entry;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertSame;

final class EntryBodyTest extends TestCase
{
    public function testBodyIsLoadedOncePerEntryInstance(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'yiipress_entry_body_');
        $header = "---\ntitle: Test\n---\n";
        file_put_contents($file, $header . 'First body.' . 'Extra');

        try {
            $entry = new Entry(
                filePath: $file,
                collection: 'blog',
                slug: 'test',
                title: 'Test',
                date: new DateTimeImmutable('2024-01-01'),
                draft: false,
                tags: [],
                categories: [],
                authors: [],
                summary: '',
                permalink: '',
                layout: '',
                theme: '',
                weight: 0,
                language: '',
                redirectTo: '',
                extra: [],
                bodyOffset: strlen($header),
                bodyLength: strlen('First body.'),
            );

            assertSame('First body.', $entry->body());

            file_put_contents($file, 'Second body');

            assertSame('First body.', $entry->body());
        } finally {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
