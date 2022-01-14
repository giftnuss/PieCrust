<?php

namespace PieCrust\Command\PreparePost;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    public function getName()
    {
        return 'prepare-post';
    }
    
    public function getBrief()
    {
        return 'Prepare a new post.';
    }
    
    public function getOptions()
    {
        return array(
            array('long' => 'slug',
                  'description' => "The slug of the new post.",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('short' => 'b',
                  'long' => 'blog',
                  'description' => "Adds the post in the given blog (defaults to the first declared blog).",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            )
        );
    }
}
