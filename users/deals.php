<?php include_once('partials-front/menu.php'); ?>

<?php
// store status from DB
$store_sql = "SELECT status FROM tbl_store_status WHERE id = 1 LIMIT 1";
$store_res = mysqli_query($conn, $store_sql);
$store_data = mysqli_fetch_assoc($store_res);
$store_status = $store_data ? $store_data['status'] : 'closed';
?>

<style>
/* Container */
.section-deals {
    padding: 60px 0;
    background: #f7f3ef;
    text-align: center;
}

.section-deals h2 {
    color: #4b2e15;
    font-size: 3rem;
    margin-bottom: 50px;
    font-weight: 700;
    text-shadow: 1px 1px #d8c5b3;
}

/* Deals grid */
.container-deals {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 boxes per row */
    gap: 40px; /* spacing between boxes */
    justify-items: center;
    max-width: 1200px;
    margin: 0 auto;
}

/* Deal box */
.box-deals {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    padding: 20px;
    width: 320px; /* mas malaki */
    text-align: center;
    transition: all 0.3s ease-in-out;
}

.box-deals:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Image */
.box-deals img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    border-radius: 12px;
}

/* Deal title */
.box-deals h4 {
    color: #4b2e15;
    font-size: 1.15rem;
    margin: 18px 0 12px 0;
    font-weight: 600;
}

/* Add to cart button */
.btn-deals {
    display: inline-block;
    padding: 10px 25px;
    border: none;
    font-size: 0.95rem;
    border-radius: 8px;
    background: #8b5e3c;
    color: #ece0d2;
    cursor: pointer;
    transition: background 0.3s ease;
}

.btn-deals:hover {
    background: #997458;
}

/* Popup notification */
#popup {
    display:none;
    position:fixed;
    top:20px;
    right:20px;
    background-color: #4CAF50;
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    z-index: 1000;
}

/* Responsive for smaller screens */
@media (max-width: 992px) {
    .container-deals {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .container-deals {
        grid-template-columns: 1fr;
    }
    .box-deals {
        width: 90%;
    }
}
</style>



<section class="section-deals">
    <h2>Our Deals</h2>
    <div class="container-deals">



        <?php
        $sql2 = "SELECT * FROM tbl_deals WHERE featured='Yes'";
        $res2 = mysqli_query($conn, $sql2); 
        $count2 = mysqli_num_rows($res2);

        if ($count2 > 0) {
            while ($row = mysqli_fetch_assoc($res2)) {
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $image_name = $row['image_name'];
                ?>

        <div class="box-deals">
            <div>

         
            <?php if ($image_name != "") { ?>
            <img src="<?php echo SITEURL; ?>images/deals/<?php echo $image_name; ?>" alt="<?php echo $title; ?>">
            <?php } else { ?>
            <div class='error'>Image not available.</div>
            <?php } ?>

            <br>
            <h4><?php echo $title; ?></h4>
            <?php 
                    if (!isset($_SESSION['user_id'])) {
                        ?>
                    <a href="user-login.php" class="btn-deals" data-id="<?php echo $id; ?>">Add to
                        Cart</a>

            <?php
                        $_SESSION['log-in'] = "<div class='error'>Please log in first.</div>";
                    }
                    else
                    {
                        ?>
                <?php if ($store_status == 'closed') { ?>
                <button type="button" class="btn btn-primary add-to-cart-btn show-closed"
                    data-id="<?php echo $id; ?>">Add to Cart</button>
                <?php } else { ?>
                <button type="button" class="btn btn-primary add-to-cart-btn" data-id="<?php echo $id; ?>">Add to
                    Cart</button>
                <?php } ?>
            <?php
                    }
                    ?>
                       </div>
        </div>

            <?php
                }
            } else {
                echo "<div class='error'>Drink not found.</div>";
            }
            ?>


       
    </div>
</section>
<div id="storeClosedPopup" class="popup-overlay" style="display:none;">
    <div class="popup-section">
    <div class="popup-box">
        <h3>Sorry, we're closed!</h3>
        <p>Our store is currently unavailable for orders.</p>
        <button onclick="closeStorePopup()">OK</button>
    </div>
    </div>
</div>
<!-- Popup Notification -->
<div id="popup"
    style="display:none; position:fixed; top:20px; right:20px; background-color: #4CAF50; color: white; padding: 15px 20px; border-radius: 8px; z-index: 1000;">
    <span id="popup-message"></span>
</div>

<style>
/* Overlay stays same */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.popup-section{
    width: 90%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
   
}
.popup-box {
    background: #fffaf3;
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    width: 320px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    animation: popIn 0.25s ease;
}

.popup-box h3 {
  color: #8b5e3c;
  margin-bottom: 10px;
}
.popup-box p { color: #444; margin-bottom: 14px; }
.popup-box button {
  background: #8b5e3c;
  color: white;
  border: none;
  padding: 8px 20px;
  border-radius: 6px;
  cursor: pointer;
}
.popup-box button:hover { background:#a97c50; }


</style>


<?php include_once('partials-front/footer.php'); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    // Add to cart
    $('.add-to-cart-btn').click(function() {
        var drinkId = $(this).data('id'); // Get the id from data attribute

                        // if user is logged-in and store is closed => show center modal
        var storeStatus = "<?php echo $store_status; ?>";
        if (storeStatus === 'closed') {
            // Show store-closed modal
            $('#storeClosedPopup').fadeIn();
            return;
        }


        $.ajax({
            url: 'add_to_cart.php', // The server-side file that processes the cart addition
            type: 'POST',
            data: {
                id: drinkId
            },
            success: function(response) {
                $('#popup-message').text('Drink added to cart!');
                $('#popup').fadeIn().delay(2000)
            .fadeOut(); // Show popup message and hide after 2 seconds
                // Update cart count
                updateCartCount();
            },
            error: function() {
                alert('Error adding drink to cart.');
            }
        });
    });
});

   // close store modal
    function closeStorePopup() {
        $('#storeClosedPopup').fadeOut();
    }

// Function to update cart count
function updateCartCount() {
    fetch("get_cart_count.php")
        .then(response => response.text())
        .then(count => {
            document.getElementById("cart-count").innerText = count;
        })
        .catch(error => console.error("Error fetching cart count:", error));
}
</script>