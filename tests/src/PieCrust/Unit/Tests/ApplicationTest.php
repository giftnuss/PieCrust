<?php

namespace PieCrust\Unit\Tests;

use ReflectionClass;

use PieCrust\Tests\PieCrustTestCase;
use PieCrust\Main\Application;

class ApplicationTest extends PieCrustTestCase
{
    public function testConstructor()
    {
        $command = new Application();
        $this->assertTrue(true);
    }
    
    public function testAttributes()
    {
        $this->assertClassHasAttribute('command', 'Piecrust\\Main\\Application');
    }
    
    public function testSetup()
    {
        $app = new Application();
        
        $reflection = new ReflectionClass(\PieCrust\Main\Application::class);
        $commandprop = $reflection->getProperty('command');
        $commandprop->setAccessible(true);
        $command = $commandprop->getValue($app);
        
        $reflection = new ReflectionClass(\PieCrust\Command\Command::class);
        $commandsprop = $reflection->getProperty('commands');
        $commandsprop->setAccessible(true);
        $commands = $commandsprop->getValue($command);
        
        $this->assertContainsOnly('string', $commands);
        $this->assertCount(7, $commands);
    }
}
