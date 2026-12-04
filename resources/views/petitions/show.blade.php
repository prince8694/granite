@extends('layouts.app')

@section('title', $petition->name.' · Petition')

@section('content')
    <main class="page-shell">
        <p class="eyebrow">Petition details</p>
        <div class="list-heading">
            <div>
                <h1 class="page-title">{{ $petition->name }}</h1>
                <p class="page-intro">Submitted {{ $petition->created_at->format('d M Y') }}</p>
            </div>
            <a class="button button-secondary" href="{{ route('petitions.index') }}">← All petitions</a>
        </div>

        <div class="detail-layout">
            <section class="panel detail-panel" aria-labelledby="documents-heading">
                <h2 class="panel-heading" id="documents-heading">Supporting documents</h2>

                @forelse ($petition->documents as $document)
                    <article class="document-viewer">
                        @if ($document->mime_type === 'application/pdf')
                            <div
                                class="pdf-document-viewer"
                                data-pdf-preview
                                data-pdf-url="{{ route('petitions.documents.preview', [$petition, $document]) }}"
                            >
                                <p class="pdf-preview-status" data-pdf-preview-status role="status">Loading PDF preview…</p>
                                <div class="pdf-preview-pages" data-pdf-preview-pages></div>
                            </div>
                        @elseif (in_array($document->mime_type, ['image/jpeg', 'image/png'], true))
                            <img
                                class="document-preview-image"
                                src="{{ route('petitions.documents.preview', [$petition, $document]) }}"
                                alt="Preview of {{ $document->original_name }}"
                            >
                        @else
                            <div class="document-placeholder">
                                <p>{{ $document->original_name }}<br>This file type cannot be previewed in the browser.</p>
                                <a class="button" href="{{ route('petitions.documents.download', [$petition, $document]) }}">Download document</a>
                            </div>
                        @endif
                    </article>
                    @if (in_array($document->mime_type, ['application/pdf', 'image/jpeg', 'image/png'], true))
                        <div class="detail-actions">
                            @if ($document->mime_type === 'application/pdf')
                                <a class="button button-secondary" href="{{ route('petitions.documents.preview', [$petition, $document]) }}" target="_blank" rel="noopener">Open PDF preview</a>
                            @endif
                            <a class="button button-secondary" href="{{ route('petitions.documents.download', [$petition, $document]) }}">Download {{ $document->original_name }}</a>
                        </div>
                    @endif
                @empty
                    <div class="document-viewer">
                        <div class="document-placeholder">
                            <p>No supporting document was attached to this petition.</p>
                        </div>
                    </div>
                @endforelse
            </section>

            <section class="panel detail-panel" aria-labelledby="petition-information-heading">
                <h2 class="panel-heading" id="petition-information-heading">Petition information</h2>

                <dl class="detail-list">
                    <div class="detail-item">
                        <dt>Full name</dt>
                        <dd>{{ $petition->name }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>PEN</dt>
                        <dd>{{ $petition->pen }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>Email address</dt>
                        <dd>{{ $petition->email }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>Description</dt>
                        <dd @class(['detail-empty' => blank($petition->description)])>{{ $petition->description ?: 'No description provided.' }}</dd>
                    </div>
                    <div class="detail-item">
                        <dt>Remarks</dt>
                        <dd @class(['detail-empty' => blank($petition->remarks)])>{{ $petition->remarks ?: 'No remarks provided.' }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </main>
@endsection
