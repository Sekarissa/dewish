@csrf

<div class="ingredient-form-group">
    <label for="name">Ingredient Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $ingredient->name ?? '') }}"
        placeholder="Example: Niacinamide" required>
    @error('name')
        <small>{{ $message }}</small>
    @enderror
</div>

<div class="ingredient-form-group">
    <label for="image">Ingredient Photo</label>

    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
        {{ isset($ingredient) ? '' : 'required' }}>

    @error('image')
        <small>{{ $message }}</small>
    @enderror

    <div class="ingredient-image-preview">
        <img id="ingredientImagePreview"
            src="{{ isset($ingredient) && $ingredient->image ? asset('storage/' . $ingredient->image) : '' }}"
            alt="Ingredient preview" style="{{ isset($ingredient) && $ingredient->image ? '' : 'display:none;' }}">
        <span id="ingredientImagePlaceholder"
            style="{{ isset($ingredient) && $ingredient->image ? 'display:none;' : '' }}">
            Your ingredient photo preview will appear here
        </span>
    </div>
</div>

<div class="ingredient-form-group">
    <label for="benefits">Benefits & Description</label>
    <textarea id="benefits" name="benefits" rows="8"
        placeholder="Explain what this ingredient does, its skincare benefits, and how it supports the skin..." required>{{ old('benefits', $ingredient->benefits ?? '') }}</textarea>
    @error('benefits')
        <small>{{ $message }}</small>
    @enderror
</div>

<div class="ingredient-form-actions">
    <a href="{{ route('admin.ingredients.index') }}">Cancel</a>
    <button type="submit">{{ $submitLabel }}</button>
</div>
