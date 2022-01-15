<?php

namespace PieCrust\Unit\Tests;

use ReflectionClass;

use PieCrust\Tests\PieCrustTestCase;
use PieCrust\Command\Command;

class CommandTest extends PieCrustTestCase
{
    /**
     * @covers PieCrust\Command\Command::__construct
     */
    public function testConstructor()
    {
        $command = new Command();
        $this->assertTrue(true);
    }
    
    public function testAttributes()
    {
        $this->assertClassHasAttribute('commands', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('context', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('data', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('piecrust', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('rootdir', 'Piecrust\\Command\\Command');
    }
    
    /**
     * @covers Piecrust\Command\Command::setup
     */
    public function testSetup()
    {
        $command = new Command();
        $command->setup();
        
        $reflection = new ReflectionClass(\PieCrust\Command\Command::class);
        $commandsprop = $reflection->getProperty('commands');
        $commandsprop->setAccessible(true);
        
        $commands = $commandsprop->getValue($command);
        $this->assertContainsOnly('string', $commands);
        $this->assertCount(3, $commands);
    }
}
