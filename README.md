# YiiPress plugin API

This Composer library supplies the interfaces for content processors and the models they receive.
It requires PHP 8.5 and mbstring. A processor can use it without installing the engine or its
native Markdown and syntax highlighting extensions.

| Interface in `YiiPress\Processor` | Purpose |
| --- | --- |
| `ContentProcessorInterface` | Transform content for an entry |
| `AssetProcessorInterface` | Supply head markup and asset files |
| `RootPathAwareProcessorInterface` | Receive the current root path |
| `SiteConfigAwareProcessorInterface` | Receive the site configuration |

## Install

Run these commands in your processor project to install the API from GitHub.

```sh
composer config repositories.yiipress-plugin-api vcs https://github.com/yiipress/plugin-api
composer require yiipress/plugin-api:dev-main
```

## Write a processor

```php
<?php

use YiiPress\Content\Model\Entry;
use YiiPress\Processor\ContentProcessorInterface;

final class TitleProcessor implements ContentProcessorInterface
{
    public function process(string $content, Entry $entry): string
    {
        return str_replace('[title]', $entry->title, $content);
    }
}
```

[YiiPress](https://github.com/yiipress/engine) supplies the API at runtime. Avoid bundling a
second copy with your processor.
