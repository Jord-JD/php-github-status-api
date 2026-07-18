<?php

namespace JordJD\GitHubStatusApi;

use Carbon\Carbon;
use JordJD\GitHubStatusApi\Enums\GitHubStatus;

class Client
{
    const GITHUB_STATUS_URL = 'https://www.githubstatus.com/api/v2/status.json';

    const INDICATOR_TO_STATUS_MAP = [
        'none' => GitHubStatus::GOOD,
        'minor' => GitHubStatus::MINOR,
        'major' => GitHubStatus::MAJOR,
        'critical' => GitHubStatus::MAJOR,
    ];

    private $statusFetcher;

    public function __construct(callable $statusFetcher = null)
    {
        $this->statusFetcher = $statusFetcher;
    }

    public function status(Carbon $datetime = null)
    {
        if ($datetime !== null && !$datetime->isToday()) {
            return GitHubStatus::UNKNOWN;
        }

        $response = $this->statusFetcher
            ? call_user_func($this->statusFetcher)
            : @file_get_contents(self::GITHUB_STATUS_URL);

        if (!is_string($response)) {
            return GitHubStatus::UNKNOWN;
        }

        $statusResponse = json_decode($response, true);

        if (!is_array($statusResponse) || empty($statusResponse['status']['indicator'])) {
            return GitHubStatus::UNKNOWN;
        }

        $indicator = $statusResponse['status']['indicator'];

        return array_key_exists($indicator, self::INDICATOR_TO_STATUS_MAP)
            ? self::INDICATOR_TO_STATUS_MAP[$indicator]
            : GitHubStatus::UNKNOWN;
    }
}
