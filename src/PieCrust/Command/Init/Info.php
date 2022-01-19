<?php

namespace PieCrust\Command\Init;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'init';
    }

    public function getBrief()
    {
        return "Creates a new empty PieCrust website.";
    }

    public function requiresWebsite()
    {
        return false;
    }

    public function getOptions()
    {
        return array(
            array('short' => 'd',
                  'long' => 'destination',
                  'description' => "The destination directory in which to create the website.",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            )
        );
    }
}
