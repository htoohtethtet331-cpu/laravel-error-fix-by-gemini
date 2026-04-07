<div class="form-group">
    <label for="title">Title</label>
    <input id="title" name="title" type="text" value="{{ old('title', $post->title ?? '') }}" required maxlength="250">
    @error('title')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="6" required maxlength="1000">{{ old('description', $post->description ?? '') }}</textarea>
    @error('description')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>
