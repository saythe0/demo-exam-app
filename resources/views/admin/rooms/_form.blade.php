@csrf

<div class="form-grid">
    <div class="form-group">
        <label for="title">Название помещения</label>
        <input id="title" type="text" name="title" value="{{ old('title', $room->title ?? '') }}">
        @error('title') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price">Стоимость</label>
        <input
            id="price"
            type="number"
            name="price"
            value="{{ old('price', $room->price ?? '') }}"
            min="0"
            step="0.01"
        >
        @error('price') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-inline">{{ $submitText }}</button>
    <a class="btn btn-secondary" href="{{ route('admin.rooms.index') }}">Отмена</a>
</div>
