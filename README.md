# PHP GitHub Status API

[![Tests](https://github.com/Jord-JD/php-github-status-api/actions/workflows/tests.yml/badge.svg)](https://github.com/Jord-JD/php-github-status-api/actions/workflows/tests.yml)

This package provides a way to programmatically determine if GitHub is working 
well, or experiencing issues. It uses GitHub's current Statuspage API.

The replacement API does not provide the historical feed used by older package
versions. Passing a past date therefore returns `GitHubStatus::UNKNOWN`.

<p align="center">
    <img height="500" src="https://user-images.githubusercontent.com/650645/49678157-77f06f00-fa7a-11e8-857c-0586751a3540.png" />
</p>

<p align="center">
    <a href="https://packagist.org/packages/jord-jd/github-status-api/stats">
        <img src="https://img.shields.io/packagist/dt/jord-jd/github-status-api.svg" />
    </a>
</p>

## Installation

To install PHP GitHub Status API, just run the following composer command.

```bash
composer require jord-jd/github-status-api
```

Remember to include the `vendor/autoload.php` file if your framework does not 
do this for you.

## Usage

To check the state of GitHub currently, simply create a new `Client` object,
and call its `status` method. You can optionally pass a `Carbon` date object
to the `status` method to retrieve a historical status.

```php
use Carbon\Carbon;
use JordJD\GitHubStatusApi\Client;
use JordJD\GitHubStatusApi\Enums\GitHubStatus;

require_once 'vendor/autoload.php';

$status    = (new Client())->status();
// $status = (new Client())->status(Carbon::parse('2018-12-06 17:00'));

switch ($status) {
    case GitHubStatus::GOOD:
        echo 'GitHub is up! No issues reported.';
        break;

    case GitHubStatus::MINOR:
        echo 'GitHub is experiencing minor issues.';
        break;

    case GitHubStatus::MAJOR:
        echo 'GitHub is experiencing major issues.';
        break;

    case GitHubStatus::UNKNOWN:
        echo 'Unable to determine GitHub\'s status.';
        break;
}

echo PHP_EOL;
``` 
