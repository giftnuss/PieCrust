<?php

namespace PieCrust\Unit\Tests;

use ReflectionClass;

use PieCrust\Tests\PieCrustTestCase;
use PieCrust\Command\CommandException;
use PieCrust\Command\Context;

class CommandContextTest extends PieCrustTestCase
{
    /**
     * @covers PieCrust\Command\Context::__construct
     */
    public function testConstructor()
    {
        $context = new Context();
        $this->assertTrue(true);
    }
    
    public function testAttributes()
    {
        $this->assertClassHasAttribute('app', 'Piecrust\\Command\\Context');
        $this->assertClassHasAttribute('commandname', 'Piecrust\\Command\\Context');
        $this->assertClassHasAttribute('data', 'Piecrust\\Command\\Context');
        $this->assertClassHasAttribute('namespace', 'Piecrust\\Command\\Context');
        $this->assertClassHasAttribute('getopt', 'Piecrust\\Command\\Context');
        $this->assertClassHasAttribute('debuggingEnabled', 'Piecrust\\Command\\Context');
    }
    
    public function testGetUnknownData()
    {
        $this->expectException(CommandException::class);
        $conext = new Context();
        $context->get('undef');
    }
}
