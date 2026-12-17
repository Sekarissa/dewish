@extends('layouts.app')

@section('title', 'Payment Methods — DEWISH')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-payments.css') }}">
@endpush

@section('content')

    @php
        $paymentMethodsData = $paymentMethods
            ->keyBy(function ($method) {
                return $method->getKey();
            })
            ->toArray();
    @endphp

    <div class="seller-dashboard">
        @include('seller.partials.navbar')
        <div class="payment-page">


            <div class="payment-heading">
                <div>
                    <span class="payment-eyebrow">SELLER CENTER</span>
                    <h1>Payment Methods</h1>
                    <p>Manage how your customers pay for orders from your store.</p>
                </div>

                <button type="button" class="payment-add-btn" onclick="openPaymentModal()">
                    + Add Payment Method
                </button>
            </div>

            @if (session('success'))
                <div class="payment-alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="payment-alert error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="payment-alert error">
                    <strong>Please check your input:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="payment-info">
                <div class="payment-info-icon">♡</div>

                <div>
                    <h3>Payment made simple</h3>
                    <p>
                        Add your bank account or QRIS so customers can easily
                        complete their payments. Your payment information is
                        displayed when customers check out.
                    </p>
                </div>
            </div>

            <div class="payment-section-heading">
                <div>
                    <h2>Your payment methods</h2>
                    <p>{{ $paymentMethods->count() }} payment methods registered</p>
                </div>
            </div>

            @if ($paymentMethods->isEmpty())
                <div class="payment-empty">
                    <div class="payment-empty-icon">♡</div>

                    <h3>No payment method yet</h3>

                    <p>
                        Add your first bank account or QRIS to start receiving
                        customer payments.
                    </p>

                    <button type="button" onclick="openPaymentModal()">
                        Add your first method
                    </button>
                </div>
            @else
                <div class="payment-grid">

                    @foreach ($paymentMethods as $method)
                        <div class="payment-card">

                            <div class="payment-card-top">
                                <div class="payment-method-icon">
                                    @if ($method->method_type === 'qris')
                                        <span>▦</span>
                                    @else
                                        <span>₫</span>
                                    @endif
                                </div>

                                <span class="payment-status {{ $method->is_active ? 'active' : 'inactive' }}">
                                    {{ $method->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <div class="payment-card-content">

                                <span class="payment-type">
                                    {{ $method->method_type === 'qris' ? 'QRIS PAYMENT' : 'BANK TRANSFER' }}
                                </span>

                                <h3>
                                    {{ $method->label ?: ($method->provider ?: 'Payment Method') }}
                                </h3>

                                @if ($method->method_type === 'bank_transfer')
                                    <p class="payment-account-name">
                                        {{ $method->account_name }}
                                    </p>

                                    <div class="payment-account-number">
                                        {{ $method->account_number }}
                                    </div>

                                    <p class="payment-provider">
                                        {{ $method->provider }}
                                    </p>
                                @elseif ($method->qr_image)
                                    <div class="payment-qr-preview">
                                        <img src="{{ route('seller.payment-methods.qr-image', $method->getKey()) }}"
                                            alt="QRIS {{ $method->label }}">
                                    </div>

                                    <p class="payment-provider">
                                        QRIS merchant
                                    </p>
                                @endif

                            </div>

                            <div class="payment-card-actions">

                                <button type="button" class="payment-edit-btn"
                                    onclick="editPaymentMethod({{ $method->getKey() }})">
                                    Edit
                                </button>

                                <form action="{{ route('seller.payment-methods.toggle', $method->getKey()) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="payment-toggle-btn">
                                        {{ $method->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                <form action="{{ route('seller.payment-methods.destroy', $method->getKey()) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this payment method?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="payment-delete-btn">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>
                    @endforeach

                </div>
            @endif

        </div>


        {{-- PAYMENT MODAL --}}
        <div class="payment-modal" id="paymentModal">

            <div class="payment-modal-overlay" onclick="closePaymentModal()"></div>

            <div class="payment-modal-content">

                <div class="payment-modal-heading">
                    <div>
                        <span class="payment-eyebrow">SELLER SETTINGS</span>
                        <h2 id="paymentModalTitle">Add Payment Method</h2>
                        <p>Set up your store's payment information.</p>
                    </div>

                    <button type="button" onclick="closePaymentModal()">×</button>
                </div>

                <form id="paymentMethodForm" action="{{ route('seller.payment-methods.store') }}" method="POST"
                    enctype="multipart/form-data" data-editing="false" data-has-qr="false">

                    @csrf

                    <div id="paymentMethodMethod"></div>

                    <div class="payment-form-group">
                        <label>Payment type</label>

                        <select name="method_type" id="methodType" required onchange="changePaymentType()">
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <div class="payment-form-group">
                        <label>Display name <span>(Optional)</span></label>

                        <input type="text" name="label" id="paymentLabel" placeholder="Example: Main Bank Account">
                    </div>

                    <div id="bankFields">

                        <div class="payment-form-group">
                            <label>Bank name</label>

                            <input type="text" name="provider" id="paymentProvider"
                                placeholder="Example: BCA, BNI, Mandiri">
                        </div>

                        <div class="payment-form-group">
                            <label>Account holder name</label>

                            <input type="text" name="account_name" id="paymentAccountName"
                                placeholder="Name registered on bank account">
                        </div>

                        <div class="payment-form-group">
                            <label>Account number</label>

                            <input type="text" name="account_number" id="paymentAccountNumber"
                                placeholder="Enter your account number">
                        </div>

                    </div>

                    <div id="qrisFields" style="display: none;">

                        <div class="payment-form-group">
                            <label>QRIS image</label>

                            <input type="file" name="qr_image" id="paymentQrImage"
                                accept="image/png,image/jpeg,image/webp" onchange="previewPaymentQR(event)">

                            <small>JPG, PNG, or WEBP. Maximum 5 MB.</small>

                            <div class="payment-qr-upload-preview" id="qrPreviewContainer" style="display: none;">
                                <img id="qrPreviewImage" src="" alt="QRIS Preview">
                            </div>
                        </div>

                    </div>

                    <div class="payment-modal-actions">

                        <button type="button" class="payment-cancel-btn" onclick="closePaymentModal()">
                            Cancel
                        </button>

                        <button type="submit" class="payment-save-btn">
                            Save Payment Method
                        </button>

                    </div>

                </form>

            </div>

        </div>


        <script>
            const paymentMethods = @json($paymentMethodsData);

            const paymentStoreUrl = @json(route('seller.payment-methods.store'));

            const paymentUpdateUrl = @json(url('/seller-center/payment-methods'));


            function openPaymentModal() {
                const modal = document.getElementById('paymentModal');
                const form = document.getElementById('paymentMethodForm');

                form.reset();

                form.action = paymentStoreUrl;

                form.dataset.editing = 'false';
                form.dataset.hasQr = 'false';

                document.getElementById('paymentMethodMethod').innerHTML = '';

                document.getElementById('paymentModalTitle').textContent =
                    'Add Payment Method';

                document.getElementById('qrPreviewContainer').style.display = 'none';
                document.getElementById('qrPreviewImage').src = '';

                changePaymentType();

                modal.classList.add('show');
            }


            function closePaymentModal() {
                document.getElementById('paymentModal').classList.remove('show');
            }


            function changePaymentType() {
                const form = document.getElementById('paymentMethodForm');

                const type = document.getElementById('methodType').value;

                const bankFields = document.getElementById('bankFields');
                const qrisFields = document.getElementById('qrisFields');

                const provider = document.getElementById('paymentProvider');
                const accountName = document.getElementById('paymentAccountName');
                const accountNumber = document.getElementById('paymentAccountNumber');
                const qrImage = document.getElementById('paymentQrImage');

                if (type === 'bank_transfer') {
                    bankFields.style.display = 'block';
                    qrisFields.style.display = 'none';

                    provider.required = true;
                    accountName.required = true;
                    accountNumber.required = true;

                    qrImage.required = false;

                } else {
                    bankFields.style.display = 'none';
                    qrisFields.style.display = 'block';

                    provider.required = false;
                    accountName.required = false;
                    accountNumber.required = false;

                    const hasExistingQR =
                        form.dataset.editing === 'true' &&
                        form.dataset.hasQr === 'true';

                    qrImage.required = !hasExistingQR;
                }
            }


            function editPaymentMethod(id) {
                const method = paymentMethods[id];

                if (!method) {
                    return;
                }

                const form = document.getElementById('paymentMethodForm');

                form.reset();

                form.action = paymentUpdateUrl + '/' + id;

                form.dataset.editing = 'true';
                form.dataset.hasQr = method.qr_image ? 'true' : 'false';

                document.getElementById('paymentMethodMethod').innerHTML =
                    '<input type="hidden" name="_method" value="PUT">';

                document.getElementById('paymentModalTitle').textContent =
                    'Edit Payment Method';

                document.getElementById('methodType').value =
                    method.method_type;

                document.getElementById('paymentLabel').value =
                    method.label || '';

                document.getElementById('paymentProvider').value =
                    method.provider || '';

                document.getElementById('paymentAccountName').value =
                    method.account_name || '';

                document.getElementById('paymentAccountNumber').value =
                    method.account_number || '';

                document.getElementById('qrPreviewContainer').style.display = 'none';
                document.getElementById('qrPreviewImage').src = '';

                if (method.qr_image) {
                    document.getElementById('qrPreviewImage').src =
                        paymentUpdateUrl + '/' + id + '/qr-image';

                    document.getElementById('qrPreviewContainer').style.display =
                        'block';
                }

                changePaymentType();

                document.getElementById('paymentModal').classList.add('show');
            }


            function previewPaymentQR(event) {
                const file = event.target.files[0];

                if (!file) {
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a JPG, PNG, or WEBP image.');

                    event.target.value = '';

                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('QRIS image cannot be larger than 5 MB.');

                    event.target.value = '';

                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    document.getElementById('qrPreviewImage').src =
                        e.target.result;

                    document.getElementById('qrPreviewContainer').style.display =
                        'block';
                };

                reader.readAsDataURL(file);
            }
        </script>

    @endsection
