<?php

namespace PieCrust\Main;

use PieCrust\Command\Command;
use PieCrust\Command\CommandInfo;

/**
 * The piecrust command line application.
 */
class Application
{
    /**
     * The command
     */
    protected $command;

    /**
     * Builds a new instance of piecrust command.
     */
    public function __construct()
    {
        $this->command = new Command;
        $this->setup();
    }

    /**
     * Prepare default options and commands.
     */
    protected function setup()
    {
        foreach($this->getOptions() as $opt) {
            $this->registerOption($opt);
        }
        $this->registerCommand('PieCrust\\Command\\Bake');
        $this->registerCommand('PieCrust\\Command\\Find');
        $this->registerCommand('PieCrust\\Command\\Help');
        $this->registerCommand('PieCrust\\Command\\Init');
        $this->registerCommand('PieCrust\\Command\\Prepare');
        $this->registerCommand('PieCrust\\Command\\PreparePage');
        $this->registerCommand('PieCrust\\Command\\PreparePost');

    }

    public function registerOption($opt)
    {
        $this->command->registerOption($opt);
    }

    public function registerCommand($namespace)
    {
        $this->command->registerCommand($namespace);
    }

    public function run ($args)
    {
        $this->command->run($args);
    }

    protected function getOptions()
    {
        return array(
            array('long' => 'config',
                  'description' => "The configuration variant to use for this command.",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('long' => 'debug',
                  'description' => "Show debug information.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'log',
                  'description' => "Send log messages to the specified file.",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('long' => 'no-cache',
                  'description' => "When applicable, disable caching.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'quiet',
                  'description' => "Print only important information.",
                  'type' => CommandInfo::NO_ARGUMENT
            ),
            array('long' => 'root',
                  'description' => "The root directory of the website (defaults to the first parent of the current directory that contains a '_content' directory).",
                  'type' => CommandInfo::REQUIRED_ARGUMENT
            ),
            array('long' => 'theme',
                  'description' => "Treat a theme like a website.",
                  'type' => CommandInfo::NO_ARGUMENT
            )
        );
    }
}
