
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('images');
    const imageCount = document.getElementById('sp-image-count');

    if (imageInput) {
        imageInput.addEventListener('change', function () {
            const files = Array.from(this.files);

            if (files.length > 5) {
                alert('Maksimal 5 foto produk.');
                this.value = '';
                imageCount.textContent = 'Maximum 5 photos.';
                return;
            }

            const oversized = files.some(file => file.size > 2 * 1024 * 1024);

            if (oversized) {
                alert('Ukuran setiap foto maksimal 2 MB.');
                this.value = '';
                imageCount.textContent = 'Maximum 5 photos.';
                return;
            }

            imageCount.textContent = files.length
                ? `${files.length} photo(s) selected.`
                : 'Maximum 5 photos.';
        });
    }

    const variantContainer = document.getElementById('sp-variants');
    const addVariantButton = document.getElementById('sp-add-variant');

    if (variantContainer && addVariantButton) {
        let nextIndex = variantContainer.querySelectorAll('.sp-variant-row').length;

        addVariantButton.addEventListener('click', function () {
            if (variantContainer.querySelectorAll('.sp-variant-row').length >= 20) {
                alert('Maksimal 20 varian untuk satu produk.');
                return;
            }

            const row = document.createElement('div');
            row.className = 'sp-variant-row';

            row.innerHTML = `
                <input type="hidden" name="variants[${nextIndex}][id]" value="">

                <div class="sp-field">
                    <label>Variant Name</label>
                    <input
                        type="text"
                        name="variants[${nextIndex}][name]"
                        placeholder="e.g. Shade 01"
                    >
                </div>

                <div class="sp-field">
                    <label>SKU</label>
                    <input
                        type="text"
                        name="variants[${nextIndex}][sku]"
                        placeholder="Optional SKU"
                    >
                </div>

                <div class="sp-field">
                    <label>Price (Rp)</label>
                    <input
                        type="number"
                        min="0"
                        name="variants[${nextIndex}][price]"
                        placeholder="Product price"
                    >
                </div>

                <div class="sp-field">
                    <label>Stock</label>
                    <input
                        type="number"
                        min="0"
                        name="variants[${nextIndex}][stock]"
                        placeholder="0"
                    >
                </div>

                <button type="button" class="sp-remove-variant">
                    Remove
                </button>
            `;

            variantContainer.appendChild(row);
            nextIndex++;
        });

        variantContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('sp-remove-variant')) {
                event.target.closest('.sp-variant-row').remove();
            }
        });
    }
});
