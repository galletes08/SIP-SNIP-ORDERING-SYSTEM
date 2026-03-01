<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();
require_once 'partials-front/menu.php'; // assumes $conn and SITEURL are available

// ---- Get store status ----
$store_sql = "SELECT status FROM tbl_store_status WHERE id = 1 LIMIT 1";
$store_res = mysqli_query($conn, $store_sql);
$store_data = mysqli_fetch_assoc($store_res);
$store_status = $store_data ? $store_data['status'] : 'closed';

// ---- Session user check ----
if (!isset($_SESSION['user_id'])) {
    header("Location: " . SITEURL . "users/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM tbl_users WHERE id = '$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($user_query);

// ---- Cart check ----
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items) && !isset($_SESSION['order_success_cod'])) {
    header('Location: cart.php');
    exit;
}

$error_msg = '';

if (isset($_POST['place_order'])) {
    if ($store_status === 'closed') {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // sanitize inputs
    $customer_name = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes'] ?? ''));

    date_default_timezone_set('Asia/Manila');
    $order_date_db = date("Y-m-d H:i:s");
    $order_date = date("F j Y g:iA");

    $grand_total = 0.0;
    $items_list = [];

    // --- Compute totals and gather item descriptions ---
    foreach ($cart_items as $index => $cart_item) {
        if (!is_array($cart_item)) continue;
        $title = $cart_item['title'] ?? 'Unknown Item';
        $price = (float)($cart_item['price'] ?? 0);
        $qty = (int)($cart_item['qty'] ?? 1);

        $addons_post = $_POST["addons_{$index}"] ?? [];
        $addons_names = [];
        $addons_total = 0.0;

        if (!empty($addons_post) && is_array($addons_post)) {
            foreach ($addons_post as $addon_pair) {
                [$aid, $aqty] = array_pad(explode(':', $addon_pair), 2, 1);
                $aid = (int)$aid;
                $aqty = (int)$aqty;
                if ($aid <= 0 || $aqty <= 0) continue;

                $addon_res = mysqli_query($conn, "SELECT title, price FROM tbl_addons WHERE id = '$aid' LIMIT 1");
                if ($addon_res && mysqli_num_rows($addon_res) > 0) {
                    $addon_row = mysqli_fetch_assoc($addon_res);
                    $addons_names[] = $addon_row['title'] . " x{$aqty}";
                    $addons_total += ((float)$addon_row['price']) * $aqty;
                }
            }
        }

        $line = ($price * $qty) + $addons_total;
        $grand_total += $line;

        $item_desc = $title . " (x$qty)";
        if (!empty($addons_names)) $item_desc .= " + Add-ons: " . implode(", ", $addons_names);
        $items_list[] = $item_desc;
    }

    $drink_column_value = implode(", ", $items_list);
    $initial_status = "Ordered";

    // Use transaction to ensure atomicity
    mysqli_begin_transaction($conn);

    // --- Insert to tbl_order (prepared statement) ---
    $stmt = mysqli_prepare($conn, "INSERT INTO tbl_order 
        (drink, total, order_date, status, customer_name, customer_contact, customer_email, customer_address, payment_method, notes, is_notified) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    if (!$stmt) {
        $error_msg = "Prepare failed: " . mysqli_error($conn);
        mysqli_rollback($conn);
    } else {
        mysqli_stmt_bind_param($stmt, 'sdssssssss',
            $drink_column_value, $grand_total, $order_date_db, $initial_status,
            $customer_name, $contact, $email, $address, $payment_method, $notes);
        $exec = mysqli_stmt_execute($stmt);

        if ($exec) {
            $order_id = mysqli_insert_id($conn);

            // --- Insert addons using prepared statement ---
            $addon_insert_stmt = mysqli_prepare($conn, "INSERT INTO tbl_order_addons (order_id, addon_id, quantity, price) VALUES (?, ?, ?, ?)");
            if (!$addon_insert_stmt) {
                error_log("Prepare addon insert failed: " . mysqli_error($conn));
                $error_msg .= "Internal error (addon prepare). ";
            } else {
                foreach ($_POST as $key => $val) {
                    if (strpos($key, 'addons_') === 0 && is_array($val)) {
                        foreach ($val as $addon_pair) {
                            [$aid, $aqty] = array_pad(explode(':', $addon_pair), 2, 1);
                            $aid = (int)$aid;
                            $aqty = (int)$aqty;
                            if ($aid > 0 && $aqty > 0) {
                                $addon_q = mysqli_query($conn, "SELECT price FROM tbl_addons WHERE id = '$aid' LIMIT 1");
                                if ($addon_q && mysqli_num_rows($addon_q) > 0) {
                                    $addon_row = mysqli_fetch_assoc($addon_q);
                                    $addon_price = (float)$addon_row['price'];

                                    // bind & execute (note 'd' for double)
                                    mysqli_stmt_bind_param($addon_insert_stmt, 'iiid', $order_id, $aid, $aqty, $addon_price);
                                    if (!mysqli_stmt_execute($addon_insert_stmt)) {
                                        error_log("Addon insert failed: " . mysqli_stmt_error($addon_insert_stmt));
                                        $error_msg .= "Failed to insert addon ID $aid. ";
                                        // continue attempting other inserts but mark error
                                    }
                                }
                            }
                        }
                    }
                }
                mysqli_stmt_close($addon_insert_stmt);
            }

            // decide commit or rollback
            if (empty($error_msg)) {
                mysqli_commit($conn);

                if ($payment_method === 'GCash') {
                    $_SESSION['Ordered'] = [
                        'customer_name' => $customer_name,
                        'email' => $email,
                        'contact' => $contact,
                        'address' => $address,
                        'payment_method' => 'GCash',
                        'order_date' => $order_date,
                        'grand_total' => $grand_total,
                        'items' => $items_list,
                        'notes' => $notes
                    ];
                    unset($_SESSION['cart']);
                    mysqli_stmt_close($stmt);
                    header('Location: paymongo-payment/create_payment.php');
                    exit;
                } else {
                    unset($_SESSION['cart']);
                    $_SESSION['order_success_cod'] = true;
                    mysqli_stmt_close($stmt);
                    header('Location: ' . $_SERVER['PHP_SELF']);
                    exit;
                }
            } else {
                mysqli_rollback($conn);
                $error_msg = "Order failed while saving add-ons. " . $error_msg;
                mysqli_stmt_close($stmt);
            }
        } else {
            $error_msg = "Error inserting order: " . mysqli_stmt_error($stmt);
            mysqli_rollback($conn);
            mysqli_stmt_close($stmt);
        }
    }
}

// --- Fetch addons ---
$addons = [];
$q = mysqli_query($conn, "SELECT * FROM tbl_addons WHERE active='Yes'");
while ($r = mysqli_fetch_assoc($q)) $addons[] = $r;

// === HTML + CSS + JS (kept same as original) ===
?>
<!-- KEEP your full design and script below -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f7ede2, #e6ccb2);


}

/* ---------- Layout & Responsiveness (improved) ---------- */
.main-content {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 12px;
    box-sizing: border-box;
}

.container-checkout {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 28px;
    width: 100%;
    max-width: 1100px;
    background: #f7f3ef
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    padding: 36px;
    box-sizing: border-box;
}

/* Tablet breakpoint */
@media (max-width: 992px) {
    .container-checkout {
        grid-template-columns: 1fr;
        width: 95%;
        padding: 24px;
    }
}

/* Mobile tweaks */
@media (max-width: 600px) {
    .container-checkout {
        padding: 16px;
        border-radius: 12px;
    }
    .main-content {
        padding: 20px 8px;
    }
}

/* ---------- Typography & Sections (kept original style but responsive) ---------- */
h1 {
    color: #4a2c2a;
    font-weight: 600;
    border-left: 5px solid #c75c3c;
    padding-left: 10px;
    margin-bottom: 15px;
    font-size: 1.15rem;
}

.order-summary {
    background: #faf6f4;
    padding: 18px;
    border-radius: 15px;
    box-sizing: border-box;
}

.customer-form {
    background: #fdf9f6;
    padding: 18px;
    border-radius: 15px;
    box-sizing: border-box;
   
}

.customer-form label {
    display: block;
    margin-top: 10px;
    font-weight: 500;
    color: #4a2c2a;
    font-size: 0.95rem;
}

.customer-form input,
.customer-form textarea,
.customer-form select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
    font-size: 0.95rem;
}

.customer-form input[readonly] {
    background-color: #f3f3f3;
    color: #666;
}

.payment-method {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 8px;
}

.radio-option {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    font-size: 0.95rem;
}

.radio-option input[type="radio"] {
    accent-color: #c75c3c;
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.btn {
    background: #c75c3c;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease;
    margin-top: 15px;
    font-size: 1rem;
}

.btn:hover {
    background: #a94b2f;
}

/* Make buttons full width on mobile for better tap targets */
@media (max-width: 480px) {
    .btn {
        width: 100%;
        padding: 14px 18px;
    }
}

/* ---------- Table responsiveness ---------- */
/* Wrap table with .table-responsive on small screens (scroll) */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Basic table appearance (kept similar to your original) */
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px; /* allows horizontal scroll on small screens */
}
thead th {
    padding: 16px;
    background: transparent;
    text-align: left;
    color: #4a2c2a;
    font-weight: 600;
}
tbody td {
    padding: 14px;
    border-bottom: 1px solid #eee;
    vertical-align: top;
}

/* helper for addon controls */
.addon-controls {
    display: flex;
    gap: 6px;
    align-items: center;
    margin-top: 6px;
}
.addon-controls select {
    flex: 1 1 auto;
    padding: 8px;
}
.addon-controls button {
    padding: 8px 10px;
    background: #4fae50;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.addon-controls button:hover { background: #3c8b3f; }

.selected-addons {
    margin-top: 8px;
}
.selected-addons .addon-item {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-bottom: 6px;
    font-size: 0.92rem;
}
.selected-addons .addon-item .label {
    flex: 1 1 auto;
}
.selected-addons .addon-item input.qty {
    width: 56px;
    padding: 6px;
    border-radius: 6px;
    border: 1px solid #ddd;
}
.selected-addons .addon-item button.remove {
    background: transparent;
    border: none;
    color: #b33;
    cursor: pointer;
    font-weight: 700;
}

/* ---------- Mobile: stack table rows into card-like blocks ---------- */
@media (max-width: 700px) {
    table {
        min-width: 0; /* let it shrink so our stack styles take over */
    }

    thead {
        display: none;
    }

    tbody tr {
        display: block;
        margin-bottom: 12px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        padding: 12px;
    }

    tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 10px;
        border-bottom: none;
    }

    /* show label on left side of each cell */
    tbody td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #4a2c2a;
        margin-right: 10px;
        flex: 1 0 auto;
        font-size: 0.92rem;
    }

    tbody td span.value {
        flex: 1 0 auto;
        text-align: right;
        font-weight: 500;
    }

    /* adjust addons checkbox area to be full width */
    .addons-box {
        width: 100%;
        text-align: left;
    }
}

/* ---------- Modal styles (responsive) ---------- */
#storeClosedPopup {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.45);
    justify-content: center;
    align-items: center;
    z-index: 2000;
    padding: 16px;
    box-sizing: border-box;
}
#storeClosedPopup .popup-box {
    background: #fffaf3;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    width: 100%;
    max-width: 380px;
    box-shadow: 0 0 15px rgba(0,0,0,0.15);
}
#storeClosedPopup .popup-box h3 { color: #8b5e3c; margin-bottom: 8px; font-size: 1.15rem; }
#storeClosedPopup .popup-box p { color: #444; margin-bottom: 14px; font-size: 0.95rem; }
#storeClosedPopup .popup-box button { background: #8b5e3c; color: #fff; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; }
#storeClosedPopup .popup-box button:hover { background: #a97c50; }

/* small tweaks for totals */
.grand-total-wrap {
    margin-top: 14px;
    text-align: right;
    font-weight: 700;
    font-size: 1.05rem;
}
.error-msg { color: #b33; margin-bottom: 10px; font-weight: 600; }

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    padding: 20px 30px;
    border-radius: 12px;
    text-align: center;
    max-width: 420px;
    width: 90%;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.modal-actions {
    margin-top: 16px;
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-primary {
    background: #c75c3c;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}

.btn-ghost {
    background: white;
    border: 1px solid #ddd;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
}
</style>

<div class="main-content">
    <!-- IMPORTANT: form wraps the whole container so JS hidden inputs are submitted -->
    <form method="post" id="placeOrderForm" action="">
        <div class="container-checkout">
            <!-- LEFT: Order Summary -->
            <div class="order-summary">
                <h1>🛍️ Order Summary</h1>

                <?php if (!empty($error_msg)): ?>
                    <div class="error-msg"><?= htmlspecialchars($error_msg) ?></div>
                <?php endif; ?>

                <?php if (empty($cart_items)): ?>
                    <p style="text-align:center; padding:20px;">🛒 Your cart is empty.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table aria-label="Order summary">
                            <thead>
                                <tr>
                                    <th>Drink</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Add-ons</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grand_total = 0;
                                foreach ($cart_items as $index => $cart_item):
                                    $title = $cart_item['title'] ?? 'Unknown Item';
                                    $price = (float)($cart_item['price'] ?? 0);
                                    $qty = (int)($cart_item['qty'] ?? 1);
                                    // compute base line (price * qty)
                                    $line_base = $price * $qty;
                                    $grand_total += $line_base;
                                    // generate unique ids for DOM
                                    $select_id = "addonSelect_{$index}";
                                    $selected_container_id = "selectedAddons_{$index}";
                                    $drink_total_id = "drinkTotal_{$index}";
                                    ?>
                                <tr data-index="<?= $index ?>">
                                    <td data-label="Drink"><span class="value"><?= htmlspecialchars($title) ?></span></td>
                                    <td data-label="Price"><span class="value">₱<?= number_format($price, 2) ?></span></td>
                                    <td data-label="Qty"><span class="value"><?= $qty ?></span></td>
                                    <td data-label="Add-ons">
                                        <div class="addons-box">
                                            <div class="addon-controls">
                                                <select id="<?= $select_id ?>" data-index="<?= $index ?>">
                                                    <option value="">— Choose add-on —</option>
                                                    <?php foreach ($addons as $addon): ?>
                                                        <option value="<?= $addon['id'] ?>" data-price="<?= $addon['price'] ?>"><?= htmlspecialchars($addon['title']) ?> (+₱<?= number_format($addon['price'], 2) ?>)</option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="button" onclick="addAddon(<?= $index ?>)">Add</button>
                                            </div>

                                            <div class="selected-addons" id="<?= $selected_container_id ?>">
                                                <!-- JS will append selected addon items here (each contains a hidden input named addons_{index}[]) -->
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Total">
                                        <span class="value drink-total" id="<?= $drink_total_id ?>" data-base="<?= $line_base ?>">₱<?= number_format($line_base, 2) ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="grand-total-wrap">Grand Total: <span id="grand-total">₱<?= number_format($grand_total, 2) ?></span></div>
                <?php endif; ?>
            </div>

            <!-- RIGHT: Customer Form -->
            <?php
            // Fetch user info
            $sql_user = "SELECT full_name, email, mobile_number, location FROM tbl_users WHERE id = $user_id";
            $res_user = mysqli_query($conn, $sql_user);

            if ($res_user && mysqli_num_rows($res_user) > 0) {
                $user = mysqli_fetch_assoc($res_user);
            } else {
                $user = [
                    'full_name' => '',
                    'email' => '',
                    'mobile_number' => '',
                    'location' => ''
                ];
            }
            ?>
            <div class="customer-form">
                <h1>👤 Customer Details</h1>

                    <label>Full Name:</label>
                    <input type="text" name="customer_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>

                    <label>Email:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

                 <label>Contact Number:</label>
<input type="text" name="contact" value="<?= htmlspecialchars($user['mobile_number'] ?? '') ?>" required>

<label>Address:</label>
<textarea name="address" rows="3" required><?= htmlspecialchars($user['location'] ?? '') ?></textarea>


                    <!-- NEW: Notes textbox -->
                    <label>Notes (e.g. Less sugar, No ice, Extra hot):</label>
                    <textarea name="notes" rows="2" placeholder="Add special instructions (optional)"></textarea>

                    <label style="margin-top:12px;">Payment Method:</label>
                    <div class="payment-method">
                        <label class="radio-option">
                            <input type="radio" name="payment_method" value="Cash on Delivery" required>
                            <span>Cash on Delivery</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="payment_method" value="GCash" required>
                            <span>GCash</span>
                        </label>
                    </div>

                    <button type="submit" name="place_order" class="btn" id="placeOrderBtn">Place Order</button>
            </div>
        </div>
    </form>
</div>

<!-- Store Closed Modal (markup) -->
<div id="storeClosedPopup">
    <div class="popup-box">
        <h3>Sorry, we're closed!</h3>
        <p>Our store is currently unavailable for orders.</p>
        <button onclick="closeStorePopup()">OK</button>
    </div>
</div>

<?php if (!empty($_SESSION['order_success_cod'])): ?>
<div id="orderModal" class="modal" style="display:flex;">
    <div class="modal-content">
        <h2>✅ Order Placed!</h2>
        <p>Your Cash on Delivery order was placed successfully.</p>
        <div class="modal-actions">
            <button class="btn-primary" onclick="window.location.href='<?= SITEURL ?>users/index.php'">Back to Home</button>
            <button class="btn-ghost" onclick="document.getElementById('orderModal').style.display='none'">Stay Here</button>
        </div>
    </div>
</div>
<?php unset($_SESSION['order_success_cod']); endif; ?>

<script>
/* ====== Client-side JS for addons + totals ====== */
const addonsData = {};
<?php foreach ($addons as $a): ?>
addonsData[<?= $a['id'] ?>] = {
    id: <?= $a['id'] ?>,
    title: <?= json_encode($a['title']) ?>,
    price: <?= (float)$a['price'] ?>
};
<?php endforeach; ?>

// Add selected addon for a particular cart item index
function addAddon(index) {
    const select = document.getElementById('addonSelect_' + index);
    if (!select) return;
    const addonId = parseInt(select.value);
    if (!addonId || !addonsData[addonId]) return;

    const container = document.getElementById('selectedAddons_' + index);
    if (!container) return;

    // if already added, just increment qty
    const existing = container.querySelector('.addon-item[data-aid="' + addonId + '"]');
    if (existing) {
        const qtyInput = existing.querySelector('input.qty');
        qtyInput.value = parseInt(qtyInput.value) + 1;
        // update hidden input
        const hidden = existing.querySelector('input.hidden-pair');
        hidden.value = addonId + ':' + qtyInput.value;
        recalcTotals();
        return;
    }

    // create new addon element
    const el = document.createElement('div');
    el.className = 'addon-item';
    el.setAttribute('data-aid', addonId);

    const label = document.createElement('div');
    label.className = 'label';
    label.textContent = addonsData[addonId].title + ' (+₱' + addonsData[addonId].price.toFixed(2) + ')';

    const qty = document.createElement('input');
    qty.type = 'number';
    qty.min = '1';
    qty.value = '1';
    qty.className = 'qty';

    // hidden input to post addonId:qty (important: name matches server expectation)
    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'addons_' + index + '[]';
    hidden.className = 'hidden-pair';
    hidden.value = addonId + ':1';

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'remove';
    removeBtn.textContent = '×';
    removeBtn.title = 'Remove';

    removeBtn.addEventListener('click', function() {
        el.remove();
        recalcTotals();
    });

    qty.addEventListener('change', function() {
        let v = parseInt(this.value) || 1;
        if (v < 1) v = 1;
        this.value = v;
        hidden.value = addonId + ':' + v;
        recalcTotals();
    });

    el.appendChild(label);
    el.appendChild(qty);
    el.appendChild(removeBtn);
    el.appendChild(hidden);
    container.appendChild(el);

    recalcTotals();
}

// Recalculate per-drink totals and grand total
function recalcTotals() {
    let grand = 0;
    document.querySelectorAll('tr[data-index]').forEach(row => {
        const idx = row.getAttribute('data-index');
        const drinkTotalEl = document.getElementById('drinkTotal_' + idx);
        const base = parseFloat(drinkTotalEl.dataset.base) || 0;
        let addonsSum = 0;
        const container = document.getElementById('selectedAddons_' + idx);
        if (container) {
            container.querySelectorAll('.addon-item').forEach(ai => {
                const aid = parseInt(ai.getAttribute('data-aid'));
                const qty = parseInt(ai.querySelector('input.qty').value) || 1;
                const addon = addonsData[aid];
                if (addon) addonsSum += addon.price * qty;
            });
        }
        const total = base + addonsSum;
        drinkTotalEl.textContent = '₱' + total.toFixed(2);
        grand += total;
    });
    const grandEl = document.getElementById('grand-total');
    if (grandEl) grandEl.textContent = '₱' + grand.toFixed(2);
}

// Wire up any pre-existing controls (none by default)
document.addEventListener('DOMContentLoaded', function() {
    // ensure recalc on page load
    recalcTotals();

    // Client-side store-closed guard: prevents submit and shows modal
    const placeOrderForm = document.getElementById("placeOrderForm");
    if (placeOrderForm) {
        placeOrderForm.addEventListener("submit", function(e) {
            const storeStatus = "<?= $store_status ?>";
            if (storeStatus === "closed") {
                e.preventDefault();
                const popup = document.getElementById('storeClosedPopup');
                if (popup) popup.style.display = 'flex';
                setTimeout(() => {
                    const ok = popup.querySelector('button');
                    if (ok) ok.focus();
                }, 100);
            }
        });
    }
});

// Close function for the store popup
function closeStorePopup() {
    const popup = document.getElementById('storeClosedPopup');
    if (popup) popup.style.display = 'none';
}
</script>

<?php ob_end_flush(); ?>
