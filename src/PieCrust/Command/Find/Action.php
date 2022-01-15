<?php

namespace PieCrust\Command\Find;

use PieCrust\PieCrustException;
use PieCrust\Command\Context;
use PieCrust\Command\CommandAction;

class Action extends CommandAction
{
    public function run(Context $context)
    {
        $pieCrust = $context->getApp();
        $result = $context->getGetOpt();
        $log = $context->getLog();

        $environment = $pieCrust->getEnvironment();

        $extensionName = $result->command->command_name;
        
        return '';
        $extensions = $environment->getCommandExtensions($this->getName());
        foreach ($extensions as $ext) {
            if ($ext->getName() == $extensionName) {
                $ext->run($context);
                return;
            }
        }
        throw new PieCrustException("No such extension for the `prepare` command: " . $extensionName);
    }
}
