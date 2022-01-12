<?php

namespace PieCrust\Unit\Tests;

use PieCrust\Tests\PieCrustTestCase;
use PieCrust\Command\Command;
use PieCrust\Command\Context;

class TraitGetoptToolsTest extends PieCrustTestCase
{    
    public function testPreferOptionWithOption()
    {
        $chef = new Command();
        $chef->setup();
        $chef->run(['prepare-post','--slug','gibberish']);
        
        $this->assertEquals($chef->getContext()->get('slug'),'gibberish');
    }
    
    public function testPreferOptionWithOperand()
    {
        $chef = new Command();
        $chef->setup();
        $chef->run(['prepare-post','slugish']);
        
        $this->assertEquals($chef->getContext()->get('slug'),'slugish');
    }
    
    public function testPreferOptionWithBoth()
    {
        $chef = new Command();
        $chef->setup();
        $chef->run(['prepare-post','slugish', '--slug', 'dufte']);
        
        $this->assertEquals($chef->getContext()->get('slug'),'dufte');
    }
}
