<div>
    <label for="category_id" class="fw-bold mb-2">Pilih Kategori</label>
    <select class="form-control" mb-2 name="category_id" wire:model.live="selectedCategory">
        <option value="">Pilih Kategori</option>
        @foreach ($categories as $category)
            <option value="{{$category->id}}">{{$category->category_name}}</option>
        @endforeach
    </select>
</div>
