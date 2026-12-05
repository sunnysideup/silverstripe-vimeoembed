# Silverstripe vimeoembed module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-vimeoembed.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-vimeoembed)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-vimeoembed/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-vimeoembed/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-vimeoembed/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-vimeoembed?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/vimeoembed/version)](https://packagist.org/packages/sunnysideup/vimeoembed)
[![License](https://poser.pugx.org/sunnysideup/vimeoembed/license)](https://packagist.org/packages/sunnysideup/vimeoembed)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/vimeoembed/d/monthly)](https://packagist.org/packages/sunnysideup/vimeoembed)


## TL;DR

Add the following extension to any dataobject:

```yml
MyDataObject:
  extensions:
    - Sunnysideup\Vimeoembed\Model\VimeoDOD

```

Or, for more control you can add it like this 

```php

namespace myNameSpace;

use Sunnysideup\Vimeoembed\Model\VimeoDataObject;
use SilverStripe\ORM\DataObject;

class MyDataObject extends DataObject 
{

    private static $has_one = [ // OR has_many, OR many_many, etc...
        'VimeoDataObject' => VimeoDataObject::class,
    ];

}
```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/vimeoembed
```

### Configuration



In the `_config` folder you will find the `vimeoembed.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `vimeoembed.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
