<?php include_once 'header.php'; ?>



<div class="main-content flex-1 p-6">   
    <h1 class="text-2xl font-semibold mb-6">Product List</h1>
    <table class="min-w-full bg-slate-800 rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-slate-900">
                <th class="py-3 px-6 text-left">ID</th>
                <th class="py-3 px-6 text-left">Name</th>
                <th class="py-3 px-6 text-left">Category</th>
                <th class="py-3 px-6 text-left">Price</th>
                <th class="py-3 px-6 text-left">Stock</th>
                <th class="py-3 px-6 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Sample Product Row -->
            <tr class="border-b border-slate-700">
                <td class="py-4 px-6">1</td>
                <td class="py-4 px-6">Sample Product</td>
                <td class="py-4 px-6">Electronics</td>
                <td class="py-4 px-6">৳5000</td>
                <td class="py-4 px-6">20</td>
                <td class="py-4 px-6">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">Edit</button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">View</button>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                </td>
            </tr>
            <tr class="border-b border-slate-700">
                <td class="py-4 px-6">2</td>
                <td class="py-4 px-6">Sample Product</td>
                <td class="py-4 px-6">Electronics</td>
                <td class="py-4 px-6">৳5000</td>
                <td class="py-4 px-6">20</td>
                <td class="py-4 px-6">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">Edit</button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">View</button>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                </td>
            </tr>
            <tr class="border-b border-slate-700">
                <td class="py-4 px-6">3</td>
                <td class="py-4 px-6">Sample Product</td>
                <td class="py-4 px-6">Electronics</td>
                <td class="py-4 px-6">৳5000</td>
                <td class="py-4 px-6">20</td>
                <td class="py-4 px-6">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">Edit</button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">View</button>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                </td>
            </tr>
            <tr class="border-b border-slate-700">
                <td class="py-4 px-6">4</td>
                <td class="py-4 px-6">Sample Product</td>
                <td class="py-4 px-6">Electronics</td>
                <td class="py-4 px-6">৳5000</td>
                <td class="py-4 px-6">20</td>
                <td class="py-4 px-6">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">Edit</button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">View</button>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                </td>
            </tr>
            <tr class="border-b border-slate-700">
                <td class="py-4 px-6">5</td>
                <td class="py-4 px-6">Sample Product</td>
                <td class="py-4 px-6">Electronics</td>
                <td class="py-4 px-6">৳5000</td>
                <td class="py-4 px-6">20</td>
                <td class="py-4 px-6">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">Edit</button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded mr-2">View</button>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                </td>
            </tr>
            <!-- More product rows can be added here -->
        </tbody>
    </table>
</div>






<?php require_once 'footer.php'; ?>