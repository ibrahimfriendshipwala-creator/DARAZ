<?php
// index.php - Homepage
session_start();
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch featured products (assuming some are marked as featured, here random)
$featured_sql = "SELECT * FROM products ORDER BY RAND() LIMIT 6";
$featured_result = $conn->query($featured_sql);

// Fetch trending deals (assuming based on low price or something, here random)
$trending_sql = "SELECT * FROM products WHERE price < 50 ORDER BY RAND() LIMIT 6";
$trending_result = $conn->query($trending_sql);

// Categories
$categories = ['Electronics', 'Fashion', 'Home & Kitchen'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz Clone - Homepage</title>
    <style>
        /* Amazing CSS - Modern, clean, responsive, real e-commerce look */
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; }
        header { background: #f57224; color: white; padding: 20px; text-align: center; position: sticky; top: 0; z-index: 1000; }
        header h1 { margin: 0; font-size: 2em; }
        nav { display: flex; justify-content: center; gap: 20px; margin-top: 10px; }
        nav a { color: white; text-decoration: none; font-weight: bold; padding: 10px 20px; border-radius: 5px; transition: background 0.3s; }
        nav a:hover { background: #d65f1e; }
        .section { padding: 40px 20px; text-align: center; }
        .section h2 { font-size: 1.8em; margin-bottom: 20px; color: #f57224; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; max-width: 1200px; margin: 0 auto; }
        .product-card { background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s; }
        .product-card:hover { transform: scale(1.05); }
        .product-card img { width: 100%; height: 200px; object-fit: cover; }
        .product-info { padding: 15px; }
        .product-info h3 { font-size: 1.2em; margin: 10px 0; }
        .product-info p { color: #f57224; font-weight: bold; }
        .add-to-cart { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        .add-to-cart:hover { background: #d65f1e; }
        footer { background: #333; color: white; text-align: center; padding: 20px; margin-top: 40px; }
        @media (max-width: 768px) { .products-grid { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Daraz Clone</h1>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="#" onclick="redirectTo('profile.php')">Profile</a>
                <a href="#" onclick="redirectTo('logout.php')">Logout</a>
            <?php else: ?>
                <a href="#" onclick="redirectTo('login.php')">Login</a>
                <a href="#" onclick="redirectTo('signup.php')">Signup</a>
            <?php endif; ?>
            <a href="#" onclick="redirectTo('products.php')">Products</a>
            <a href="#" onclick="redirectTo('cart.php')">Cart</a>
            <a href="#" onclick="redirectTo('orders.php')">Orders</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'seller'): ?>
                <a href="#" onclick="redirectTo('add_product.php')">Add Product</a>
                <a href="#" onclick="redirectTo('seller_orders.php')">Manage Orders</a>
            <?php endif; ?>
        </nav>
    </header>

    <section class="section" id="featured">
        <h2>Featured Products</h2>
        <div class="products-grid">
            <?php while($row = $featured_result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <div class="product-info">
                        <h3><?php echo $row['name']; ?></h3>
                        <p>$<?php echo $row['price']; ?></p>
                        <button class="add-to-cart" onclick="addToCart(<?php echo $row['id']; ?>)">Add to Cart</button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="section" id="trending">
        <h2>Trending Deals</h2>
        <div class="products-grid">
            <?php while($row = $trending_result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <div class="product-info">
                        <h3><?php echo $row['name']; ?></h3>
                        <p>$<?php echo $row['price']; ?></p>
                        <button class="add-to-cart" onclick="addToCart(<?php echo $row['id']; ?>)">Add to Cart</button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Daraz Clone. All rights reserved.</p>
    </footer>

    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
        function addToCart(productId) {
            // Simulate add to cart, in real use AJAX or form
            alert('Added to cart: ' + productId);
            // Could use localStorage or redirect to cart with param
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// signup.php - User Signup
session_start();
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // buyer or seller

    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Signup successful!'); redirectTo('login.php');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
        a { color: #f57224; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Signup</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role">
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
            <button type="submit">Signup</button>
        </form>
        <p>Already have an account? <a href="#" onclick="redirectTo('login.php')">Login</a></p>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// login.php - User Login
session_start();
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            echo "<script>alert('Login successful!'); redirectTo('index.php');</script>";
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else {
        echo "<script>alert('No user found.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
        a { color: #f57224; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="#" onclick="redirectTo('signup.php')">Signup</a></p>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// profile.php - Profile Management
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$user = $conn->query($sql)->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $update_sql = "UPDATE users SET username = '$username', email = '$email' WHERE id = $user_id";
    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Profile updated!'); redirectTo('profile.php');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
        a { color: #f57224; text-decoration: none; display: block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Profile</h2>
        <form method="POST">
            <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            <button type="submit">Update Profile</button>
        </form>
        <a href="#" onclick="redirectTo('index.php')">Back to Home</a>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// logout.php - Logout
session_start();
session_destroy();
echo "<script>redirectTo('index.php');</script>";
?>
<script>
    function redirectTo(url) {
        window.location.href = url;
    }
</script>
php<?php
// add_product.php - Add Product (Seller only)
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $seller_id = $_SESSION['user_id'];

    // Image upload
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

    $sql = "INSERT INTO products (name, description, price, image, category, seller_id, stock) VALUES ('$name', '$description', $price, '$target_file', '$category', $seller_id, $stock)";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product added!'); redirectTo('products.php');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="number" name="price" placeholder="Price" required>
            <select name="category">
                <option value="Electronics">Electronics</option>
                <option value="Fashion">Fashion</option>
                <option value="Home & Kitchen">Home & Kitchen</option>
            </select>
            <input type="number" name="stock" placeholder="Stock" required>
            <input type="file" name="image" required>
            <button type="submit">Add Product</button>
        </form>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// edit_product.php - Edit Product (Seller only)
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_id = $_GET['id'] ?? 0;
$sql = "SELECT * FROM products WHERE id = $product_id AND seller_id = " . $_SESSION['user_id'];
$product = $conn->query($sql)->fetch_assoc();
if (!$product) {
    echo "<script>alert('Product not found or not yours.'); redirectTo('products.php');</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    // Image upload if new
    $image = $product['image'];
    if ($_FILES['image']['name']) {
        $target_dir = "uploads/";
        $image = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    $update_sql = "UPDATE products SET name='$name', description='$description', price=$price, image='$image', category='$category', stock=$stock WHERE id=$product_id";
    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Product updated!'); redirectTo('products.php');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
            <textarea name="description" required><?php echo $product['description']; ?></textarea>
            <input type="number" name="price" value="<?php echo $product['price']; ?>" required>
            <select name="category">
                <option value="Electronics" <?php if($product['category']=='Electronics') echo 'selected'; ?>>Electronics</option>
                <option value="Fashion" <?php if($product['category']=='Fashion') echo 'selected'; ?>>Fashion</option>
                <option value="Home & Kitchen" <?php if($product['category']=='Home & Kitchen') echo 'selected'; ?>>Home & Kitchen</option>
            </select>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
            <input type="file" name="image"> (Current: <?php echo $product['image']; ?>)
            <button type="submit">Update Product</button>
        </form>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// products.php - Product Listing and Search
session_start();
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search and filters
$where = "1=1";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $where .= " AND (name LIKE '%$search%' OR category LIKE '%$search%')";
}
if (isset($_GET['category'])) {
    $category = $_GET['category'];
    $where .= " AND category = '$category'";
}
if (isset($_GET['min_price'])) {
    $min_price = $_GET['min_price'];
    $where .= " AND price >= $min_price";
}
if (isset($_GET['max_price'])) {
    $max_price = $_GET['max_price'];
    $where .= " AND price <= $max_price";
}
// Brand and ratings not implemented, assume for now

$sql = "SELECT * FROM products WHERE $where";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; }
        header { background: #f57224; color: white; padding: 20px; text-align: center; }
        .search-form { max-width: 1200px; margin: 20px auto; display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; max-width: 1200px; margin: 0 auto; }
        .product-card { background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden; }
        .product-card img { width: 100%; height: 200px; object-fit: cover; }
        .product-info { padding: 15px; }
        .product-info h3 { font-size: 1.2em; margin: 10px 0; }
        .product-info p { color: #f57224; font-weight: bold; }
        .actions button { background: #f57224; color: white; border: none; padding: 5px 10px; margin: 5px; cursor: pointer; border-radius: 5px; }
        @media (max-width: 768px) { .search-form { flex-direction: column; } }
    </style>
</head>
<body>
    <header>
        <h1>Products</h1>
    </header>
    <form class="search-form" method="GET">
        <input type="text" name="search" placeholder="Search by name or category">
        <select name="category">
            <option value="">All Categories</option>
            <option value="Electronics">Electronics</option>
            <option value="Fashion">Fashion</option>
            <option value="Home & Kitchen">Home & Kitchen</option>
        </select>
        <input type="number" name="min_price" placeholder="Min Price">
        <input type="number" name="max_price" placeholder="Max Price">
        <button type="submit">Filter</button>
    </form>
    <div class="products-grid">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <div class="product-info">
                    <h3><?php echo $row['name']; ?></h3>
                    <p>$<?php echo $row['price']; ?></p>
                    <div class="actions">
                        <button onclick="addToCart(<?php echo $row['id']; ?>)">Add to Cart</button>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'seller' && $row['seller_id'] == $_SESSION['user_id']): ?>
                            <button onclick="redirectTo('edit_product.php?id=<?php echo $row['id']; ?>')">Edit</button>
                            <button onclick="deleteProduct(<?php echo $row['id']; ?>)">Delete</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
        function addToCart(id) {
            // In real, use AJAX to add to cart table
            alert('Added to cart: ' + id);
            redirectTo('cart.php');
        }
        function deleteProduct(id) {
            if (confirm('Delete product?')) {
                // Simulate delete, in real use form or AJAX
                alert('Deleted: ' + id);
                redirectTo('products.php');
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// cart.php - Cart System
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
// Assume cart items fetched from cart table
$sql = "SELECT c.id, p.name, p.price, c.quantity FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$result = $conn->query($sql);

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; }
        header { background: #f57224; color: white; padding: 20px; text-align: center; }
        .cart-table { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f57224; color: white; }
        .total { text-align: right; padding: 20px; font-weight: bold; }
        button { background: #f57224; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
    </style>
</head>
<body>
    <header>
        <h1>Your Cart</h1>
    </header>
    <div class="cart-table">
        <table>
            <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
            <?php while($row = $result->fetch_assoc()): 
                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal;
            ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td>$<?php echo $row['price']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>$<?php echo $subtotal; ?></td>
                    <td><button onclick="removeFromCart(<?php echo $row['id']; ?>)">Remove</button></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <div class="total">Total: $<?php echo $total; ?></div>
        <button onclick="redirectTo('checkout.php')">Proceed to Checkout</button>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
        function removeFromCart(id) {
            // In real, AJAX to delete from cart
            alert('Removed: ' + id);
            location.reload();
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// checkout.php - Checkout with Dummy Payment
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Dummy payment
    $user_id = $_SESSION['user_id'];
    // Calculate total from cart
    $total_sql = "SELECT SUM(p.price * c.quantity) as total FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
    $total = $conn->query($total_sql)->fetch_assoc()['total'];

    // Create order
    $order_sql = "INSERT INTO orders (user_id, total, status) VALUES ($user_id, $total, 'Pending')";
    $conn->query($order_sql);
    $order_id = $conn->insert_id;

    // Move cart to order_items
    $items_sql = "SELECT * FROM cart WHERE user_id = $user_id";
    $items = $conn->query($items_sql);
    while ($item = $items->fetch_assoc()) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];
        $price = $conn->query("SELECT price FROM products WHERE id = $product_id")->fetch_assoc()['price'];
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $product_id, $quantity, $price)");
    }

    // Clear cart
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");

    echo "<script>alert('Order placed! Dummy payment successful.'); redirectTo('orders.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #f57224; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; transition: background 0.3s; }
        button:hover { background: #d65f1e; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Checkout</h2>
        <form method="POST">
            <!-- Dummy payment fields -->
            <input type="text" placeholder="Card Number" required>
            <input type="text" placeholder="Expiry Date" required>
            <input type="text" placeholder="CVV" required>
            <button type="submit">Pay Now (Dummy)</button>
        </form>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// orders.php - Order History for Buyers
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM orders WHERE user_id = $user_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; }
        header { background: #f57224; color: white; padding: 20px; text-align: center; }
        .orders-table { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f57224; color: white; }
    </style>
</head>
<body>
    <header>
        <h1>Your Orders</h1>
    </header>
    <div class="orders-table">
        <table>
            <tr><th>Order ID</th><th>Total</th><th>Status</th><th>Date</th></tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>$<?php echo $row['total']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// seller_orders.php - Manage Orders for Sellers
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbhuh4ttrjigyr');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$seller_id = $_SESSION['user_id'];
// Fetch orders with items from seller's products
$sql = "SELECT o.id, o.total, o.status, o.date FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.seller_id = $seller_id GROUP BY o.id";
$result = $conn->query($sql);

if (isset($_GET['update_status'])) {
    $order_id = $_GET['order_id'];
    $status = $_GET['status'];
    $update_sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    $conn->query($update_sql);
    echo "<script>redirectTo('seller_orders.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f4f4f4; color: #333; }
        header { background: #f57224; color: white; padding: 20px; text-align: center; }
        .orders-table { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f57224; color: white; }
        select { padding: 5px; }
        button { background: #f57224; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>
    <header>
        <h1>Manage Orders</h1>
    </header>
    <div class="orders-table">
        <table>
            <tr><th>Order ID</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>$<?php echo $row['total']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td>
                        <form method="GET">
                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                            <select name="status">
                                <option value="Pending">Pending</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Delivered">Delivered</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
