<?php

namespace PieCrust\Command\Help;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'help';
    }
    
    public function getBrief()
    {
        return "Display command help.";
    }
    
    public function getOptions()
    {
        return [];
    }
    
    public function requiresWebsite()
    {
        return false;
    }
}
