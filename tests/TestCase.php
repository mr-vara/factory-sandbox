<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        /*
         * CI provisions APP_KEY with "php artisan key:generate" before the
         * suite runs. Environments without one (a bare sandbox checkout has
         * no .env) cannot run feature tests that pass through the web
         * middleware group, whose cookie encryption needs a key. Fall back
         * to a throwaway key generated for this test run only: nothing is
         * persisted, no real secret is involved, and environments that do
         * provide a key are left untouched.
         */
        if (empty(config('app.key'))) {
            config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        }
    }
}
