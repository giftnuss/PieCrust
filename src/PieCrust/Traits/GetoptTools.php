<?php

namespace PieCrust\Traits;

use PieCrust\Command\Context;

trait GetoptTools
{
    /**
     * Use this when a value can be set by option or by operand.
     */
    protected function preferOption($option, Context $context)
    {
        $getopt = $context->getGetOpt();
        if(($opt = $getopt->getOption($option)) !== null) {
            return $opt;
        }
        return $getopt->getOperand(0);
    }
}
