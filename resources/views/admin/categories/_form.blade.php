<div class="field">
    <label for="name">Nama kategori</label>
    <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" maxlength="255" required>
    @error('name')<p class="field-error">{{ $message }}</p>@enderror
</div>

<div class="field">
    <label for="slug">Slug</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" maxlength="255" pattern="[A-Za-z0-9_-]+">
    <span class="hint">Boleh dikosongkan agar slug dibuat otomatis dari nama. Slug harus unik.</span>
    @error('slug')<p class="field-error">{{ $message }}</p>@enderror
</div>
