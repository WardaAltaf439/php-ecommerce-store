<?php
// Admin: dashboard, orders aur categories
class ManageController extends Controller
{
    private Order $orders;

    public function __construct()
    {
        if (!isLoggedIn() || !isAdmin()) {
            setFlash('error', 'Access denied.');
            redirect('/auth/login');
        }

        $this->orders = new Order();
    }

    public function index(): void
    {
        redirect('/manage/dashboard');
    }

    public function dashboard(): void
    {
        $this->view('manage/dashboard', [
            'title'    => 'Dashboard',
            'stats'    => Stats::summary(),
            'recent'   => $this->orders->recent(5),
            'lowStock' => (new Product())->lowStock(5, 8),
            'chart'    => Stats::salesByDay(14),
            'top'      => Stats::topProducts(5),
        ]);
    }

    // ---------- Orders ----------

    public function orders(): void
    {
        [$q, $status] = $this->orderFilters();

        $this->view('manage/orders', [
            'title'    => 'Manage Orders',
            'orders'   => $this->orders->search($q, $status),
            'q'        => $q,
            'status'   => $status,
            'statuses' => Order::STATUSES,
        ]);
    }

    // Filter wale orders CSV file mein download
    public function exportOrders(): void
    {
        [$q, $status] = $this->orderFilters();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="orders-' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // Excel ke liye UTF-8 marker

        fputcsv($out, [
            'Order', 'Date', 'Customer', 'Email', 'Phone', 'City', 'Address',
            'Subtotal', 'Discount', 'Coupon', 'Total', 'Status', 'Payment method', 'Payment status',
        ], ',', '"', '\\');

        foreach ($this->orders->search($q, $status) as $o) {
            $row = [
                $o['id'],
                $o['created_at'],
                $o['shipping_name'],
                $o['customer_email'],
                $o['phone'],
                $o['city'],
                $o['address'],
                number_format((float) $o['total'] + (float) $o['discount'], 2, '.', ''),
                number_format((float) $o['discount'], 2, '.', ''),
                $o['coupon_code'] ?? '',
                number_format((float) $o['total'], 2, '.', ''),
                $o['status'],
                $o['payment_method'],
                $o['payment_status'] ?? '',
            ];

            fputcsv($out, array_map([$this, 'csvSafe'], $row), ',', '"', '\\');
        }

        fclose($out);
        exit;
    }

    private function orderFilters(): array
    {
        $q      = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        $status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';

        return [$q, $status];
    }

    // Excel formula injection se bachao (=, +, -, @ se shuru hone wali values)
    private function csvSafe($value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    public function order($id = 0): void
    {
        $order = $this->orders->find((int) $id);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/manage/orders');
        }

        $this->view('manage/order', [
            'title'        => 'Order #' . $order['id'],
            'order'        => $order,
            'items'        => $this->orders->items((int) $order['id']),
            'statuses'     => Order::STATUSES,
            'showCustomer' => true,
        ]);
    }

    public function status(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/manage/orders');
        }

        $id     = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if (!$this->orders->find($id) || !in_array($status, Order::STATUSES, true)) {
            redirect('/manage/orders');
        }

        if ($this->orders->updateStatus($id, $status)) {
            OrderMail::statusUpdate($id);
            setFlash('success', 'Order status updated.');
        } else {
            setFlash('error', 'Status was not changed (cancelled orders cannot be changed).');
        }

        redirect('/manage/order/' . $id);
    }

    // ---------- Categories ----------

    public function categories(): void
    {
        $this->view('manage/categories', [
            'title'      => 'Manage Categories',
            'categories' => (new Category())->allWithCounts(),
        ]);
    }

    public function addCategory(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/manage/categories');
        }

        $name     = trim((string) ($_POST['name'] ?? ''));
        $category = new Category();

        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            setFlash('error', 'Category name must be 2 to 60 characters.');
        } elseif ($category->exists($name)) {
            setFlash('error', 'This category already exists.');
        } else {
            $category->create($name);
            setFlash('success', 'Category added.');
        }

        redirect('/manage/categories');
    }

    public function deleteCategory(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/manage/categories');
        }

        $category = new Category();
        $row      = $category->find((int) ($_POST['id'] ?? 0));

        if (!$row) {
            setFlash('error', 'Category not found.');
        } elseif ((int) $row['product_count'] > 0) {
            setFlash('error', 'Move or delete its products first. This category is not empty.');
        } else {
            $category->delete((int) $row['id']);
            setFlash('success', 'Category deleted.');
        }

        redirect('/manage/categories');
    }

    // ---------- Invoice ----------

    public function invoice($id = 0): void
    {
        $order = $this->orders->find((int) $id);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/manage/orders');
        }

        $items        = $this->orders->items((int) $order['id']);
        $backUrl      = BASE_URL . '/manage/order/' . (int) $order['id'];
        $showCustomer = true;

        require APP_ROOT . '/views/orders/invoice.php';
    }

    // ---------- Coupons ----------

    public function coupons(): void
    {
        $this->view('manage/coupons', [
            'title'   => 'Manage Coupons',
            'coupons' => (new Coupon())->all(),
        ]);
    }

    public function addCoupon(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/manage/coupons');
        }

        $coupons = new Coupon();
        $code    = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $type    = $_POST['type'] ?? '';
        $value   = (float) ($_POST['value'] ?? 0);
        $min     = max(0.0, (float) ($_POST['min_total'] ?? 0));
        $maxRaw  = trim((string) ($_POST['max_uses'] ?? ''));
        $expires = trim((string) ($_POST['expires_at'] ?? ''));
        $error   = null;

        if (!preg_match('/^[A-Z0-9]{3,20}$/', $code)) {
            $error = 'Code must be 3 to 20 letters or numbers (no spaces).';
        } elseif ($coupons->findByCode($code)) {
            $error = 'This code already exists.';
        } elseif (!in_array($type, ['percent', 'fixed'], true)) {
            $error = 'Please choose a discount type.';
        } elseif ($value <= 0 || ($type === 'percent' && $value > 90)) {
            $error = $type === 'percent'
                ? 'Percent discount must be between 1 and 90.'
                : 'Discount amount must be more than 0.';
        } elseif ($maxRaw !== '' && (!ctype_digit($maxRaw) || (int) $maxRaw < 1)) {
            $error = 'Max uses must be a whole number of 1 or more.';
        }

        if (!$error && $expires !== '') {
            $date = DateTime::createFromFormat('Y-m-d', $expires);

            if (!$date || $date->format('Y-m-d') !== $expires) {
                $error = 'Please enter a valid expiry date.';
            }
        }

        if ($error) {
            setFlash('error', $error);
        } else {
            $coupons->create([
                'code'       => $code,
                'type'       => $type,
                'value'      => $value,
                'min_total'  => $min,
                'max_uses'   => $maxRaw !== '' ? (int) $maxRaw : null,
                'expires_at' => $expires !== '' ? $expires : null,
            ]);
            setFlash('success', 'Coupon created.');
        }

        redirect('/manage/coupons');
    }

    public function toggleCoupon(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
            (new Coupon())->toggle((int) ($_POST['id'] ?? 0));
            setFlash('success', 'Coupon updated.');
        }

        redirect('/manage/coupons');
    }

    public function deleteCoupon(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
            (new Coupon())->delete((int) ($_POST['id'] ?? 0));
            setFlash('success', 'Coupon deleted.');
        }

        redirect('/manage/coupons');
    }
}
