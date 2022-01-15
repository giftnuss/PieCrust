<?php

namespace PieCrust\Unit\Tests;

use PieCrust\Tests\PieCrustTestCase;

use PieCrust\PieCrust;
use PieCrust\PieCrustException;

use PieCrust\Mock\MockFileSystem;


class PieCrustTest extends PieCrustTestCase
{
    /**
     * @covers PieCrust::__construct
     */
    public function testEmptyArgs()
    {
        $this->expectException(PieCrustException::class);
        try {
            $piecrust = new PieCrust();
        }
        catch(PieCrustException $exp) {
            $this->assertEquals("No root directory was specified.",
                $exp->getMessage());
            throw $exp;
        }
    }

    /**
     * @covers PieCrust::__construct
     */
    public function testDefaultPieCrust()
    {
        $fs = MockFileSystem::create();
        $app = new PieCrust(array('root' => $fs->url('kitchen')));

        $this->assertStringMatchesFormat('vfs://root_%i/kitchen/',$app->getRootDir());
        $this->assertTrue($app->isCachingEnabled());
        $this->assertFalse($app->isDebuggingEnabled());
        $this->assertFalse($app->isThemeSite());
    }

    /**
     * @covers PieCrust::addTemplateDir
     */
    public function testMissingTemplateDir()
    {
        $this->expectException(PieCrustException::class);
        $fs = MockFileSystem::create();
        $app = new PieCrust(array('root' => $fs->url('kitchen')));

        $app->addTemplatesDir($fs->url('kitchen/xxxxx'));
    }


    /**
     * @covers PieCrust::setPagesDir
     */
    public function testMissingPagesDir()
    {
        $this->expectException(PieCrustException::class);
        $fs = MockFileSystem::create();
        $app = new PieCrust(array('root' => $fs->url('kitchen')));

        $app->setPagesDir($fs->url('kitchen/xxxxx'));
    }

    /**
     * @covers PieCrust::setPagesDir
     */
    public function testSetPagesDir()
    {
        $fs = MockFileSystem::create();
        $app = new PieCrust(array('root' => $fs->url('kitchen')));
        $fs->withDir('my_pages');
        $app->setPagesDir($fs->url('my_pages'));

        $this->assertStringMatchesFormat('vfs://root_%i/my_pages/',
            $app->getPagesDir());

    }

    /**
     * @covers PieCrust::setPostsDir
     */
    public function testMissingPostsDir()
    {
        $this->expectException(PieCrustException::class);
        $fs = MockFileSystem::create();
        $app = new PieCrust(array('root' => $fs->url('kitchen')));

        $app->setPostsDir($fs->url('kitchen/xxxxx'));
    }
    
    
    /**
     * @covers PieCrust::setPostsDir
     */
    public function testGetPostsDir()
    {
        $fs = MockFileSystem::create();
        $app = new PieCrust(array('root' => $fs->url('kitchen')));
        mkdir($app->getPostsDir());
        $this->assertTrue(is_dir($app->getPostsDir()));         
    }
}

