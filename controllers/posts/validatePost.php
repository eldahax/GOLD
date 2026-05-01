<?php include_once('productCrud.php');
$pp = new productCrud();
function validateImage($file)
{
    $errors = [];
    if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Image is required";
        return $errors;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload error occurred";
        return $errors;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = "Image must be less than 2MB";
    }
    $allowedExt = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
        $errors[] = "Invalid image format (jpg, jpeg, png only)";
    }
    return $errors;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $title = htmlspecialchars($_POST['title'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');
    $price = htmlspecialchars($_POST['price'] ?? '');
    $file = $_FILES['img'] ?? [];
    $errors = validateImage($file);
    $folder = 'im';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    if (empty($errors)) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newName = uniqid('img_', true) . '.' . $ext;
        $uploadPath = $folder . '/' . $newName;
        move_uploaded_file($file['tmp_name'], $uploadPath);
        $pp->createPost($title, $description, $price, $newName);
        header('Location: ../../pages/dashboard.php');
        exit();
    } else {
        echo 'BUUUM';
    }
}
