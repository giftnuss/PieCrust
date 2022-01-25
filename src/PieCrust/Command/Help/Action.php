<?php

namespace PieCrust\Command\Help;

use PieCrust\Command\Command;
use PieCrust\Command\Context;
use PieCrust\Command\CommandAction;

use PieCrust\Command\CommandException;

class Action extends CommandAction
{
    public function run(Context $context)
    {
        $getopt = $context->getGetOpt();
        $operands = $getopt->getOperands();
        
        if(empty($operands)) {
            $command = new Command($context->getCommand());
            try {
                $command->run([]);
            }
            catch(CommandException $exp) {
                $str = $exp->getMessage();
                echo trim(strstr($str, "\n\n"));
            }
        }
    }
}
