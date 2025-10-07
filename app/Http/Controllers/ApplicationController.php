<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Mail\ApplicationSubmitted;
use Illuminate\Support\Facades\DB;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Mail;
use App\Services\PdfGeneratorService;
use App\Http\Requests\StoreApplicationRequest;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Repositories\Contracts\ApplicationRepositoryInterface;

class ApplicationController extends Controller
{
    public function __construct(
        private ApplicationRepositoryInterface $applicationRepository,
        private FileUploadService $fileUploadService,
        private PdfGeneratorService $pdfGeneratorService
    ) {
    }

    /**
     * Display application form
     */
    public function create()
    {
        return view('applications.create');
    }

    /**
     * Store a new application via AJAX
     */
    public function store(StoreApplicationRequest $request): JsonResponse|RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Upload files
            $uploadedFiles = [];
            if ($request->hasFile('files')) {
                $uploadedFiles = $this->fileUploadService->uploadFiles($request->file('files'));
            }

            // Create application
            $application = $this->applicationRepository->create([
                'user_id' => auth()->id(),
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'country' => $request->country,
                'comments' => $request->comments,
                'files' => $uploadedFiles,
            ]);

            // Load user relationship
            $application->load('user');

            // Generate PDF
            $pdfPath = $this->pdfGeneratorService->generateApplicationPdf($application);

            // Send email to admin
            $adminEmail = config('mail.admin_email', 'admin@example.com');
            Mail::to($adminEmail)->send(
                new ApplicationSubmitted($application, $pdfPath, $uploadedFiles)
            );

            // Clean up temp PDF
            $this->pdfGeneratorService->deleteTempPdf($pdfPath);

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Application submitted successfully!',
                    'data' => $application
                ], 201);
            }

            return redirect()->route('applications.index')->with('success', 'Application submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            // Clean up uploaded files if there was an error
            if (!empty($uploadedFiles)) {
                $this->fileUploadService->deleteFiles($uploadedFiles);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to submit application. Please try again.',
                    'error' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to submit application. Please try again.']);
        }
    }

    /**
     * Display user's applications
     */
    public function index()
    {
        $applications = $this->applicationRepository->getUserApplications(auth()->id());
        return view('applications.index', compact('applications'));
    }
}
