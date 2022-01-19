<?php

namespace PieCrust\Command\Init;

use PieCrust\Command\Context;
use PieCrust\Command\CommandAction;
use PieCrust\Util\PathHelper;

class Action extends CommandAction
{
    protected $log;

    public function run(Context $context)
    {
        $this->log = $context->getLog();

        $rootDir = $context->get('destination');
        if (!$rootDir) {
            $rootDir = getcwd();
        }

        $this->initializeWebsite(
            $rootDir,
            array(
               // 'apache' => $context->get('apache'),
               // 'iis' => $context->get('iis')
            )
        );
    }
    
    protected function initializeWebsite($rootDir, $options = array())
    {
        // Make sure the root directory exists.
        $rootDir = rtrim($rootDir, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($rootDir)) {
            $this->createDirectory($rootDir, '');
        }
    }
    
    
    protected function createDirectory($rootDir, $dir, $makeWritable = false)
    {
        PathHelper::ensureDirectory($rootDir . $dir, $makeWritable);
    }

}
