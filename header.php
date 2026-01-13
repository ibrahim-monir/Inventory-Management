<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>SoftNitive</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 text-slate-200 min-h-screen">

    <div class="flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-950 min-h-screen p-4 space-y-6">
            <h2 class="text-xl font-bold text-blue-500"><a href="index.php">SoftNitive</a></h2>

            <nav class="space-y-3 text-sm">
                <a class="flex items-center gap-3 px-3 py-2 rounded bg-blue-600" href="index.php"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>Dashboard</a>
                <div>
                    <button class="menu-item w-full gap-3 px-3 py-2 rounded hover:bg-blue-600 flex justify-between items-center submenu-toggle">
                        <span class="flex items-center gap-2">
                            <i class="fa fa-list"></i> Product
                        </span>

                        <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="submenu hidden grid ml-2">
                        <a href="product-list.php" class="submenu-item px-3 py-2 rounded hover:bg-blue-600 "><i class="fa fa-list-alt" aria-hidden="true"></i> Product List</a>
                        <a href="add-product.php" class="submenu-item px-3 py-2 rounded hover:bg-blue-600 "><i class="fa fa-plus-circle" aria-hidden="true"></i> Add Product</a>
                        <a href="add-product.php" class="submenu-item px-3 py-2 rounded hover:bg-blue-600 "><i class="fa fa-plus-circle" aria-hidden="true"></i> Category</a>
                        <a href="add-product.php" class="submenu-item px-3 py-2 rounded hover:bg-blue-600 "><i class="fa fa-plus-circle" aria-hidden="true"></i> Attributes</a>
                    </div>
                </div>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="purchase.php"><i class="fa fa-cart-arrow-down" aria-hidden="true"></i> Purchase</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="sale.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Sale</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-stack-exchange" aria-hidden="true"></i> Expenses</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-retweet" aria-hidden="true"></i> Transfer</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-reply" aria-hidden="true"></i> Return</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-bank" aria-hidden="true"></i> Accounting</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-credit-card" aria-hidden="true"></i> HRM</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-users" aria-hidden="true"></i> Team</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-book" aria-hidden="true"></i> Reports</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Setting</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-address-book" aria-hidden="true"></i> Booking</a>
                <a class="block px-3 py-2 hover:bg-slate-800 rounded" href="#"><i class="fa fa-user" aria-hidden="true"></i> Profile</a>
            </nav>
        </aside>

        <!-- Main -->
        <main class="flex-1 space-y-6">
            <!-- Top Bar -->
            <div class="flex justify-between items-center bg-slate-950 py-4 px-6">
                <h2 class="text-2xl font-semibold">Dashboard</h2>

                <div class="flex items-center gap-4">
                    <span class="text-sm bg-slate-700 px-3 py-1 rounded">BDT ৳</span>
                    <span class="relative">
                        🔔
                        <span class="absolute -top-1 -right-1 bg-red-500 text-xs px-1 rounded-full">2</span>
                    </span>
                    <span class="text-sm">Monir</span>
                </div>
            </div>