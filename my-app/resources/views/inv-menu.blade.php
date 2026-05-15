<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="dropdown-menu show dropdown-menu-green" aria-labelledby="dropdownMenuButton">
        <h6 class="dropdown-header">Inventory Manager</h6>
        <a class="dropdown-item" href="{{ route('inv.view') }}">View Intentory</a>
        <a class="dropdown-item" href="{{ route('inv.add') }}">Add Item</a>
    </div>
    </div>
</body>
</html>