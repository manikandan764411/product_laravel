<x-app-layout>
    <h2>Edit Product</h2>

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div>
            <label>Product Name:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label>Price:</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required>
        </div>

        <div>
            <label>Current Image:</label><br>
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" width="100" style="margin: 10px 0;">
            @else
                <p>No image</p>
            @endif
        </div>

        <div>
            <label>Change Image (optional):</label>
            <input type="file" name="image">
        </div>

        <button type="submit">Update Product</button>
        <a href="{{ route('products.index') }}">Cancel</a>
    </form>
</x-app-layout>
