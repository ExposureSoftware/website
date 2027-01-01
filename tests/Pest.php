<?php

use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| Feature tests run against a booted Laravel application, so `$this` is
| the app's TestCase and its HTTP, Livewire and other helpers are there.
| Unit tests stay on plain PHPUnit and don't boot the framework.
|
*/

pest()->extend(TestCase::class)->in('Feature');
