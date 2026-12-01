<?php

declare(strict_types=1);

namespace James2001\Bundle\OdtBundle;

use Odtphp\Odf;
use Odtphp\Segment;

/**
 * Creates odtphp objects, so they can be injected and mocked.
 */
class Factory
{
    /**
     * @param string               $filename path to the ODT template
     * @param array<string, mixed> $config   odtphp options (DELIMITER_LEFT, DELIMITER_RIGHT, PATH_TO_TMP, ZIP_PROXY)
     */
    public function createOdtObject(string $filename, array $config = []): Odf
    {
        return new Odf($filename, $config);
    }

    public function createSegment(string $name, string $xml, Odf $odf): Segment
    {
        return new Segment($name, $xml, $odf);
    }
}
