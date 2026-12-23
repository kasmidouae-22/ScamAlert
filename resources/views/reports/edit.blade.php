@extends('layouts.app')

@section('title', 'Edit Report - ScamAlert')

@section('content')

<div class="report-edit-page">

    {{-- En-tête --}}
    <div class="edit-header">
        <div>
            <span class="edit-badge">SCAMALERT / EDIT</span>
            <h1>Edit Report</h1>
            <p>Update your report information and evidence.</p>
        </div>

        <a href="{{ route('reports.show', $report) }}" class="edit-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Details
        </a>
    </div>

    {{-- Formulaire de modification --}}
    <div class="edit-card">

        <form action="{{ route('reports.update', $report) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Informations principales --}}
            <div class="edit-section">

                <div class="edit-section-heading">
                    <div class="edit-section-icon">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>

                    <div>
                        <h2>Report Information</h2>
                        <p>Update the basic information of your report.</p>
                    </div>
                </div>

                <div class="edit-group">
                    <label for="title">
                        Report Title <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        maxlength="255"
                        class="@error('title') input-error @enderror"
                        value="{{ old('title', $report->title) }}"
                        required
                    >

                    @error('title')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="edit-group">
                    <label for="category_id">
                        Category <span class="required">*</span>
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        class="@error('category_id') input-error @enderror"
                        required
                    >
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $report->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="edit-group">
                    <label for="description">
                        Description <span class="required">*</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="7"
                        required
                        class="@error('description') input-error @enderror"
                    >{{ old('description', $report->description) }}</textarea>

                    @error('description')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="edit-divider"></div>

            {{-- Informations suspectes --}}
            <div class="edit-section">

                <div class="edit-section-heading">
                    <div class="edit-section-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div>
                        <h2>Suspicious Information</h2>
                        <p>Update the suspicious contact details if necessary.</p>
                    </div>
                </div>

                <div class="edit-group">
                    <label for="suspicious_url">Suspicious URL</label>

                    <input
                        type="url"
                        id="suspicious_url"
                        name="suspicious_url"
                        maxlength="255"
                        placeholder="https://example.com"
                        class="@error('suspicious_url') input-error @enderror"
                        value="{{ old('suspicious_url', $report->suspicious_url) }}"
                    >

                    @error('suspicious_url')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="edit-group">
                    <label for="suspicious_phone">Suspicious Phone</label>

                    <input
                        type="text"
                        id="suspicious_phone"
                        name="suspicious_phone"
                        maxlength="30"
                        placeholder="Enter suspicious phone number"
                        class="@error('suspicious_phone') input-error @enderror"
                        value="{{ old('suspicious_phone', $report->suspicious_phone) }}"
                    >

                    @error('suspicious_phone')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="edit-group">
                    <label for="suspicious_email">Suspicious Email</label>

                    <input
                        type="email"
                        id="suspicious_email"
                        name="suspicious_email"
                        maxlength="255"
                        placeholder="example@email.com"
                        class="@error('suspicious_email') input-error @enderror"
                        value="{{ old('suspicious_email', $report->suspicious_email) }}"
                    >

                    @error('suspicious_email')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="edit-divider"></div>

            {{-- Ajouter des captures --}}
            <div class="edit-section">

                <div class="edit-section-heading">
                    <div class="edit-section-icon">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>

                    <div>
                        <h2>Add New Screenshots</h2>
                        <p>You can upload up to 5 new images, 5 MB each.</p>
                    </div>
                </div>

                <div class="edit-upload-area">
                    <i class="fa-solid fa-images"></i>

                    <label for="screenshots">Choose screenshots</label>

                    <p>JPG, JPEG, PNG or WEBP</p>

                    <input
                        type="file"
                        id="screenshots"
                        name="screenshots[]"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="@error('screenshots') input-error @enderror"
                    >

                    @error('screenshots')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror

                    @error('screenshots.*')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror

                    <div id="edit-preview"></div>
                </div>

            </div>

            {{-- Actions --}}
            <div class="edit-actions">

                <a href="{{ route('reports.show', $report) }}"
                   class="edit-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="edit-save-btn">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Changes
                </button>

            </div>

        </form>

    </div>

    {{-- Captures existantes --}}
    <div class="edit-card existing-card">

        <div class="edit-section-heading">
            <div class="edit-section-icon">
                <i class="fa-solid fa-images"></i>
            </div>

            <div>
                <h2>Existing Screenshots</h2>
                <p>Manage the evidence already attached to this report.</p>
            </div>
        </div>

        <div class="existing-grid">

            @forelse($report->screenshots as $screenshot)

                <div class="existing-image">

                    <a href="{{ asset('storage/' . $screenshot->image_path) }}"
                       target="_blank"
                       rel="noopener noreferrer">

                        <img
                            src="{{ asset('storage/' . $screenshot->image_path) }}"
                            alt="Report evidence"
                        >

                        <span class="image-view">
                            <i class="fa-solid fa-expand"></i>
                            View
                        </span>

                    </a>

                    <form
                        action="{{ route('reports.screenshots.destroy', [$report, $screenshot]) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this screenshot?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-image-btn">
                            <i class="fa-solid fa-trash"></i>
                            Delete Screenshot
                        </button>
                    </form>

                </div>

            @empty

                <div class="edit-empty">
                    <i class="fa-solid fa-image"></i>
                    <p>No screenshots available.</p>
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection


@push('styles')
<style>

/* ==========================================
   SCAMALERT - EDIT REPORT
   Modern Cybersecurity Dashboard Design
========================================== */

body:has(.report-edit-page) {
    background:
        radial-gradient(ellipse at 10% 5%, rgba(34, 211, 238, .09), transparent 32%),
        radial-gradient(ellipse at 95% 85%, rgba(139, 92, 246, .09), transparent 35%),
        #080D19 !important;
    color: #E5EDF8;
}

body:has(.report-edit-page) main.container {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 45px 25px 70px !important;
    background: transparent !important;
}

.report-edit-page {
    width: 100%;
    max-width: 1050px;
    margin: auto;
    padding-bottom: 30px;
    box-sizing: border-box;
}

/* Header */

.edit-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
}

.edit-badge {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    margin-bottom: 14px;
    color: #22D3EE;
    background: rgba(34, 211, 238, .09);
    border: 1px solid rgba(34, 211, 238, .22);
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.edit-header h1 {
    margin: 0 0 9px;
    color: #F8FAFC;
    font-size: 34px;
    font-weight: 800;
    letter-spacing: -.8px;
}

.edit-header p {
    margin: 0;
    color: #94A3B8;
    font-size: 14px;
}

.edit-back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 19px;
    color: #22D3EE;
    background: rgba(34, 211, 238, .07);
    border: 1px solid rgba(34, 211, 238, .25);
    border-radius: 11px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: all .25s ease;
}

.edit-back-btn:hover {
    color: #06111D;
    background: #22D3EE;
    border-color: #22D3EE;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(34, 211, 238, .2);
}

/* Main cards */

.edit-card {
    position: relative;
    padding: 35px;
    margin-bottom: 25px;
    background: linear-gradient(145deg, rgba(17, 28, 48, .96), rgba(12, 19, 34, .96));
    border: 1px solid rgba(148, 163, 184, .13);
    border-radius: 20px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
    overflow: hidden;
    box-sizing: border-box;
    transition: border-color .3s ease, transform .3s ease;
}

.edit-card:hover {
    border-color: rgba(34, 211, 238, .22);
}

.edit-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 35px;
    width: 90px;
    height: 2px;
    background: linear-gradient(90deg, #22D3EE, #8B5CF6, transparent);
}

/* Section headings */

.edit-section-heading {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 30px;
}

.edit-section-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    color: #22D3EE;
    background: linear-gradient(145deg, rgba(34, 211, 238, .15), rgba(139, 92, 246, .12));
    border: 1px solid rgba(34, 211, 238, .22);
    border-radius: 15px;
    font-size: 18px;
    box-shadow: 0 5px 20px rgba(34, 211, 238, .07);
}

.edit-section-heading h2 {
    margin: 0 0 6px;
    color: #F1F5F9;
    font-size: 19px;
    font-weight: 750;
}

.edit-section-heading p {
    margin: 0;
    color: #8493A8;
    font-size: 12px;
    line-height: 1.6;
}

/* Form fields */

.edit-group {
    margin-bottom: 25px;
}

.edit-group:last-child {
    margin-bottom: 5px;
}

.edit-group label {
    display: block;
    margin-bottom: 10px;
    color: #D5DFED;
    font-size: 13px;
    font-weight: 650;
}

.edit-group .required {
    color: #F87171;
}

.report-edit-page .edit-group input,
.report-edit-page .edit-group select,
.report-edit-page .edit-group textarea {
    display: block;
    width: 100%;
    min-height: 49px;
    padding: 13px 16px;
    color: #E5EDF8;
    background: rgba(6, 12, 24, .75);
    border: 1px solid #293950;
    border-radius: 11px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    box-sizing: border-box;
    transition: border-color .25s ease, box-shadow .25s ease, background .25s ease;
}

.report-edit-page .edit-group textarea {
    min-height: 175px;
    resize: vertical;
    line-height: 1.8;
}

.report-edit-page .edit-group select {
    cursor: pointer;
}

.report-edit-page .edit-group select option {
    color: #E5EDF8;
    background: #111C30;
}

.report-edit-page .edit-group input:focus,
.report-edit-page .edit-group select:focus,
.report-edit-page .edit-group textarea:focus {
    background: #0A1425;
    border-color: #22D3EE;
    box-shadow: 0 0 0 3px rgba(34, 211, 238, .10), 0 0 18px rgba(34, 211, 238, .05);
}

.report-edit-page .edit-group input::placeholder,
.report-edit-page .edit-group textarea::placeholder {
    color: #64748B;
}

.report-edit-page .edit-group .input-error {
    border-color: #F87171;
    box-shadow: 0 0 0 3px rgba(248, 113, 113, .08);
}

.edit-error {
    display: block;
    margin-top: 8px;
    color: #FCA5A5;
    font-size: 11px;
}

/* Divider */

.edit-divider {
    height: 1px;
    margin: 35px 0;
    background: linear-gradient(90deg, transparent, rgba(148, 163, 184, .2), transparent);
}

/* Upload area */

.edit-upload-area {
    padding: 32px;
    background:
        radial-gradient(circle at 50% 0%, rgba(34, 211, 238, .07), transparent 65%),
        rgba(6, 12, 24, .65);
    border: 1px dashed rgba(34, 211, 238, .35);
    border-radius: 15px;
    text-align: center;
    transition: background .25s ease, border-color .25s ease;
}

.edit-upload-area:hover {
    background-color: rgba(34, 211, 238, .04);
    border-color: #22D3EE;
}

.edit-upload-area > i {
    display: block;
    margin-bottom: 15px;
    color: #22D3EE;
    font-size: 34px;
    filter: drop-shadow(0 0 12px rgba(34, 211, 238, .3));
}

.edit-upload-area label {
    display: block;
    margin-bottom: 8px;
    color: #F1F5F9;
    font-size: 14px;
    font-weight: 750;
}

.edit-upload-area p {
    margin: 0 0 20px;
    color: #8493A8;
    font-size: 12px;
}

.edit-upload-area input[type="file"] {
    display: block;
    width: 100%;
    max-width: 100%;
    padding: 11px;
    color: #CBD5E1;
    background: #0B1425;
    border: 1px solid #293950;
    border-radius: 10px;
    font-size: 12px;
    box-sizing: border-box;
}

.edit-upload-area input[type="file"]::file-selector-button {
    padding: 8px 13px;
    margin-right: 12px;
    color: #06111D;
    background: #22D3EE;
    border: none;
    border-radius: 7px;
    font-weight: 700;
    cursor: pointer;
}

/* Preview */

#edit-preview {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px;
    margin-top: 20px;
}

#edit-preview img {
    width: 115px;
    height: 95px;
    object-fit: cover;
    border: 1px solid rgba(34, 211, 238, .25);
    border-radius: 11px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, .25);
}

/* Actions */

.edit-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 13px;
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid rgba(148, 163, 184, .12);
}

.edit-cancel-btn,
.edit-save-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    min-height: 47px;
    padding: 12px 23px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 750;
    text-decoration: none;
    cursor: pointer;
    transition: all .25s ease;
}

.edit-cancel-btn {
    color: #CBD5E1;
    background: rgba(148, 163, 184, .07);
    border-color: #334155;
}

.edit-cancel-btn:hover {
    color: #fff;
    background: #263449;
    transform: translateY(-2px);
}

.edit-save-btn {
    color: #06111D;
    background: linear-gradient(110deg, #22D3EE, #38BDF8);
    box-shadow: 0 7px 22px rgba(34, 211, 238, .16);
}

.edit-save-btn:hover {
    color: #06111D;
    background: linear-gradient(110deg, #67E8F9, #60A5FA);
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(34, 211, 238, .27);
}

/* Existing screenshots */

.existing-card {
    margin-top: 25px;
}

.existing-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.existing-image {
    min-width: 0;
    padding: 11px;
    background: rgba(6, 12, 24, .7);
    border: 1px solid rgba(148, 163, 184, .15);
    border-radius: 14px;
    transition: border-color .25s ease, transform .25s ease;
}

.existing-image:hover {
    border-color: rgba(34, 211, 238, .35);
    transform: translateY(-3px);
}

.existing-image > a {
    position: relative;
    display: block;
    height: 180px;
    overflow: hidden;
    border-radius: 10px;
    background: #080D19;
}

.existing-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.existing-image > a:hover img {
    transform: scale(1.07);
}

.image-view {
    position: absolute;
    inset: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    color: #fff;
    background: rgba(5, 12, 25, .72);
    font-size: 13px;
    font-weight: 700;
    opacity: 0;
    transition: opacity .25s ease;
}

.existing-image > a:hover .image-view {
    opacity: 1;
}

.existing-image form {
    margin-top: 12px;
}

.delete-image-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 10px;
    color: #FCA5A5;
    background: rgba(248, 113, 113, .08);
    border: 1px solid rgba(248, 113, 113, .2);
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all .25s ease;
}

.delete-image-btn:hover {
    color: #fff;
    background: #DC2626;
    border-color: #DC2626;
}

/* Empty state */

.edit-empty {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    grid-column: 1 / -1;
    min-height: 160px;
    padding: 25px;
    color: #8493A8;
    background: rgba(6, 12, 24, .6);
    border: 1px dashed #334155;
    border-radius: 13px;
}

.edit-empty i {
    margin-bottom: 13px;
    color: #22D3EE;
    font-size: 30px;
}

.edit-empty p {
    margin: 0;
    font-size: 13px;
}

/* Responsive */

@media (max-width: 850px) {
    body:has(.report-edit-page) main.container {
        padding: 35px 18px 50px !important;
    }

    .existing-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    body:has(.report-edit-page) main.container {
        padding: 25px 13px 40px !important;
    }

    .edit-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .edit-header h1 {
        font-size: 28px;
    }

    .edit-card {
        padding: 22px 18px;
        border-radius: 15px;
    }

    .edit-section-heading {
        gap: 12px;
    }

    .edit-section-icon {
        width: 43px;
        height: 43px;
    }

    .edit-section-heading h2 {
        font-size: 16px;
    }

    .existing-grid {
        grid-template-columns: 1fr;
    }

    .existing-image > a {
        height: 220px;
    }

    .edit-upload-area {
        padding: 22px 15px;
    }

    .edit-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .edit-cancel-btn,
    .edit-save-btn {
        width: 100%;
        box-sizing: border-box;
    }
}

@media (prefers-reduced-motion: reduce) {
    .report-edit-page *,
    .report-edit-page *::before,
    .report-edit-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>
@endpush
