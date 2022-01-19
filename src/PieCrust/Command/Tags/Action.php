<?php

namespace PieCrust\Command\Tags;

use PieCrust\Command\Context;
use PieCrust\Command\CommandAction;
use PieCrust\Command\CommandException;
use PieCrust\Util\PathHelper;

class Action extends CommandAction
{
    protected $log;

    public function run(Context $context)
    {
        $this->log = $context->getLog();

        // Validate options.
        if ($context->get('order-name') &&
            $context->get('order_by_count')) {
            throw new CommandException("tags command: Can't specify both '--order-name' and '--order-count'.");
        }
        
        $blogKeys = $pieCrust->getConfig()->getValue('site/blogs');
        if ( count($context->get('blog'))) {
            foreach ($context->get('blog') as $blogKey) {
                if (!in_array($blogKey, $blogKeys)) {
                    throw new CommandException("tags command: No such blog in the website : {$blogKey}");
                }
            }
            $blogKeys = $result->command->args['blog'];
        }

        $tags = array();
        foreach ($blogKeys as $blogKey)
        {
            $callback = function($post) use (&$tags) {
                $postTags = $post->getConfig()->getValue('tags');
                if ($postTags)
                {
                    if (!is_array($postTags))
                        $postTags = array($postTags);
                    foreach ($postTags as $t)
                    {
                        if (!isset($tags[$t]))
                            $tags[$t] = 0;
                        $tags[$t] += 1;
                    }
                }
            };
            PageHelper::processPosts($pieCrust, $blogKey, $callback);
        }

        // Only print the count?
        if ($result->command->options['count'])
        {
            $logger->info(count($tags));
            return 0;
        }

        // Sort appropriately.
        $reverse = $result->command->options['reverse'];
        if ($result->command->options['order_by_name'])
        {
            if ($reverse)
                krsort($tags);
            else
                ksort($tags);
        }
        else if ($result->command->options['order_by_count'])
        {
            if ($reverse)
                array_multisort($tags, SORT_DESC);
            else
                array_multisort($tags, SORT_ASC);
        }

        // Print the list.
        $logger->info(count($tags) . " tags.");
        foreach ($tags as $t => $count)
        {
            $logger->info("{$t} ({$count} posts)");
        }
    }
}


}
