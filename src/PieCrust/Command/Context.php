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
    /**
     * The PieCrust application object
     */
    protected $app;
    
    /**
     * The PieCrust\Command\Command instance
     */
    protected $command;

    protected $commandname;

    protected $namespace;

    protected $getopt;
    
    protected $debuggingEnabled = false;
    
    protected $data = []; 

    public function __construct()
    {

    }
    
    public function setCommand(Command $cmd)
    {
        $this->command = $cmd;
    }
    
    public function getCommand()
    {
        return $this->command;
    }

    public function setData($data)
    {
        $this->data = $data;
    }
    
    public function getData()
    {
        return $this->data;
    }
    
    public function get($key)
    {
        if(array_key_exists($key, $this->data)) {
            return $this->data[$key];
        }
        throw new CommandException("There is no data for '$key' defined.");
    }
    
    public function set($key,$value)
    {
        $this->data[$key] = $value;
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

    /**
     * Returns whether the command should print debug messages.
     */
    public function isDebuggingEnabled()
    {
        return $this->debuggingEnabled;
    }
}

