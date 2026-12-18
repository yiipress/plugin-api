<?php

declare(strict_types=1);

namespace YiiPress\Tests\Unit;

use PHPUnit\Framework\TestCase;
use YiiPress\Content\Model\Entry;
use YiiPress\Content\Model\SiteConfig;
use YiiPress\Processor\AssetProcessorInterface;
use YiiPress\Processor\ContentProcessorInterface;
use YiiPress\Processor\RootPathAwareProcessorInterface;
use YiiPress\Processor\SiteConfigAwareProcessorInterface;

final class ProcessorApiTest extends TestCase
{
    public function testContractsLoadWithoutTheEngine(): void
    {
        self::assertTrue(interface_exists(ContentProcessorInterface::class));
        self::assertTrue(interface_exists(AssetProcessorInterface::class));
        self::assertTrue(interface_exists(RootPathAwareProcessorInterface::class));
        self::assertTrue(interface_exists(SiteConfigAwareProcessorInterface::class));
        self::assertTrue(class_exists(Entry::class));
        self::assertTrue(class_exists(SiteConfig::class));
    }
}
