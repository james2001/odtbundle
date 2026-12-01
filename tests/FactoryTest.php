<?php

declare(strict_types=1);

namespace James2001\Bundle\OdtBundle\Tests;

use James2001\Bundle\OdtBundle\Factory;
use Odtphp\Odf;
use Odtphp\Segment;
use PHPUnit\Framework\TestCase;

class FactoryTest extends TestCase
{
    public function testCreateOdtObject(): void
    {
        $factory = new Factory();

        $this->assertInstanceOf(Odf::class, $factory->createOdtObject(__DIR__.'/test.odt'));
    }

    public function testCreateSegment(): void
    {
        $factory = new Factory();
        $odf = $factory->createOdtObject(__DIR__.'/test.odt');

        $this->assertInstanceOf(Segment::class, $factory->createSegment('articles', '<text:p>{titreArticle}</text:p>', $odf));
    }

    public function testFillTemplate(): void
    {
        $factory = new Factory();
        $odf = $factory->createOdtObject(__DIR__.'/test.odt');
        $odf->setVars('titre', 'My title');

        $articles = $odf->setSegment('articles');
        foreach (['First', 'Second'] as $title) {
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

        $this->assertStringContainsString('My title', $content);
        $this->assertStringContainsString('Text of First', $content);
        $this->assertStringContainsString('Text of Second', $content);
        $this->assertStringNotContainsString('{titre}', $content);
    }
}
