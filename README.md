<p align="center">
    <a href="https://github.com/yiipress" target="_blank">
        <img src="./logo.svg" height="100px" alt="YiiPress Plugin API">
    </a>
    <h1 align="center">YiiPress Plugin API</h1>
    <br>
</p>

[![Tests](https://github.com/yiipress/plugin-api/actions/workflows/run-tests.yml/badge.svg)](https://github.com/yiipress/plugin-api/actions/workflows/run-tests.yml)
[![Static Analysis](https://github.com/yiipress/plugin-api/actions/workflows/static-analysis.yml/badge.svg)](https://github.com/yiipress/plugin-api/actions/workflows/static-analysis.yml)
[![Coverage](https://github.com/yiipress/plugin-api/actions/workflows/coverage.yml/badge.svg)](https://github.com/yiipress/plugin-api/actions/workflows/coverage.yml)
[![Mutation Tests](https://github.com/yiipress/plugin-api/actions/workflows/mutation.yml/badge.svg)](https://github.com/yiipress/plugin-api/actions/workflows/mutation.yml)
[![Workflow Security](https://github.com/yiipress/plugin-api/actions/workflows/zizmor.yml/badge.svg)](https://github.com/yiipress/plugin-api/actions/workflows/zizmor.yml)

This package provides the interfaces and input models for [YiiPress](https://github.com/yiipress/engine)
content processors. Use it to develop and test a processor without installing the engine or its native extensions.

## Requirements

- PHP 8.5 or later in the PHP 8 series.
- The `mbstring` extension.

## Installation

Run these commands in your processor project to install the package from GitHub.

```shell
composer config repositories.yiipress-plugin-api vcs https://github.com/yiipress/plugin-api
composer require yiipress/plugin-api:dev-master
```

YiiPress supplies the API at runtime. Avoid bundling a second copy with your processor.

## General usage

Implement `ContentProcessorInterface` to transform an entry. This example replaces `[title]` with the entry title.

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

| Interface in `YiiPress\Processor` | Purpose |
| --- | --- |
| `ContentProcessorInterface` | Transform content for an entry |
| `AssetProcessorInterface` | Supply head markup and asset files |
| `RootPathAwareProcessorInterface` | Receive the current root path |
| `SiteConfigAwareProcessorInterface` | Receive the site configuration |

See the [processor documentation](https://github.com/yiipress/engine/blob/master/docs/plugins.md)
for registration and pipeline order.

## Contributing

See the [contributing guide](.github/CONTRIBUTING.md) for local development and coding conventions.

## License

YiiPress Plugin API is free software. It is released under the terms of the BSD License.
Please see [`LICENSE.md`](./LICENSE.md) for more information.
