<?php

namespace PieCrust\Command\Tags;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'tags';
    }

    public function getBrief()
    {
        return "Gets the list of tags used in the website.";
    }

    public function requiresWebsite()
    {
        return true;
    }

    public function getOptions()
    {
        return array(
            array('short' => 'n',
                  'long' => 'order-name',
                  'description' => "Orders the results by name.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('short' => 'c',
                  'long' => 'order-count',
                  'description' => "Orders the results by number of posts.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('short' => 'r',
                  'long' => 'reverse',
                  'description' =>  "Reverses the ordering.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'count',
                  'description' => "Prints only the number of tags.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'blog',
                  'description' => "Only go through the given blogs. By " .
                                   "default, this command goes through all "
                                   "the blogs in the website.",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            )
        );
    }
}
