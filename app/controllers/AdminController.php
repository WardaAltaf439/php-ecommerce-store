<?php
class AdminController extends Controller
{
    private Product $products;

    public function __construct()
    {
        // Sirf admin andar aa sakta hai
        if (!isLoggedIn() || !isAdmin()) {
            setFlash('error', 'Access denied.');
            redirect('/auth/login');
        }

        $this->products = new Product();
    }

    public function index(): void
    {
        redirect('/admin/products');
    }

    public function products(): void
    {
        $this->view('admin/products/index', [
            'title'    => 'Manage Products',
            'products' => $this->products->all(),
        ]);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit($id = 0): void
    {
        $product = $this->products->find((int) $id);

        if (!$product) {
            setFlash('error', 'Product not found.');
            redirect('/admin/products');
        }

        $this->form($product);
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/admin/products');
        }

        $product = $this->products->find((int) ($_POST['id'] ?? 0));

        if ($product) {
            $this->products->delete((int) $product['id']);
            $this->deleteImage($product['image']);
            setFlash('success', 'Product deleted.');
        }

        redirect('/admin/products');
    }

    // Add aur Edit dono ka form yahan se chalta hai
    private function form(?array $product): void
    {
        $errors = [];
        $old = $product ?? [
            'name' => '', 'description' => '', 'price' => '',
            'stock' => '0', 'category_id' => '', 'image' => null,
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf()) {
                die('Invalid request.');
            }

            $old['name']        = trim($_POST['name'] ?? '');
            $old['description'] = trim($_POST['description'] ?? '');
            $old['price']       = trim($_POST['price'] ?? '');
            $old['stock']       = trim($_POST['stock'] ?? '');
            $old['category_id'] = $_POST['category_id'] ?? '';

            $categoryIds = array_map('intval', array_column($this->products->categories(), 'id'));

            if (strlen($old['name']) < 2) {
                $errors[] = 'Product name must be at least 2 characters.';
            }

            if (!in_array((int) $old['category_id'], $categoryIds, true)) {
                $errors[] = 'Please select a valid category.';
            }

            if (!is_numeric($old['price']) || $old['price'] < 0) {
                $errors[] = 'Price must be a valid number.';
            }

            if (!ctype_digit($old['stock'])) {
                $errors[] = 'Stock must be a whole number (0 or more).';
            }

            $image = $old['image'];

            // Image sirf tab upload hogi jab baaki sab theek ho
            if (!$errors && !empty($_FILES['image']['name'])) {
                [$newImage, $imageError] = $this->uploadImage($_FILES['image']);

                if ($imageError) {
                    $errors[] = $imageError;
                } else {
                    $image = $newImage;
                }
            }

            if (!$errors) {
                $data = [
                    'category_id' => (int) $old['category_id'],
                    'name'        => $old['name'],
                    'description' => $old['description'],
                    'price'       => $old['price'],
                    'stock'       => (int) $old['stock'],
                    'image'       => $image,
                ];

                if ($product) {
                    $this->products->update((int) $product['id'], $data);

                    if ($image !== $product['image']) {
                        $this->deleteImage($product['image']);
                    }

                    setFlash('success', 'Product updated.');
                } else {
                    $this->products->create($data);
                    setFlash('success', 'Product added.');
                }

                redirect('/admin/products');
            }
        }

        $this->view('admin/products/form', [
            'title'      => $product ? 'Edit Product' : 'Add Product',
            'errors'     => $errors,
            'old'        => $old,
            'categories' => $this->products->categories(),
            'isEdit'     => $product !== null,
        ]);
    }

    private function uploadImage(array $file): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Image upload failed. Please try again.'];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return [null, 'Image must be 2MB or smaller.'];
        }

        // Asli file type check (sirf naam se nahi)
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if (!isset($allowed[$mime])) {
            return [null, 'Only JPG, PNG or WEBP images are allowed.'];
        }

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0775, true);
        }

        $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
            return [null, 'Could not save the image.'];
        }

        return [$name, null];
    }

    private function deleteImage(?string $name): void
    {
        if (!$name) {
            return;
        }

        $path = UPLOAD_DIR . '/' . basename($name);

        if (is_file($path)) {
            unlink($path);
        }
    }
}