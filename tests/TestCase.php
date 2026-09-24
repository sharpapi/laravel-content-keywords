<?php

declare(strict_types=1);

namespace SharpAPI\ContentKeywords\Tests;

use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;
use SharpAPI\ContentKeywords\ContentKeywordsProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [ContentKeywordsProvider::class];
    }
}
