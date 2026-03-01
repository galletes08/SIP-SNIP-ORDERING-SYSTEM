<?php 
include('partials-front/menu.php'); 


if (!isset($_SESSION['cart'])) { 
    $_SESSION['cart'] = []; 
} 

// Update quantity
if (isset($_POST['update_qty'])) {
    $update_id = intval($_POST['id']);
    $new_qty = max(1, intval($_POST['qty']));
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $update_id) {
            $item['qty'] = $new_qty;
            break;
        } 
    }
    unset($item);

    // return success for AJAX
    echo json_encode(["status" => "ok"]);
    exit();
}

// Remove item
if (isset($_POST['remove'])) {
    $remove_id = intval($_POST['id']);
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($remove_id) {
        return $item['id'] != $remove_id;
    });

}
?>

<style>
.main-content {
    background-color: #ece0d2;
    padding: 20px;
    height: 100vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.wrapper {
    max-width: 900px;
    height: 90vh;
    margin: auto;
    background-color: #ffffffff;
    border-radius: 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.21);
    overflow-y: auto;

}

h1 {
    font-size: 1.8rem;
    font-weight: bold;
    margin-bottom: 20px;
    color: #4b2c20;

}

.cart-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    box-shadow: 0 1px 5px rgba(0, 0, 0, 0.27);
}

.cart-card img {
    width: 65px;
    height: 65px;
    border-radius: 8px;
    object-fit: cover;
}

.cart-info {
    flex: 1;
    margin-left: 15px;
}

.cart-info h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.cart-price {
    font-weight: bold;
    font-size: 15px;
    margin-top: 4px;
    color: #333;
}

.cart-controls {
    display: flex;
    align-items: center;
    gap: 6px;
}

.qty-btn {
    background: #eee;
    border: none;
    padding: 5px 10px;
    font-size: 14px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s;
}

.qty-btn:hover {
    background: #ddd;
}

.qty-value {
    min-width: 30px;
    text-align: center;
    font-weight: bold;
    font-size: 14px;
}

.btn-remove {
    background: #e74c3c;
    border: none;
    color: #fff;
    padding: 6px 10px;
    border-radius: 6px;
    cursor: pointer;
    margin-left: 8px;
}

.checkout {
    width: 49%;

    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 2px;
    padding: 15px;
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.21);
    

}

.checkout h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: bold;
    color: #333;
}

.btn-co {
    background: #4b2c20;
    color: #fff;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}

.btn-co:hover {
    background: #6a3f2e;
}

@media (max-width: 500px) {
    .cart-card {
        align-items: center;
        padding: 5px;
        
    }

    .cart-des {
        
        gap: 10px;
    }

    .cart-info {
        margin: 0px 0;
    }

    .cart-info h4 {
        font-size: 10px;
    }

    .cart-price {
        font-size: 10px;
    }

    .cart-controls {
        width: 50%;
        margin-right: 10px;

    }

    .qty-btn {
        padding: 3px 7px;
        font-size: 10px;
    }

    .qty-value {
        font-size: 10px;
    }

    .btn-remove {
        padding: 2px 6px;
        margin-left: 2px;
    }

    .checkout {
        gap: 10px;

    }
}
</style>

<div class="main-content">
    <div class="wrapper">
        <h1>🛒 Your Cart</h1>

        <?php 
        $all_total = 0; 
        if (!empty($_SESSION['cart'])): 
            foreach ($_SESSION['cart'] as $item): 
                $total = $item['price'] * $item['qty']; 
                $all_total += $total; 
        ?>

        <div class="cart-card" data-id="<?php echo $item['id']; ?>" data-price="<?php echo $item['price']; ?>">
            <?php 
                $image_drinks = "../images/drinks/" . $item['image_name'];
                $image_deals = "../images/deals/" . $item['image_name'];
                $img_src = "";
                if (file_exists($image_drinks)) $img_src = SITEURL . "images/drinks/" . $item['image_name'];
                elseif (file_exists($image_deals)) $img_src = SITEURL . "images/deals/" . $item['image_name'];
            ?>
            <?php if ($img_src): ?>
            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
            <?php else: ?>
            <div
                style="width:65px;height:65px;background:#ddd;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                No Img</div>
            <?php endif; ?>
            <div class="cart-des" style="display: flex; justify-content: space-between;  width: 100%;">

                <div class="cart-info">
                    <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                    <p class="cart-price">₱<?php echo number_format($item['price'], 2); ?></p>
                </div>

                <div class="cart-controls">
                    <button class="qty-btn minus">-</button>
                    <span class="qty-value"><?php echo $item['qty']; ?></span>
                    <button class="qty-btn plus">+</button>

                    <!-- Hidden update form -->
                    <form class="update-form" action="cart.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                        <input type="hidden" name="qty" value="<?php echo $item['qty']; ?>">
                        <input type="hidden" name="update_qty" value="1">
                    </form>

                    <!-- Remove form -->
                    <form class="remove-form" action="cart.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                        <button type="submit" name="remove" class="btn-remove">🗑</button>
                    </form>
                </div>
            </div>
        </div>

        <?php 
            endforeach; 
        else: 
        ?>
        <p>Your cart is empty.</p>
        <?php endif; ?>

    </div>
    <?php if ($all_total > 0): ?>
    <div class="checkout">
        <h3>Total: ₱<span id="cart-total"><?php echo number_format($all_total, 2); ?></span></h3>
        <a href="check-out.php" class="btn-co">Checkout</a>
    </div>
    <?php endif; ?>
</div>

<script>
// JS for + and - with AJAX
document.querySelectorAll('.cart-card').forEach(card => {
    const minusBtn = card.querySelector('.minus');
    const plusBtn = card.querySelector('.plus');
    const qtyEl = card.querySelector('.qty-value');
    const updateForm = card.querySelector('.update-form');
    const qtyInput = updateForm.querySelector('input[name="qty"]');
    const price = parseFloat(card.dataset.price);
    const cartTotalEl = document.getElementById('cart-total');

    minusBtn.addEventListener('click', () => {
        let qty = parseInt(qtyEl.textContent);
        if (qty > 1) {
            qty--;
            qtyEl.textContent = qty;
            qtyInput.value = qty;
            updateSession(updateForm);
            updateTotal();
        }
    });

    plusBtn.addEventListener('click', () => {
        let qty = parseInt(qtyEl.textContent);
        qty++;
        qtyEl.textContent = qty;
        qtyInput.value = qty;
        updateSession(updateForm);
        updateTotal();
    });


    function updateSession(form) {
        fetch("cart.php", {
            method: "POST",
            body: new FormData(form)
        });
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.cart-card').forEach(c => {
            const qty = parseInt(c.querySelector('.qty-value').textContent);
            const p = parseFloat(c.dataset.price);
            total += qty * p;
        });
        cartTotalEl.textContent = total.toFixed(2);

        if (total === 0) {
            document.querySelector('.checkout')?.remove();
            document.querySelector('.wrapper').insertAdjacentHTML("beforeend", "<p>Your cart is empty.</p>");
        }
    }
});
</script>

<?php include('partials-front/footer.php'); ?>