<?php
include_once 'header.php';
?>
<div class="main-content flex-1 p-6">
    <h1 class="text-2xl font-semibold mb-6">Add New Product</h1>
    <form action="process-add-product.php" method="POST" class="bg-slate-800 p-6 rounded-lg">
        <div class="mb-4">
            <label for="productName" class="block text-sm mb-2">Product Name:</label>
            <input type="text" id="productName" name="productName"
                class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" required>
        </div>
        <div class="flex gap-4">
            <div class="w-full flex gap-4">
                <div class="mb-4 w-full">
                    <label for="productPrice" class="block text-sm mb-2">Product Price:</label>
                    <input type="number" id="productPrice" name="productPrice"
                        class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" required>
                </div>
                <div class="mb-4 w-full">
                    <label for="productPrice" class="block text-sm mb-2">Product Price:</label>
                    <input type="number" id="productPrice" name="productPrice"
                        class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" required>
                </div>
            </div>
            <div class="mb-4 w-full">
                <label for="productCategory" class="block text-sm mb-2">Product Category:</label>
                <select name="productCategory" id="productCategory"
                    class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" required>
                    <option value="">Select Category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Home & Kitchen">Home & Kitchen</option>
                </select>
            </div>
        </div>
        <div class="flex gap-4">
            <div class="mb-4 w-full">
                <label for="productStock" class="block text-sm mb-2">Product Stock:</label>
                <input type="text" id="productStock" name="productStock"
                    class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" required>
            </div>
            <div class="mb-4 w-full">
                <label for="productImage" class="block text-sm mb-2">Product Image:</label>
                <input type="file" id="productImage" name="productImage"
                    class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="productDescription" class="block text-sm mb-2">Product Description:</label>
            <textarea id="productDescription" name="productDescription"
                class="w-full p-2 rounded bg-slate-700 border border-slate-600 text-white" rows="4" required></textarea>
        </div>


        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add Product</button>
    </form>
</div>



<?php include 'footer.php'; ?>