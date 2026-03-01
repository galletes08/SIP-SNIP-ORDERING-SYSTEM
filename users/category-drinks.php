<?php include('partials-front/menu.php'); ?>


<?php

    //check whether id is passed or not
    if(isset($_GET['category_id']))
    {
        //category id is set and get the id
        $category_id = $_GET['category_id'];

        //get the category title based on category id
        $sql = "SELECT title FROM tbl_category WHERE id='$category_id'";

        //execute the query
        $res = mysqli_query($conn, $sql);

        //get the value from database
        $row = mysqli_fetch_assoc($res);

        //get the title
        $category_title = $row['title'];
    }
    else
    {
        //category not pass. redirect to home page
        header('location: '.SITEURL);
    }

?>


<!-- drink sEARCH Section Starts Here -->
<section class="drink-search text-center">
    <div class="container">

        <h2>Drinks on <a href="#" class="text-white">"<?php echo $category_title;?>"</a></h2>

    </div>
</section>
<!-- drink sEARCH Section Ends Here -->



<!-- drink MEnu Section Starts Here -->
<section class="drink-menu">
    <div class="container">
        <h2 class="text-center">Drinks Menu</h2>

        <?php

                //create sql query to get drinks based on selected category
                $sql2 = "SELECT * FROM tbl_coffee WHERE category_id='$category_id'";

                //execute the query
                $res2= mysqli_query($conn, $sql2);

                //count the rows
                $count2 = mysqli_num_rows($res2);

                //check whether drinks is avail or not
                if($count2>0)
                {
                    while($row2=mysqli_fetch_assoc($res2))
                    {
                        $id = $row2['id'];
                        $title = $row2['title'];
                        $price = $row2['price'];
                        $description = $row2['description'];
                        $image_name = $row2['image_name'];
                        ?>

        <div class="drink-menu-box">
            <div class="drink-menu-img">
                <?php

                                    if($image_name == "")
                                    {
                                        //image not avail
                                        echo "<div class='error'>Image not Available.</div>";
                                    }
                                    else
                                    {
                                        //image avail
                                        ?>
                <img src="<?php echo SITEURL;?>images/drinks/<?php echo $image_name;?>" alt="Drinks"
                    class="img-responsive img-curve">
                <?php
                                    }
                                ?>
            </div>

            <div class="drink-menu-desc">
                <h4><?php echo $title; ?></h4>
                <p class="drink-price">$<?php echo $price; ?></p>
                <p class="drink-detail">
                    <?php echo $description; ?>
                </p>
                <br>
                <input type="hidden" name="coffee_id" value="<?php echo $id; ?>">
                <?php 
                    if (!isset($_SESSION['user_id'])) {
                        ?>
                <button type="button" class="btn btn-primary  add-to-cart-btn" data-id="<?php echo $id; ?>">Add to
                    Cart</button>

                <?php
                        $_SESSION['log-in'] = "<div class='error'>Please log in first.</div>";
                    }
                    else
                    {
                        ?>
                <button type="button" class="btn btn-primary  add-to-cart-btn" data-id="<?php echo $id; ?>">Add to
                    Cart</button>
                <?php
                    }
                    ?>

            </div>
        </div>
        <?php

                    }
                }
                else
                {
                    //drink not avail
                    echo "<div class='error'>Drink not Available</div>";
                }

            ?>




        <div class="clearfix"></div>



    </div>

</section>
<!-- drink Menu Section Ends Here -->

<!-- Popup Notification -->
<div id="popup"
    style="display:none; position:fixed; top:20px; right:20px; background-color: #4CAF50; color: white; padding: 15px 20px; border-radius: 8px; z-index: 1000;">
    <span id="popup-message"></span>
</div>


<?php include_once('partials-front/footer.php'); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    // Add to cart
    $('.add-to-cart-btn').click(function() {
        var drinkId = $(this).data('id'); // Get the id from data attribute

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