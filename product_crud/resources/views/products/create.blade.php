<x-app-layout>
    <h2>Add Product</h2>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" placeholder="Product Name"><br>
        <textarea name="description" placeholder="Description"></textarea><br>
        <input type="number" name="price" placeholder="Price"><br>
        <input type="file" name="image"><br>
        <button type="submit">Save</button>
    </form>
</x-app-layout>
