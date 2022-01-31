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
        $this->assertClassHasAttribute('piecrust', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('rootdir', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('registeredOption', 'Piecrust\\Command\\Command');
        $this->assertClassHasAttribute('registeredCommands', 'Piecrust\\Command\\Command');
    }
}
