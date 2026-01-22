<div
    x-data="{ open: false }"
    x-show="open"
    @open-edit.window="open = true"
    @close-edit.window="open = false"
    style="display: none"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    <div class="bg-white dark:bg-gray-800 rounded-lg w-96 p-6">
        <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">
            Edit Product
        </h2>

        <form method="POST" :action="`/products/${product.id}`">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="block text-sm">Name</label>
                <input type="text" name="name" x-model="product.name"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block text-sm">Description</label>
                <input type="text" name="description" x-model="product.description"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block text-sm">Price</label>
                <input type="number" name="price" x-model="product.price"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-3">
                <label class="block text-sm">Stock</label>
                <input type="number" name="stock" x-model="product.stock"
                    class="w-full border rounded p-2">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button"
                    @click="$dispatch('close-edit')"
                    class="px-3 py-1 border rounded">
                    Cancel
                </button>

                <button type="submit"
                    class="px-3 py-1 bg-blue-600 text-white rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
