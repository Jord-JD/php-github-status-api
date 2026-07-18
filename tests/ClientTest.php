<?php

namespace JordJD\GitHubStatusApi;

use Carbon\Carbon;
use JordJD\GitHubStatusApi\Enums\GitHubStatus;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{
    /**
     * @dataProvider statusIndicatorProvider
     */
    public function testStatusIndicatorsAreMapped($indicator, $expectedStatus)
    {
        $client = new Client(function () use ($indicator) {
            return json_encode(['status' => ['indicator' => $indicator]]);
        });

        $this->assertSame($expectedStatus, $client->status());
    }

    public function statusIndicatorProvider()
    {
        return [
            ['none', GitHubStatus::GOOD],
            ['minor', GitHubStatus::MINOR],
            ['major', GitHubStatus::MAJOR],
            ['critical', GitHubStatus::MAJOR],
            ['unrecognised', GitHubStatus::UNKNOWN],
        ];
    }

    public function testInvalidResponsesReturnUnknown()
    {
        $client = new Client(function () {
            return 'not-json';
        });

        $this->assertSame(GitHubStatus::UNKNOWN, $client->status());
    }

    public function testHistoricalDatesReturnUnknown()
    {
        $client = new Client(function () {
            return json_encode(['status' => ['indicator' => 'none']]);
        });

        $this->assertSame(GitHubStatus::UNKNOWN, $client->status(Carbon::parse('2018-12-06 17:00')));
    }
}
