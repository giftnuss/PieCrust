<?php

namespace PieCrust\Baker\Processors;

use PieCrust\IPieCrust;
use PieCrust\PieCrustException;
use PieCrust\Baker\IBaker;


abstract class BaseProcessor
{
    public function initialize(IPieCrust $pieCrust)
    {
        $this->pieCrust = $pieCrust;
    }

    public function getLog()
    {
        return $this->pieCrust->getEnvironment()->getLog();
    }
    
    public function onBakeStart(IBaker $baker)
    {
    }
    
    public function onBakeEnd()
    {
    }
    
    public function isBypassingStructuredProcessing()
    {
        return false;
    }

    public function isDelegatingDependencyCheck()
    {
        return true;
    }

    public function getDependencies($path)
    {
        return null;
    }
}
