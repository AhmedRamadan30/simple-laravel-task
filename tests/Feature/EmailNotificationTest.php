<?php

namespace Tests\Feature;

use App\Mail\ApplicationSubmitted;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmailNotificationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function email_is_sent_when_application_is_submitted()
    {
        Mail::fake();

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
            ],
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);

        // Assert that email was sent
        Mail::assertSent(ApplicationSubmitted::class, function ($mail) {
            $adminEmail = config('mail.admin_email', 'admin@example.com');
            return $mail->hasTo($adminEmail);
        });
    }

    /** @test */
    public function email_contains_application_data()
    {
        Mail::fake();

        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $data = [
            'contact_email' => 'contact@example.com',
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
            'comments' => 'Test comments',
            'files' => [
                UploadedFile::fake()->image('test1.jpg'),
            ],
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);

        // Assert email was sent with correct data
        Mail::assertSent(ApplicationSubmitted::class, function ($mail) use ($user) {
            return $mail->application->user->name === 'John Doe' &&
                   $mail->application->contact_email === 'contact@example.com' &&
                   $mail->application->contact_phone === '+1234567890';
        });
    }

    /** @test */
    public function email_has_pdf_attachment()
    {
        Mail::fake();

        $user = User::factory()->create();

        $data = [
            'contact_email' => 'test@example.com',
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
            'files' => [
                UploadedFile::fake()->image('test1.jpg'),
            ],
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);

        // Assert email has attachments
        Mail::assertSent(ApplicationSubmitted::class, function ($mail) {
            $attachments = $mail->attachments();
            return count($attachments) > 0;
        });
    }

    /** @test */
    public function email_has_uploaded_files_as_attachments()
    {
        Mail::fake();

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

        // Assert email has multiple attachments (PDF + uploaded files)
        Mail::assertSent(ApplicationSubmitted::class, function ($mail) {
            $attachments = $mail->attachments();
            // Should have at least 3 attachments: 1 PDF + 2 uploaded files
            return count($attachments) >= 3;
        });
    }

    /** @test */
    public function email_subject_contains_user_name()
    {
        Mail::fake();

        $user = User::factory()->create([
            'name' => 'Jane Smith',
        ]);

        $data = [
            'contact_email' => 'test@example.com',
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'female',
            'country' => 'USA',
            'files' => [
                UploadedFile::fake()->image('test1.jpg'),
            ],
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);

        // Assert email subject contains user name
        Mail::assertSent(ApplicationSubmitted::class, function ($mail) {
            $envelope = $mail->envelope();
            return str_contains($envelope->subject, 'Jane Smith');
        });
    }

    /** @test */
    public function no_email_sent_if_validation_fails()
    {
        Mail::fake();

        $user = User::factory()->create();

        $data = [
            'contact_email' => 'invalid-email', // Invalid
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(422);

        // Assert no email was sent
        Mail::assertNothingSent();
    }

    /** @test */
    public function email_is_sent_to_admin_email_from_config()
    {
        Mail::fake();

        config(['mail.admin_email' => 'custom-admin@example.com']);

        $user = User::factory()->create();

        $data = [
            'contact_email' => 'test@example.com',
            'contact_phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'country' => 'Egypt',
            'files' => [
                UploadedFile::fake()->image('test1.jpg'),
            ],
        ];

        $response = $this->actingAs($user)->postJson(route('applications.store'), $data);

        $response->assertStatus(201);

        // Assert email was sent to correct admin
        Mail::assertSent(ApplicationSubmitted::class, function ($mail) {
            return $mail->hasTo('custom-admin@example.com');
        });
    }
}
