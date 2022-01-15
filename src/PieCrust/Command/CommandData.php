<?php

namespace PieCrust\Command;

use PieCrust\Command\ICommandData;

use PieCrust\Command\Context;

/**
 * This class prepares the data for the command.
 * Until now all data is fetched from commandline options.
 * 
 * A subcommand can overwrite this by implementing a Data class.
 * @see Command::prepareContext
 */
class CommandData implements ICommandData
{
    public function prepareContext(Context $context)
    {
        $context->setData($context->getGetOpt()->getOptions());
    }
}
