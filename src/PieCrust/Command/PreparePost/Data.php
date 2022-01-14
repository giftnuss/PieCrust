<?php

namespace PieCrust\Command\PreparePost;

use PieCrust\Command\CommandData;
use PieCrust\Command\CommandException;
use PieCrust\Command\Context;
use PieCrust\Traits\GetoptTools;

class Data extends CommandData
{
    use GetoptTools;
    
    public function prepareContext(Context $context)
    {
        $this->setupSlug($context);
        $this->setupBlog($context);
    }
    
    protected function setupSlug($context)
    {
        $slug = $this->preferOption('slug', $context);
        if($slug === null) {
            throw new CommandException("Prepare post needs option: slug.");
        }
        else {
            // how to validate?
            $context->set('slug',$slug);
        }        
    }
    
    /**
     * Figure out which blog to create this post for (if the website
     * is hosting several blogs).
     */
    protected function setupBlog($context)
    {
        $config = $context->getApp()->getConfig();
        $blogKey = $context->getGetOpt()->getOption('blog');
        $blogKeys = $config->getValue('site/blogs');
        if ($blogKey == null) {
            $blogKey = $blogKeys[0];
        }
        else if (!in_array($blogKey, $blogKeys)) {
            throw new CommandException("Specified blog '{$blogKey}' is not one of the known blogs in this website: " . implode(', ', $blogKeys));
        }
        $context->set('blog', $blogKey);
    }
}
