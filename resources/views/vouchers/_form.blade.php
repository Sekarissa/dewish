@php
    $editing = isset($voucher);
    $selectedType = old('type', $voucher->type ?? 'product');
    $selectedDiscount = old('discount_type', $voucher->discount_type ?? 'percent');
@endphp

<div class="voucher-form-grid">
    <div class="voucher-field">
        <label>Voucher Name</label>
        <input type="text" name="name" value="{{ old('name', $voucher->name ?? '') }}"
            placeholder="Example: Beauty Treat" required>
        @error('name')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Voucher Code</label>
        <input type="text" name="code" value="{{ old('code', $voucher->code ?? '') }}" placeholder="BEAUTY10"
            maxlength="50" required>
        @error('code')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Voucher Type</label>
        <select name="type" id="voucherType" required>
            <option value="product" @selected($selectedType === 'product')>Product Voucher</option>
            <option value="shipping" @selected($selectedType === 'shipping')>Shipping Voucher</option>
        </select>
        @error('type')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Discount Type</label>
        <select name="discount_type" id="voucherDiscountType" required>
            <option value="percent" data-type="product" @selected($selectedDiscount === 'percent')>
                Percentage (%)
            </option>
            <option value="fixed" data-type="product" @selected($selectedDiscount === 'fixed')>
                Fixed Amount (Rp)
            </option>
            <option value="free_shipping" data-type="shipping" @selected($selectedDiscount === 'free_shipping')>
                Free Shipping
            </option>
            <option value="shipping_percent" data-type="shipping" @selected($selectedDiscount === 'shipping_percent')>
                Shipping Percentage (%)
            </option>
            <option value="shipping_fixed" data-type="shipping" @selected($selectedDiscount === 'shipping_fixed')>
                Shipping Fixed Amount (Rp)
            </option>
        </select>
        @error('discount_type')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Discount Value</label>
        <input type="number" name="discount_value" id="voucherDiscountValue"
            value="{{ old('discount_value', $voucher->discount_value ?? 0) }}" min="0" step="0.01" required>
        <small id="voucherDiscountHint">Masukkan persentase diskon.</small>
        @error('discount_value')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Minimum Purchase (Rp)</label>
        <input type="number" name="minimum_purchase"
            value="{{ old('minimum_purchase', $voucher->minimum_purchase ?? 0) }}" min="0" step="1">
        @error('minimum_purchase')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Maximum Discount (Rp)</label>
        <input type="number" name="maximum_discount"
            value="{{ old('maximum_discount', $voucher->maximum_discount ?? '') }}" min="0" step="1"
            placeholder="No limit">
        @error('maximum_discount')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Total Usage Quota</label>
        <input type="number" name="quota" value="{{ old('quota', $voucher->quota ?? '') }}" min="1"
            step="1" placeholder="Unlimited">
        @error('quota')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Usage Limit Per Customer</label>
        <input type="number" name="per_user_limit" value="{{ old('per_user_limit', $voucher->per_user_limit ?? '') }}"
            min="1" step="1" placeholder="Unlimited">
        @error('per_user_limit')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>Start Date</label>
        <input type="datetime-local" name="starts_at"
            value="{{ old('starts_at', isset($voucher->starts_at) ? $voucher->starts_at->format('Y-m-d\TH:i') : '') }}">
        @error('starts_at')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field">
        <label>End Date</label>
        <input type="datetime-local" name="ends_at"
            value="{{ old('ends_at', isset($voucher->ends_at) ? $voucher->ends_at->format('Y-m-d\TH:i') : '') }}">
        @error('ends_at')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field voucher-field-full">
        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Write voucher details...">{{ old('description', $voucher->description ?? '') }}</textarea>
        @error('description')
            <small class="voucher-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="voucher-field voucher-field-full">
        <label class="voucher-checkbox">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $voucher->is_active ?? true))>
            <span>Activate this voucher</span>
        </label>
    </div>
</div>

<div class="voucher-form-actions">
    <a href="{{ $backRoute }}">Cancel</a>
    <button type="submit">{{ $editing ? 'Save Changes' : 'Create Voucher' }}</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeInput = document.getElementById('voucherType');
        const discountInput = document.getElementById('voucherDiscountType');
        const valueInput = document.getElementById('voucherDiscountValue');
        const hint = document.getElementById('voucherDiscountHint');

        function updateDiscountOptions() {
            const type = typeInput.value;
            const options = Array.from(discountInput.options);

            options.forEach(option => {
                option.hidden = option.dataset.type !== type;
            });

            const selected = discountInput.selectedOptions[0];

            if (!selected || selected.dataset.type !== type) {
                discountInput.value = type === 'product' ? 'percent' : 'free_shipping';
            }

            updateHint();
        }

        function updateHint() {
            const discount = discountInput.value;

            if (discount === 'free_shipping') {
                valueInput.value = 0;
                valueInput.readOnly = true;
                hint.textContent = 'Ongkir akan ditanggung oleh voucher.';
            } else {
                valueInput.readOnly = false;
                hint.textContent = discount.includes('percent') ?
                    'Masukkan persentase diskon (maksimal 100).' :
                    'Masukkan nominal potongan dalam Rupiah.';
            }

            valueInput.max = discount.includes('percent') ? 100 : '';
        }

        typeInput.addEventListener('change', updateDiscountOptions);
        discountInput.addEventListener('change', updateHint);

        updateDiscountOptions();
    });
</script>
