@extends('layouts.app')

@section('title', 'Upgrade Official Store — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-official-upgrade.css') }}">
@endpush

@section('content')
    <div class="official-upgrade-page">

        <div class="official-upgrade-heading">
            <a href="{{ route('seller.dashboard') }}" class="official-upgrade-back">
                ← Kembali ke Seller Studio
            </a>

            <span class="official-upgrade-eyebrow">DEWISH SELLER PROGRAM</span>
            <h1>Become an Official Store</h1>
            <p>
                Tingkatkan status toko lo menjadi Official Store dengan melengkapi
                informasi brand dan dokumen verifikasi berikut.
            </p>
        </div>

        @if (session('success'))
            <div class="upgrade-alert upgrade-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="upgrade-alert upgrade-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="upgrade-alert upgrade-alert-info">
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="upgrade-alert upgrade-alert-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="upgrade-store-info">
            <div>
                <span>YOUR CURRENT STORE</span>
                <h2>{{ $store->name }}</h2>
                <p>{{ $store->description ?: 'Belum ada deskripsi toko.' }}</p>
            </div>
            <span class="upgrade-current-badge">Reseller</span>
        </section>

        @if ($application && $application->status === 'pending')
            <div class="upgrade-status upgrade-status-pending">
                <strong>Pengajuan sedang ditinjau</strong>
                <p>
                    Dokumen lo sudah dikirim dan sedang menunggu verifikasi Admin DEWISH.
                </p>
            </div>
        @elseif ($application && $application->status === 'rejected')
            <div class="upgrade-status upgrade-status-rejected">
                <strong>Pengajuan sebelumnya ditolak</strong>
                <p>
                    {{ $application->rejection_reason ?: 'Silakan periksa kembali dokumen dan data pengajuan.' }}
                </p>
                <p>Lo bisa memperbaiki data dan mengirim pengajuan kembali.</p>
            </div>
        @endif

        @if (!$application || $application->status === 'rejected')

            <form action="{{ route('seller.official-upgrade.store') }}" method="POST" enctype="multipart/form-data"
                class="official-upgrade-form">

                @csrf

                <section class="upgrade-form-section">
                    <div class="upgrade-section-heading">
                        <span>01</span>
                        <div>
                            <h2>Brand Information</h2>
                            <p>Informasi identitas brand yang akan diverifikasi.</p>
                        </div>
                    </div>

                    <div class="upgrade-field">
                        <label>Brand Name *</label>
                        <input type="text" name="brand_name" value="{{ old('brand_name', $application?->brand_name) }}"
                            required>
                    </div>

                    <div class="upgrade-field">
                        <label>Office Address *</label>
                        <textarea name="office_address" rows="3" required>{{ old('office_address', $application?->office_address) }}</textarea>
                    </div>

                    <div class="upgrade-field">
                        <label>Factory Address *</label>
                        <textarea name="factory_address" rows="3" required>{{ old('factory_address', $application?->factory_address) }}</textarea>
                    </div>
                </section>

                <section class="upgrade-form-section">
                    <div class="upgrade-section-heading">
                        <span>02</span>
                        <div>
                            <h2>Company Representative</h2>
                            <p>Informasi penanggung jawab perusahaan atau brand.</p>
                        </div>
                    </div>

                    <div class="upgrade-field">
                        <label>CEO / Director Name *</label>
                        <input type="text" name="ceo_name" value="{{ old('ceo_name', $application?->ceo_name) }}"
                            required>
                    </div>

                    <div class="upgrade-field-row">
                        <div class="upgrade-field">
                            <label>Office Phone *</label>
                            <input type="text" name="office_phone"
                                value="{{ old('office_phone', $application?->office_phone) }}" required>
                        </div>

                        <div class="upgrade-field">
                            <label>Office Email *</label>
                            <input type="email" name="office_email"
                                value="{{ old('office_email', $application?->office_email) }}" required>
                        </div>
                    </div>
                </section>

                <section class="upgrade-form-section">
                    <div class="upgrade-section-heading">
                        <span>03</span>
                        <div>
                            <h2>Verification Documents</h2>
                            <p>
                                Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB per dokumen.
                            </p>
                        </div>
                    </div>

                    @php
                        $documents = [
                            'bpom_document' => [
                                'label' => 'BPOM Document',
                                'description' => 'Dokumen legalitas atau izin BPOM.',
                            ],
                            'copyright_document' => [
                                'label' => 'Brand Copyright Document',
                                'description' => 'Dokumen kepemilikan atau hak atas brand.',
                            ],
                            'business_permit_document' => [
                                'label' => 'Business Permit',
                                'description' => 'Dokumen izin usaha perusahaan.',
                            ],
                        ];
                    @endphp

                    @foreach ($documents as $field => $document)
                        <div class="upgrade-document-field">
                            <div>
                                <label>{{ $document['label'] }} *</label>
                                <p>{{ $document['description'] }}</p>

                                @if ($application?->$field)
                                    <small>Dokumen sebelumnya sudah pernah diunggah. Unggah file baru untuk
                                        menggantinya.</small>
                                @endif
                            </div>

                            <input type="file" name="{{ $field }}" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                    @endforeach
                </section>

                <div class="upgrade-form-footer">
                    <p>
                        Dengan mengirim pengajuan, lo menyatakan bahwa informasi dan
                        dokumen yang diberikan benar serta dapat diverifikasi oleh DEWISH.
                    </p>

                    <button type="submit">Submit Official Store Application →</button>
                </div>

            </form>
        @endif

    </div>
@endsection
