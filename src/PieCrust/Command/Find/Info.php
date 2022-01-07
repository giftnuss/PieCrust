<?php

namespace PieCrust\Command\Find;

use PieCrust\Command\CommandInfo;

class Info extends CommandInfo
{
    protected $log;

    public function getName()
    {
        return 'find';
    }

    public function getBrief()
    {
        return "Find all pages, posts and templates in the website, with optional filtering features.";
    }

    public function requiresWebsite()
    {
        return true;
    }
    
    public function getOptions()
    {
        return array(
            array('long' => 'blog',
                  'description' => "Only return posts from the given blog.",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('long' => 'components',
                  'description' => "Return the page components, instead of the path, " .
                                   "separated by a pipe ('|').",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'exact',
                  'description' => "Treat the command argument as an exact " .
                                   "path to a file, as opposed to a pattern to match.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'full-path',
                  'description' => "Return full paths instead of root-relative paths.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'no-special',
                  'description' => "Don't return special pages like '_tag' and '_category'.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'pages',
                  'description' => 'Return pages',
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'pattern',
                  'description' => 'The pattern to match',
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('long' => 'posts',
                  'description' => "Return posts.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'templates',
                  'description' => 'Return templates',
                  'type' => CommandInfo::NO_ARGUMENT
            )
        );
    }
}
