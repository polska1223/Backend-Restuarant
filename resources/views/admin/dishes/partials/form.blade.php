<form class="form-layout" action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name">Dish name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $dish->name ?? '') }}">
        @error('name')<small class="error-text">{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="category">Category</label>
        <input id="category" name="category" type="text" value="{{ old('category', $dish->category ?? '') }}">
        @error('category')<small class="error-text">{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="price">Price</label>
        <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $dish->price ?? '') }}">
        @error('price')<small class="error-text">{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="image">Image URL</label>
        <input id="image" name="image" type="url" value="{{ old('image', $dish->image ?? '') }}">
        @error('image')<small class="error-text">{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6">{{ old('description', $dish->description ?? '') }}</textarea>
        @error('description')<small class="error-text">{{ $message }}</small>@enderror
    </div>

    <label class="checkbox-row">
        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $dish->is_featured ?? false) ? 'checked' : '' }}>
        <span>Show as featured dish on the homepage</span>
    </label>

    <button type="submit" class="button-primary">Save Dish</button>
</form>
