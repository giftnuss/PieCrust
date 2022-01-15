<?php

namespace PieCrust\Command;

/**
 * The interface for piecrust command action.
 */
abstract class CommandAction
{
    public abstract function run(Context $context);
}
