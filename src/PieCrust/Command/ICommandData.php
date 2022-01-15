<?php

namespace PieCrust\Command;

use PieCrust\Command\Context;

interface ICommandData
{
    public function prepareContext(Context $context);
}
