<?php

namespace James2001\Bundle\OdtBundle\Tests;

use James2001\Bundle\OdtBundle\Factory;
use PHPUnit\Framework\TestCase;

class FactoryTest extends TestCase
{
    public function testCreateOdtObject()
    {
        $factory = new Factory();

        $this->assertInstanceOf('Odf', $factory->createOdtObject(__DIR__.'/test.odt'));
    }

    public function testCreateSegment()
    {
        $factory = new Factory();
        $odf = $factory->createOdtObject(__DIR__.'/test.odt');

        $this->assertInstanceOf('Segment', $factory->createSegment('articles', '<text:p>{titreArticle}</text:p>', $odf));
    }

    public function testFillTemplate()
    {
        $factory = new Factory();
        $odf = $factory->createOdtObject(__DIR__.'/test.odt');
        $odf->setVars('titre', 'My title');

        $articles = $odf->setSegment('articles');
        foreach (array('First', 'Second') as $title) {
            $articles->setVars('titreArticle', $title);
            $articles->setVars('texteArticle', 'Text of '.$title);
            $articles->merge();
        }
        $odf->mergeSegment($articles);

        $output = tempnam(sys_get_temp_dir(), 'odt');
        $odf->saveToDisk($output);

        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($output));
        $content = $zip->getFromName('content.xml');
        $zip->close();
        unlink($output);

        $this->assertContains('My title', $content);
        $this->assertContains('Text of First', $content);
        $this->assertContains('Text of Second', $content);
        $this->assertNotContains('{titre}', $content);
    }
}
