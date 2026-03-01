<?php include('partials-front/menu.php'); ?>

<!-- fOOD sEARCH Section Starts Here -->
<section class="search-menu text-center">
    <div class="container">

        <?php

                //get the search keyword
                $search = mysqli_real_escape_string($conn, $_POST['search']);

            ?>

        <h2>Drinks on Your Search <a href="#" class="text-white"><?php echo $search;?></a></h2>

    </div>
</section>
<!-- fOOD sEARCH Section Ends Here -->



<!-- fOOD MEnu Section Starts Here -->
<section class="search-menu">
    <div class="container">


        <?php



                //sql query to get foods based on search keyword
                $sql = "SELECT * FROM tbl_coffee WHERE title LIKE '%$search%' OR description LIKE '%$search%'";

                //execute the query
                $res = mysqli_query($conn, $sql);

                //count Rows
                $count = mysqli_num_rows($res);

                //check whether drnks i avail or not
                if($count>0)
                {
                    //food available
                    while($row=mysqli_fetch_assoc($res))
                    {
                        $id = $row['id'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $description = $row['description'];
                        $image_name = $row['image_name'];

                        ?>

        <div class="drink-menu-box">
            <div class="drink-menu-img">

                <?php

                                    //check if image name is avail or not
                                    if($image_name=="")
                                    {
                                        //image not avail
                                        echo "<div class='error'>Image not Available</div>";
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
                <h4><?php echo $title;?></h4>
                <p class="drink-price">$<?php echo $price;?></p>
                <p class="drink-detail">
                    <?php echo $description;?>
                </p>
                <br>

                <?php 
                    if (!isset($_SESSION['user_id'])) {
                        ?>
                <a href="user-login.php" class="btn btn-primary" data-id="<?php echo $id; ?>">Add to
                    Cart</a>

                <?php
                        $_SESSION['log-in'] = "<div class='error'>Please log in first.</div>";
                    }
                    else
                    {
                        ?>
                <button type="button" class="btn btn-primary add-to-cart-btn" data-id="<?php echo $id; ?>">Add to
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
                    //Drinks not available
                    echo "<div class='error'>Food not found.</div>";
                }



            
            ?>



        <div class="clearfix"></div>

        <div id="popup"
            style="display:none; position:fixed; top:20px; right:20px; background-color: #4CAF50; color: white; padding: 15px 20px; border-radius: 8px; z-index: 1000;">
            <span id="popup-message"></span>
        </div>

    </div>

</section>

<?php include('partials-front/footer.php'); ?>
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