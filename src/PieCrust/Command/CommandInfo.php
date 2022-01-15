<?php

namespace PieCrust\Command;

/**
 * The interface for piecrust command info.
 */
abstract class CommandInfo
{
    const NO_ARGUMENT = 1;
    const REQUIRED_ARGUMENT = 2;
    const OPTIONAL_ARGUMENT = 3;

    /**
     * Gets the name of the command.
     */
    public abstract function getName();

    /**
     * Gets the options definition
     */
    public abstract function getOptions();

    /**
     * Gets the brief description.
     */
    public abstract function getBrief();

    /**
     * Get a list of option names
     */
    public function getOptionNames()
    {
        $list = [];
        foreach($this->getOptions() as $opt) {
            $list[] = $opt['long'];
        }
        return $list;
    }

    /**
     * Gets whether this command requires an actual website to run.
     */
    public function requiresWebsite()
    {
        return true;
    }
}
