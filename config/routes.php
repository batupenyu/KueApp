<?php
// routes.php - Central routing configuration

return [
    // Dashboard
    'dashboard' => ['controller' => 'Dashboard', 'action' => 'index', 'auth' => true],

    // Authentication
    'login' => ['controller' => 'Auth', 'action' => 'login', 'auth' => false],
    'logout' => ['controller' => 'Auth', 'action' => 'logout', 'auth' => true],
    'profile' => ['controller' => 'Auth', 'action' => 'profile', 'auth' => true],

    // Products
    'products' => ['controller' => 'Product', 'action' => 'index', 'auth' => true],
    'product/add' => ['controller' => 'Product', 'action' => 'add', 'auth' => true],
    'product/edit/(\d+)' => ['controller' => 'Product', 'action' => 'edit', 'auth' => true],
    'product/delete/(\d+)' => ['controller' => 'Product', 'action' => 'delete', 'auth' => true],
    'product/add-bom/(\d+)' => ['controller' => 'Product', 'action' => 'addBom', 'auth' => true],
    'product/delete-bom/(\d+)/(\d+)' => ['controller' => 'Product', 'action' => 'deleteBom', 'auth' => true],

    // Categories
    'categories' => ['controller' => 'Category', 'action' => 'index', 'auth' => true],
    'category/add' => ['controller' => 'Category', 'action' => 'add', 'auth' => true],
    'category/edit/(\d+)' => ['controller' => 'Category', 'action' => 'edit', 'auth' => true],
    'category/delete/(\d+)' => ['controller' => 'Category', 'action' => 'delete', 'auth' => true],

    // Ingredients
    'ingredients' => ['controller' => 'Ingredient', 'action' => 'index', 'auth' => true],
    'ingredient/add' => ['controller' => 'Ingredient', 'action' => 'add', 'auth' => true],
    'ingredient/edit/(\d+)' => ['controller' => 'Ingredient', 'action' => 'edit', 'auth' => true],
    'ingredient/delete/(\d+)' => ['controller' => 'Ingredient', 'action' => 'delete', 'auth' => true],
    'stock-adjustment' => ['controller' => 'Ingredient', 'action' => 'stockAdjustment', 'auth' => true],

    // Customers
    'customers' => ['controller' => 'Customer', 'action' => 'index', 'auth' => true],
    'customer/add' => ['controller' => 'Customer', 'action' => 'add', 'auth' => true],
    'customer/edit/(\d+)' => ['controller' => 'Customer', 'action' => 'edit', 'auth' => true],
    'customer/delete/(\d+)' => ['controller' => 'Customer', 'action' => 'delete', 'auth' => true],

    // Suppliers
    'suppliers' => ['controller' => 'Supplier', 'action' => 'index', 'auth' => true],
    'supplier/add' => ['controller' => 'Supplier', 'action' => 'add', 'auth' => true],
    'supplier/edit/(\d+)' => ['controller' => 'Supplier', 'action' => 'edit', 'auth' => true],
    'supplier/delete/(\d+)' => ['controller' => 'Supplier', 'action' => 'delete', 'auth' => true],

    // Purchase Orders
    'purchases' => ['controller' => 'Purchase', 'action' => 'index', 'auth' => true],
    'purchase/add' => ['controller' => 'Purchase', 'action' => 'add', 'auth' => true],
    'purchase/view/(\d+)' => ['controller' => 'Purchase', 'action' => 'view', 'auth' => true],
    'purchase/receive/(\d+)' => ['controller' => 'Purchase', 'action' => 'receive', 'auth' => true],

    // Sales Orders
    'sales' => ['controller' => 'Sale', 'action' => 'index', 'auth' => true],
    'sale/add' => ['controller' => 'Sale', 'action' => 'add', 'auth' => true],
    'sale/view/(\d+)' => ['controller' => 'Sale', 'action' => 'view', 'auth' => true],
    'sale/complete/(\d+)' => ['controller' => 'Sale', 'action' => 'complete', 'auth' => true],

    // Invoices
    'invoices' => ['controller' => 'Invoice', 'action' => 'index', 'auth' => true],
    'invoice/view/(\d+)' => ['controller' => 'Invoice', 'action' => 'view', 'auth' => true],
    'invoice/pay/(\d+)' => ['controller' => 'Invoice', 'action' => 'pay', 'auth' => true],

    // Production
    'productions' => ['controller' => 'Production', 'action' => 'index', 'auth' => true],
    'production/add' => ['controller' => 'Production', 'action' => 'add', 'auth' => true],

    // Reports
    'reports/sales' => ['controller' => 'Report', 'action' => 'sales', 'auth' => true],
    'reports/inventory' => ['controller' => 'Report', 'action' => 'inventory', 'auth' => true],
    'reports/financial' => ['controller' => 'Report', 'action' => 'financial', 'auth' => true],
    'reports/production' => ['controller' => 'Report', 'action' => 'production', 'auth' => true],

    // Users
    'users' => ['controller' => 'User', 'action' => 'index', 'auth' => true],
    'user/add' => ['controller' => 'User', 'action' => 'add', 'auth' => true],
    'user/edit/(\d+)' => ['controller' => 'User', 'action' => 'edit', 'auth' => true],

];
