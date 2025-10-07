<?php

namespace Tests\Unit;

use App\Models\Application;
use App\Models\User;
use App\Repositories\ApplicationRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected ApplicationRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new ApplicationRepository();
    }

    /** @test */
    public function it_can_create_an_application()
    {
        $user = User::factory()->create();

        $data = [
            'user_id' => $user->id,
            'contact_email' => 'test@example.com',
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
            'comments' => 'Test comments',
            'files' => [],
        ];

        $application = $this->repository->create($data);

        $this->assertInstanceOf(Application::class, $application);
        $this->assertEquals('test@example.com', $application->contact_email);
        $this->assertEquals($user->id, $application->user_id);
    }

    /** @test */
    public function it_can_get_user_applications()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        // Create applications for specific user
        Application::factory()->count(3)->create(['user_id' => $user->id]);

        // Create applications for other user
        Application::factory()->count(2)->create(['user_id' => $otherUser->id]);

        $applications = $this->repository->getUserApplications($user->id);

        $this->assertCount(3, $applications);
        $this->assertTrue($applications->every(fn($app) => $app->user_id === $user->id));
    }

    /** @test */
    public function it_can_find_application_by_id()
    {
        $application = Application::factory()->create([
            'contact_email' => 'unique@example.com',
        ]);

        $found = $this->repository->find($application->id);

        $this->assertNotNull($found);
        $this->assertEquals('unique@example.com', $found->contact_email);
        $this->assertEquals($application->id, $found->id);
    }

    /** @test */
    public function it_returns_null_for_non_existent_application()
    {
        $found = $this->repository->find(99999);

        $this->assertNull($found);
    }

    /** @test */
    public function it_can_get_all_applications()
    {
        Application::factory()->count(5)->create();

        $applications = $this->repository->all();

        $this->assertCount(5, $applications);
    }

    /** @test */
    public function get_user_applications_returns_empty_collection_for_user_with_no_applications()
    {
        $user = User::factory()->create();

        $applications = $this->repository->getUserApplications($user->id);

        $this->assertCount(0, $applications);
        $this->assertTrue($applications->isEmpty());
    }

    /** @test */
    public function user_applications_are_ordered_by_latest_first()
    {
        $user = User::factory()->create();

        $app1 = Application::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDays(3),
        ]);

        $app2 = Application::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDay(),
        ]);

        $app3 = Application::factory()->create([
            'user_id' => $user->id,
            'created_at' => now(),
        ]);

        $applications = $this->repository->getUserApplications($user->id);

        $this->assertEquals($app3->id, $applications->first()->id);
        $this->assertEquals($app1->id, $applications->last()->id);
    }

    /** @test */
    public function find_loads_user_relationship()
    {
        $application = Application::factory()->create();

        $found = $this->repository->find($application->id);

        $this->assertTrue($found->relationLoaded('user'));
        $this->assertNotNull($found->user);
    }

    /** @test */
    public function get_user_applications_loads_user_relationship()
    {
        $user = User::factory()->create();
        Application::factory()->create(['user_id' => $user->id]);

        $applications = $this->repository->getUserApplications($user->id);

        $this->assertTrue($applications->first()->relationLoaded('user'));
    }
}
