<?php

namespace PieCrust\Command;

use \Exception;
use PieCrust\IPieCrust;
use PieCrust\PieCrustException;

/*
 * The context for `piecrust` command.
 */
class Context
{
    protected $commandname;

    protected $namespace;

    protected $getopt;

    /**
     * The PieCrust application object
     */
    protected $app;

    public function __construct()
    {

    }

    public function setOption($name,$value)
    {
        $this->result[$name] = $value;
    }

    public function setCommandname($cmd)
    {
        $this->commandname = $cmd;
    }

    public function setNamespace($ns)
    {
        $this->namespace = $ns;
    }

    public function setApp($piecrust)
    {
        $this->app = $piecrust;
    }

    /**
     * Gets the PieCrust app related to the command being run.
     */
    public function getApp()
    {
        return $this->app;
    }
    
    /**
     * Set the parsed command line result
     */
    public function setGetOpt($getopt)
    {
        $this->getopt = $getopt;
    }

    /**
     * Returns the parser result.
     */
    public function getGetOpt()
    {
        return $this->getopt;
    }

    /**
     * Returns the logger.
     */
    public function getLog()
    {
        return $this->getApp()->getEnvironment()->getLog();
    }

    protected $debuggingEnabled;
    /**
     * Returns whether the command should print debug messages.
     */
    public function isDebuggingEnabled()
    {
        return $this->debuggingEnabled;
    }
}

