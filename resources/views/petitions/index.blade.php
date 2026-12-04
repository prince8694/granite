@extends('layouts.app')

@section('title', 'Petitions · Granite')

@section('content')
    <main class="page-shell">
        <div class="list-heading">
            <div>
                <p class="eyebrow">Petition desk</p>
                <h1 class="page-title">Petitions</h1>
                <p class="page-intro">Browse petitions that have been added, along with their supporting documents.</p>
            </div>
            <a class="button" href="{{ route('petitions.create') }}">＋ Add a petition</a>
        </div>

        <section class="panel table-panel" aria-label="Petitions table">
            @if ($petitions->isEmpty())
                <div class="empty-state">
                    <span class="empty-state-mark" aria-hidden="true">＋</span>
                    <h2>No petitions yet</h2>
                    <p>Add the first petition to see it listed here.</p>
                    <a class="button" href="{{ route('petitions.create') }}">Add a petition</a>
                </div>
            @else
                <div class="table-scroll">
                    <table class="petition-table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">PEN</th>
                                <th scope="col">Email</th>
                                <th scope="col">Description</th>
                                <th scope="col">Remarks</th>
                                <th scope="col">Documents</th>
                                <th scope="col">Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($petitions as $petition)
                                <tr>
                                    <td class="petition-name">
                                        <a class="petition-detail-link" href="{{ route('petitions.show', $petition) }}">{{ $petition->name }}</a>
                                    </td>
                                    <td>{{ $petition->pen }}</td>
                                    <td>{{ $petition->email }}</td>
                                    <td class="petition-detail">{{ $petition->description ?: '—' }}</td>
                                    <td class="petition-detail">{{ $petition->remarks ?: '—' }}</td>
                                    <td>
                                        @forelse ($petition->documents as $document)
                                            <div class="document-links">
                                                <a class="document-link" href="{{ route('petitions.documents.download', [$petition, $document]) }}" title="{{ $document->original_name }}">
                                                    {{ $document->original_name }}
                                                </a>
                                            </div>
                                        @empty
                                            <span class="muted">None</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $petition->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">{{ $petitions->links() }}</div>
            @endif
        </section>
    </main>
@endsection
