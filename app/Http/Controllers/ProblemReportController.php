<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\ProblemReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class ProblemReportController extends Controller
{
    /**
     * Show the report an issue form.
     */
    public function index()
    {
        $languages = Language::where('active', true)->get();

        return Inertia::render('ReportProblem/Index', [
            'languages' => $languages,
        ]);
    }

    /**
     * Store a new problem report.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'problem_text' => 'required|string|min:10',
            'how_to_replicate' => 'nullable|string',
            'files' => 'nullable|array|max:5',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png,gif,doc,docx|max:10240', // 10MB max per file
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $filePaths = [];

            // Upload files to Hetzner S3
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('reports', 'hetzner');
                    $filePaths[] = [
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ];
                }
            }

            // Create the problem report
            ProblemReport::create([
                'name' => $request->name,
                'email' => $request->email,
                'problem_text' => $request->problem_text,
                'how_to_replicate' => $request->how_to_replicate,
                'files' => !empty($filePaths) ? $filePaths : null,
                'status' => ProblemReport::STATUS_PENDING,
            ]);

            Log::info('Problem report submitted', [
                'email' => $request->email,
                'files_count' => count($filePaths),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your problem report has been submitted successfully. We will review it and get back to you.'
                ]);
            }

            return back()->with('success', 'Your problem report has been submitted successfully. We will review it and get back to you.');

        } catch (\Exception $e) {
            Log::error('Error submitting problem report', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'errors' => ['error' => 'An error occurred while submitting your report. Please try again.']
                ], 500);
            }

            return back()->withErrors(['error' => 'An error occurred while submitting your report. Please try again.'])->withInput();
        }
    }
}
