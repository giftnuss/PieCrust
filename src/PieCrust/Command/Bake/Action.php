<?php

namespace PieCrust\Command\Bake;

use PieCrust\Command\Context;
use PieCrust\Command\CommandAction;

class Action extends CommandAction
{    
    public function run(Context $context)
    {
        $pieCrust = $context->getApp();

        // Set-up the app and the baker.
        $bakerParameters = array(
            'smart' => !$context->get('force'),
            'clean_cache' => $context->get('force'),
            'config_variant' => $context->get('config_variant')
        );
        if( $context->get('output')){
            $bakerParameters['output'] =  $context->get('output');
        }
        $baker = new PieCrustBaker($pieCrust, $bakerParameters);

        if ($result->get('portable_urls')) {
            $pieCrust->getConfig()->setValue('baker/portable_urls', true);
            // Also disable pretty URLs because it doesn't make much sense
            // when there's no web server handling default documents.
            $pieCrust->getConfig()->setValue('site/pretty_urls', false);
        }

        // Start baking!
        $baker->bake();
    }
}
