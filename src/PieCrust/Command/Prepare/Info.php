<?php

namespace PieCrust\Command\Prepare;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'prepare';
    }

    public function getBrief()
    {
        return "Helps with the creation of content in the website.";
    }

    public function getOptions()
    {
        return array();
    }
}
