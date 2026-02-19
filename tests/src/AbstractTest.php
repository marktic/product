<?php

use Bytic\Phpqa\PHPUnit\TestCase;
use Marktic\Product\ProductServiceProvider;
use Nip\Config\Config;
use Nip\Container\Utility\Container;

/**
 * Class AbstractTest
 */
abstract class AbstractTest extends TestCase
{
    protected function loadConfig(array $data = []): void
    {
        $config = \Marktic\Phpqa\Tests\config();
        $configNew = new Config(['mkt_product' => $data], true);
        Container::container()->set('config', $config->merge($configNew));
    }

    protected function loadConfigFromFixture(string $name): void
    {
        $config = require \Marktic\Phpqa\Tests\TEST_FIXTURE_PATH . '/config/' . $name . '.php';
        $this->loadConfig($config);
    }

    protected function loadServiceProvider(): ProductServiceProvider
    {
        $container = Container::container();
        $provider = new ProductServiceProvider();
        $provider->setContainer($container);
        $provider->register();
        return $provider;
    }
}
