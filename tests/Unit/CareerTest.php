<?php

namespace Tests\Unit;

use App\Models\Career;
use App\Models\Employer;
// use PHPUnit\Framework\TestCase;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CareerTest extends TestCase
{
     use RefreshDatabase; 
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        //$this->assertTrue(true);
        $employer = Employer::factory()->create();
        $career = Career::factory()->create([
            'employer_id' => $employer->id    
        ]);

        // Assert that the career's employer relationship points to the correct employer
        $this->assertEquals($employer->id, $career->employer->id, 'The career employer ID should match the created employer ID.');
    }
}
