# OdtBundle

[![CI](https://github.com/james2001/odtbundle/actions/workflows/ci.yml/badge.svg?branch=1.x)](https://github.com/james2001/odtbundle/actions/workflows/ci.yml)
[![Latest Stable Version](https://img.shields.io/packagist/v/james2001/odtbundle)](https://packagist.org/packages/james2001/odtbundle)
[![Total Downloads](https://img.shields.io/packagist/dt/james2001/odtbundle)](https://packagist.org/packages/james2001/odtbundle)
[![License](https://img.shields.io/packagist/l/james2001/odtbundle)](LICENSE)

Symfony bundle that fills ODT (OpenDocument Text) templates: variables, repeated
segments and images, thanks to the [cybermonde/odtphp](https://github.com/cybermonde/odtphp) library.

## Which version should I use?

| Bundle | Branch | PHP           | Symfony       | ODT library                         |
|--------|--------|---------------|---------------|-------------------------------------|
| 3.x    | `3.x`  | 8.1+          | 6.4, 7.x, 8.x | `james2001/odtphp` 2.x              |
| 2.x    | `2.x`  | 7.2.5 – 8.x   | 4.4, 5.4      | `james2001/odtphp` 1.x or 2.x       |
| **1.x**| `1.x`  | 5.3.3 – 7.4   | 2.3 – 3.4     | `cybermonde/odtphp` 1.x             |

You don't have to pick by hand: `composer require james2001/odtbundle` installs
the newest version compatible with your PHP and Symfony versions.

This branch (1.x) is the legacy line for Symfony 2 and 3 applications. It only
receives fixes.

## Installation

```bash
composer require james2001/odtbundle
```

Enable the bundle in `app/AppKernel.php`:

```php
$bundles = array(
    // ...
    new James2001\Bundle\OdtBundle\James2001OdtBundle(),
);
```

The PHP `zip` extension is used by default to read and write ODT files.

## Usage

Write a template in LibreOffice with `{tags}`, and `[!-- BEGIN name --]` /
`[!-- END name --]` around the part to repeat:

```php
$factory = $this->get('james2001_odt.factory');

$odf = $factory->createOdtObject('/path/to/template.odt');
$odf->setVars('title', 'My document');

$articles = $odf->setSegment('articles');
foreach ($items as $item) {
    $articles->setVars('articleTitle', $item->getTitle());
    $articles->merge();
}
$odf->mergeSegment($articles);

$odf->saveToDisk('/path/to/result.odt');
// or send it to the browser:
$odf->exportAsAttachedFile('result.odt');
```

odtphp converts the values from ISO-8859-1 by default: for UTF-8 strings, pass
`'UTF-8'` as the fourth argument, e.g. `$odf->setVars('title', $title, true, 'UTF-8')`.

The factory is also available for autowiring (Symfony 3.3+) as
`James2001\Bundle\OdtBundle\Factory`.

See the [odtphp documentation](https://github.com/cybermonde/odtphp) for every
available method.

## Tests

```bash
composer install
vendor/bin/phpunit
```

## License

This bundle is released under the MIT license (see [LICENSE](LICENSE)). The odtphp
library it relies on is released under the GPL-3.0.
