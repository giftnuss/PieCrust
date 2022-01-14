<?php

namespace PieCrust\Command\PreparePost;

use PieCrust\Command\CommandAction;
use PieCrust\Command\Context;
use PieCrust\IO\FileSystem;
use PieCrust\PieCrustException;
use PieCrust\Util\PieCrustHelper;

class Action extends CommandAction
{
    public function run(Context $context)
    {
        $result = $context->getGetOpt();
        $app = $context->getApp();
        $log = $context->getLog();

        // Create the posts directory if it doesn't exist.
        if (!is_dir($app->getPostsDir())) {
            $postsDir = $app->getPostsDir();
            $log->info("Creating posts directory: {$postsDir}");
            mkdir($postsDir, 0777, true);
        }

        // Create the relative path of the new post by using the
        // path format of the website's post file-system.
        $slug = $context->get('slug');
        $captureGroups = array(
            'day' => date('d'),
            'month' => date('m'),
            'year' => date('Y'),
            'slug' => $slug,
            'ext' => 'md'
        );

        // Create the full path.
        $fs = $app->getEnvironment()->getFileSystem();
        $pathInfo = $fs->getPostPathInfo(
            $blogKey,
            $captureGroups,
            FileSystem::PATHINFO_CREATING
        );
        $fullPath = $pathInfo['path'];
        $relativePath = PieCrustHelper::getRelativePath($app, $fullPath);
        if (file_exists($fullPath)) {
            throw new PieCrustException("Post already exists: {$relativePath}");
        }
        $log->info("Creating new post: {$relativePath}");

        // Create the title and time of post.
        $title = preg_replace('/[\-_]+/', ' ', $slug);
        $title = ucwords($title);
        $time = date('H:i:s');

        // Write the contents.
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }
        $f = fopen($fullPath, 'w');
        fwrite($f, "---\n");
        fwrite($f, "title: {$title}\n");
        fwrite($f, "time: {$time}\n");
        fwrite($f, "---\n");
        fwrite($f, "My new blog post!\n");
        fclose($f);
    }
}
