<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Petition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PetitionController extends Controller
{
    public function create(): View
    {
        return view('petitions.create');
    }

    public function index(): View
    {
        return view('petitions.index', [
            'petitions' => Petition::query()
                ->with('documents')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Petition $petition): View
    {
        return view('petitions.show', [
            'petition' => $petition->load('documents'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pen' => ['required', 'string', 'max:7'],
            'email' => ['required', 'email', 'max:255', 'unique:petitions,email'],
            'description' => ['nullable', 'string', 'max:10000'],
            'remarks' => ['nullable', 'string', 'max:10000'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        /** @var UploadedFile|null $uploadedFile */
        $uploadedFile = $validated['document'] ?? null;
        $mimeType = $uploadedFile?->getMimeType();
        $fileSize = $uploadedFile?->getSize();

        if ($uploadedFile !== null && ($mimeType === false || $fileSize === false)) {
            throw new \RuntimeException('Unable to read the uploaded document.');
        }

        $storedPath = $uploadedFile?->store('petitions', 'local');

        if ($uploadedFile !== null && $storedPath === false) {
            throw new \RuntimeException('Unable to store the uploaded document.');
        }

        try {
            DB::transaction(function () use ($validated, $uploadedFile, $mimeType, $fileSize, $storedPath): void {
                $petition = Petition::create([
                    'name' => $validated['name'],
                    'pen' => $validated['pen'],
                    'email' => $validated['email'],
                    'description' => $validated['description'] ?? null,
                    'remarks' => $validated['remarks'] ?? null,
                ]);

                if ($uploadedFile !== null && is_string($storedPath)) {
                    $petition->documents()->create([
                        'title' => $uploadedFile->getClientOriginalName(),
                        'original_name' => $uploadedFile->getClientOriginalName(),
                        'file_path' => $storedPath,
                        'mime_type' => $mimeType,
                        'file_size' => $fileSize,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if (is_string($storedPath)) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('petitions.create')
            ->with('status', 'Your petition has been added successfully.');
    }

    public function download(Petition $petition, Document $document): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function preview(Petition $petition, Document $document): BinaryFileResponse
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);
        abort_unless(
            in_array($document->mime_type, ['application/pdf', 'image/jpeg', 'image/png'], true),
            415,
        );

        return response()
            ->file(Storage::disk('local')->path($document->file_path), [
                'Content-Type' => $document->mime_type,
                'X-Content-Type-Options' => 'nosniff',
            ])
            ->setContentDisposition('inline', $document->original_name);
    }
}
