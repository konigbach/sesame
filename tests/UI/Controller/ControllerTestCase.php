<?php

declare(strict_types=1);

namespace Tests\UI\Controller;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

abstract class ControllerTestCase extends TestCase
{
    protected function setContainer(AbstractController $controller): void
    {
        $container = $this->createStub(ContainerInterface::class);
        $container->method('has')->willReturn(false);
        $container->method('get')->willReturn(null);

        $controller->setContainer($container);
    }
}
