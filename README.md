# OdtBundle

[![CI](https://github.com/james2001/odtbundle/actions/workflows/ci.yml/badge.svg?branch=2.x)](https://github.com/james2001/odtbundle/actions/workflows/ci.yml)
[![Latest Stable Version](https://img.shields.io/packagist/v/james2001/odtbundle)](https://packagist.org/packages/james2001/odtbundle)
[![Total Downloads](https://img.shields.io/packagist/dt/james2001/odtbundle)](https://packagist.org/packages/james2001/odtbundle)
[![License](https://img.shields.io/packagist/l/james2001/odtbundle)](LICENSE)

Symfony bundle that fills ODT (OpenDocument Text) templates: variables, repeated
segments and images, thanks to the [odtphp](https://github.com/james2001/odtphp) library.

## Which version should I use?

| Bundle | Branch | PHP           | Symfony       | ODT library                         |
|--------|--------|---------------|---------------|-------------------------------------|
| 3.x    | `3.x`  | 8.1+          | 6.4, 7.x, 8.x | `james2001/odtphp` 2.x              |
| **2.x**| `2.x`  | 7.2.5 – 8.x   | 4.4, 5.4      | `james2001/odtphp` 1.x or 2.x       |
| 1.x    | `1.x`  | 5.3.3 – 7.4   | 2.3 – 3.4     | `cybermonde/odtphp` 1.x             |

You don't have to pick by hand: `composer require james2001/odtbundle` installs
the newest version compatible with your PHP and Symfony versions.

This branch (2.x) targets Symfony 4.4 and 5.4 applications. It only receives
fixes: new features go to 3.x.

## Installation

```bash
composer require james2001/odtbundle
```

With Symfony Flex the bundle is enabled automatically. Otherwise add it to
`config/bundles.php`:

```php
return [
    // ...
    James2001\Bundle\OdtBundle\James2001OdtBundle::class => ['all' => true],
];
```

The PHP `zip` extension is used by default to read and write ODT files.

## Usage

Write a template in LibreOffice with `{tags}`, and `[!-- BEGIN name --]` /
`[!-- END name --]` around the part to repeat, then inject the factory:

```php
use James2001\Bundle\OdtBundle\Factory;

class InvoiceController extends AbstractController
{
    public function download(Factory $odtFactory): Response
    {
        $odf = $odtFactory->createOdtObject($this->getParameter('kernel.project_dir').'/templates/invoice.odt');
        $odf->setVars('title', 'My document');

        $articles = $odf->setSegment('articles');
        foreach ($items as $item) {
            $articles->setVars('articleTitle', $item->getTitle());
            $articles->merge();
        }
        $odf->mergeSegment($articles);

        $file = tempnam(sys_get_temp_dir(), 'odt');
        $odf->saveToDisk($file);

        return $this->file($file, 'invoice.odt')->deleteFileAfterSend();
    }
}
```

The factory is also available as the public `james2001_odt.factory` service. See
the [odtphp README](https://github.com/james2001/odtphp) for every available method.

### Charset

`setVars()` doesn't expect the same charset with every odtphp version: odtphp 2.x
(installed on PHP 8.1+) expects UTF-8, odtphp 1.x (older PHP) expects ISO-8859-1.
Pass the charset to get the same result everywhere:

```php
$odf->setVars('title', $title, true, 'UTF-8');
```

## Upgrading from 1.x

- The ODT classes now come from `james2001/odtphp`: `\Odf` becomes `Odtphp\Odf` and
  `\Segment` becomes `Odtphp\Segment`. The methods are the same.
- On PHP 8.1+, odtphp 2.x is installed and `setVars()` expects UTF-8 by default
  instead of ISO-8859-1 (see "Charset" above).
- `Factory::createOdtObject()` and `Factory::createSegment()` have typed arguments
  and return types.
- The sources moved to `src/`, and `Resources/config/services.xml` is gone: the
  service is declared by the extension. The service id `james2001_odt.factory`
  doesn't change.

## Tests

```bash
composer install
vendor/bin/phpunit
```

## License

This bundle is released under the MIT license (see [LICENSE](LICENSE)). The odtphp
library it relies on is released under the GPL-3.0.
