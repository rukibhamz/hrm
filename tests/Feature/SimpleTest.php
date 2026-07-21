<?php

namespace Tests\Feature;

use Tests\TestCase;

class SimpleTest extends TestCase
{
    public function test_basic_request()
    {
        $response = $this->get('/up');
        dd($response->status(), $response->getContent());
    }
}
