<?php

namespace PieCrust\Command\PreparePage;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'prepare-page';
    }
    
    public function getBrief()
    {
        return "Creates a page.";
    }
    
    public function getOptions()
    {
        return array(
             array('long' => 'slug',
                   'description' => "The slug of the new page.",
                   'type' => CommandInfo::REQUIRED_ARGUMENT
            )
        );
    }
}
