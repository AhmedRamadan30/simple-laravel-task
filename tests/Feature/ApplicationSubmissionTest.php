<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationSubmissionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function guest_cannot_access_application_form()
    {
        $response = $this->get(route('applications.create'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function authenticated_user_can_access_application_form()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('applications.create'));

        $response->assertStatus(200);
        $response->assertViewIs('applications.create');
    }

    /** @test */
    public function user_can_view_their_applications()
    {
        $user = User::factory()->create();
        Application::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('applications.index'));

        $response->assertStatus(200);
        $response->assertViewIs('applications.index');
        $response->assertViewHas('applications');
    }

    /** @test */
    public function user_can_submit_valid_application()
    {
        $user = User::factory()->create();

        $data = [
            'contact_email' => 'test@example.com',
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
            'comments' => 'Test comments',
            'files' => [
                UploadedFile::fake()->image('test1.jpg'),
                UploadedFile::fake()->create('test.pdf', 100, 'application/pdf'),
            ],
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Application submitted successfully!',
        ]);

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'contact_email' => 'test@example.com',
            'contact_phone' => '+1234567890',
            'gender' => 'male',
            'country' => 'Egypt',
        ]);
    }

    /** @test */
    public function application_requires_contact_email()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['contact_email']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('contact_email');
    }

    /** @test */
    public function contact_email_must_be_valid()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        $data['contact_email'] = 'invalid-email';

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('contact_email');
    }

    /** @test */
    public function application_requires_contact_phone()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['contact_phone']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('contact_phone');
    }

    /** @test */
    public function contact_phone_must_be_international_format()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        $data['contact_phone'] = '12345'; // Invalid format

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('contact_phone');
    }

    /** @test */
    public function application_requires_date_of_birth()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['date_of_birth']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('date_of_birth');
    }

    /** @test */
    public function date_of_birth_must_be_in_past()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        $data['date_of_birth'] = now()->addDay()->format('Y-m-d');

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('date_of_birth');
    }

    /** @test */
    public function application_requires_gender()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['gender']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('gender');
    }

    /** @test */
    public function gender_must_be_valid_option()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        $data['gender'] = 'invalid';

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('gender');
    }

    /** @test */
    public function application_requires_country()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['country']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('country');
    }

    /** @test */
    public function application_requires_files()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['files']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('files');
    }

    /** @test */
    public function files_must_be_images_or_pdfs()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        $data['files'] = [
            UploadedFile::fake()->create('document.doc', 100), // Invalid type
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('files.0');
    }

    /** @test */
    public function comments_are_optional()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();
        unset($data['comments']);

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);
    }

    /** @test */
    public function application_stores_files_correctly()
    {
        $user = User::factory()->create();

        $data = $this->validApplicationData();

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);

        // Check files were stored
        $application = Application::latest()->first();
        $this->assertNotNull($application->files);
        $this->assertIsArray($application->files);
        $this->assertCount(2, $application->files);

        // Check files exist in storage
        foreach ($application->files as $file) {
            Storage::disk('public')->assertExists($file['path']);
        }
    }

    /**
     * Get valid application data
     */
    protected function validApplicationData(): array
    {
        return [
            'contact_email' => $this->faker->email,
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
            'comments' => 'Test comments',
            'files' => [
                UploadedFile::fake()->image('test1.jpg'),
                UploadedFile::fake()->create('test.pdf', 100, 'application/pdf'),
            ],
        ];
    }
}
