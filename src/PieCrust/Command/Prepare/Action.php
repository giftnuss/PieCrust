<?php

namespace PieCrust\Command\Prepare;

use GetOpt\GetOpt;

use PieCrust\PieCrustException;
use PieCrust\Command\Command;
use PieCrust\Command\Context;
use PieCrust\Command\CommandAction;
use PieCrust\Command\CommandInfo;

class Action extends CommandAction
{
    public function run(Context $context)
    {
        $pieCrust = $context->getApp();
        $result = $context->getGetOpt();
        $log = $context->getLog();

        $environment = $pieCrust->getEnvironment();
        $operands = $result->getOperands();
        
        static $knownCommands = ['feed','page','post'];
        
        if(in_array($operands[0],$knownCommands)) {
            $newcommand = 'prepare-' . array_shift($operands);
            $args = array_merge( [$newcommand] , $operands ,
                $this->flattenOptions($result) );
            
            $command = new Command($context->getCommand());
            return $command->run($args);
        }
        else {
            throw new CommandException("No known subcommand found.");
        }
    }
    
    protected function flattenOptions($getopt)
    {
        $result = [];
        foreach($getopt->getOptions() as $key => $value) {
            $option = $getopt->getOption($key,true);
            // Long / Short question?
            $result[] = "--" . $option->getLong();
            // This is not clean - GetOpt Constants
            if(!($option->getMode() === GetOpt::NO_ARGUMENT)) {
                $result[] = "$option"; // call __toString
            }
        }
        return $result;
    }
}
