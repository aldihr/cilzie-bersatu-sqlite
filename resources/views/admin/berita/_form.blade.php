<div class="field">
    <label for="judul">Judul berita</label>
    <input id="judul" name="judul" type="text" value="{{ old('judul', $berita->judul) }}" maxlength="255" required>
</div>

<div class="field">
    <label for="slug">Slug</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $berita->slug) }}" maxlength="255" pattern="[A-Za-z0-9_-]+">
    <span class="hint">Boleh dikosongkan agar dibuat dari judul. Hanya huruf, angka, tanda hubung, dan garis bawah.</span>
</div>

<div class="form-grid">
    <div class="field">
        <label for="category_id">Kategori</label>
        @if ($categories->isEmpty())
            <select id="category_id" disabled>
                <option>Belum ada kategori</option>
            </select>
            <span class="hint">Kategori belum tersedia. <a href="{{ route('admin.categories.index') }}">Kelola kategori</a> terlebih dahulu.</span>
        @else
            <select id="category_id" name="category_id">
                <option value="">Tanpa kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $berita->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <span class="hint">Kategori disimpan sebagai relasi dan tetap dicatat pada kolom kompatibilitas berita lama.</span>
        @endif
        @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="draft" @selected(old('status', $berita->status ?: 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $berita->status ?: 'draft') === 'published')>Terbit</option>
        </select>
    </div>
</div>

<div class="field">
    <label for="tags">Tag</label>
    @php
        $selectedTagIds = old('tags', $berita->exists ? $berita->tags->modelKeys() : []);
        $selectedTagIds = is_array($selectedTagIds) ? array_map('strval', $selectedTagIds) : [];
    @endphp
    @if ($tags->isEmpty())
        <select id="tags" disabled>
            <option>Belum ada tag</option>
        </select>
        <span class="hint">Tag belum tersedia. <a href="{{ route('admin.tags.index') }}">Kelola tag</a> terlebih dahulu.</span>
    @else
        <select id="tags" name="tags[]" multiple size="5" aria-describedby="tags-hint">
            @foreach ($tags as $tag)
                <option value="{{ $tag->id }}" @selected(in_array((string) $tag->id, $selectedTagIds, true))>{{ $tag->name }}</option>
            @endforeach
        </select>
        <span class="hint" id="tags-hint">Pilih satu atau beberapa tag. Gunakan Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu.</span>
    @endif
    @error('tags')<p class="field-error">{{ $message }}</p>@enderror
</div>

<div class="field">
    <label for="ringkasan">Ringkasan</label>
    <textarea id="ringkasan" name="ringkasan" rows="3" maxlength="2000">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
</div>

<div class="field">
    <label for="isi">Isi berita</label>
    <textarea id="isi" name="isi" required>{{ old('isi', $berita->isi) }}</textarea>
</div>

<div class="form-grid">
    <div class="field">
        <label for="published_at">Waktu publikasi</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $berita->published_at?->format('Y-m-d\TH:i')) }}">
        <span class="hint">Jika status Terbit dan waktu dikosongkan, berita terbit sekarang. Waktu mendatang akan dijadwalkan.</span>
    </div>
    <div class="field">
        <label for="gambar">Foto berita</label>
        <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
        <span class="hint">Format JPG, PNG, atau WebP; maksimal 5 MB.</span>
        @if ($berita->gambar)
            <img class="current-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($berita->gambar) }}" alt="Foto berita saat ini">
            <span class="hint">Pilih file baru jika ingin mengganti foto.</span>
        @endif
    </div>
</div>
