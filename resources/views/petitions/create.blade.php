@extends('layouts.app')

@section('title', 'Add a petition · Granite')

@section('content')
    <main class="page-shell">
        <p class="eyebrow">Petition desk</p>
        <h1 class="page-title">A voice for change<br>starts here.</h1>
        <p class="page-intro">Share your petition details and include a supporting document if you have one. Your submission will be added to the petitions list.</p>

        <div class="entry-grid">
            <section class="panel form-panel" aria-labelledby="petition-form-heading">
                @if (session('status'))
                    <div class="success-message" role="status">{{ session('status') }}</div>
                @endif

                <h2 class="panel-heading" id="petition-form-heading">Petition details</h2>
                <p class="panel-subheading">Fields marked with * are required.</p>

                <form action="{{ route('petitions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-grid">
                        <div class="field field-wide">
                            <label class="field-label" for="name">Full name *</label>
                            <input class="field-control" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                            @error('name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field-label" for="pen">PEN *</label>
                            <input class="field-control" id="pen" name="pen" type="text" value="{{ old('pen') }}" maxlength="7" required>
                            @error('pen')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field-label" for="email">Email address *</label>
                            <input class="field-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-wide">
                            <label class="field-label" for="description">Description</label>
                            <textarea class="field-control field-textarea" id="description" name="description" rows="4" maxlength="10000">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-wide">
                            <label class="field-label" for="remarks">Remarks</label>
                            <textarea class="field-control field-textarea" id="remarks" name="remarks" rows="3" maxlength="10000">{{ old('remarks') }}</textarea>
                            @error('remarks')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-wide">
                            <label class="field-label" for="document">Supporting document</label>
                            <input class="field-control" id="document" name="document" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <p class="field-hint">Optional · PDF, DOC, DOCX, JPG or PNG · up to 10 MB</p>
                            @error('document')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-footer">
                        <p class="form-note">Your petition details are saved when you submit this form.</p>
                        <button class="button" type="submit">Add petition <span aria-hidden="true">→</span></button>
                    </div>
                </form>
            </section>

            <aside class="panel info-panel" aria-labelledby="submission-info-heading">
                <h2 id="submission-info-heading">Before you submit</h2>
                <p>Make sure your contact details are correct, then attach any document that supports your petition.</p>
                <ol class="info-list">
                    <li><span class="info-number">1</span><span>Enter your name, PEN and a valid email address.</span></li>
                    <li><span class="info-number">2</span><span>Add one supporting document if it is relevant.</span></li>
                    <li><span class="info-number">3</span><span>Use “View petitions” to see submissions in the table.</span></li>
                </ol>
            </aside>
        </div>
    </main>
@endsection
