<?php

namespace Tests;

use HirdeshVashishtha\WebpTurbo\WebpTurboServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [WebpTurboServiceProvider::class];
    }
}
