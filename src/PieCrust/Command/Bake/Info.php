<?php

namespace PieCrust\Command\Bake;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'bake';
    }

    public function getBrief()
    {
        return 'Bakes your PieCrust website into a bunch of static HTML files.';
    }

    public function getOptions()
    {
        return array(
            array('short' => 'o',
                  'long' => 'output',
                  'description' => "The directory to put all the baked HTML files in (defaults to '_counter').",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('short' => 'f',
                  'long' => 'force',
                  'description' => "Force re-baking the entire website.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'portable',
                  'description' => "Uses relative paths for all URLs.",
                  'type' => CommandInfo::NO_ARGUMENT
        ));
    }
}
