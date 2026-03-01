<?php include('partials/menu.php'); ?>

<!-- Load SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Responsive Table Container */
.wrapper {
    overflow-x: auto;
}

/* Table Styles */
.tbl-full {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.tbl-full th, .tbl-full td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 15px;
}

.tbl-full th {
    background: #8b5e3c;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
}

.tbl-full tr:hover {
    background-color: #f9f3ef;
}

.btn-danger {
    padding: 6px 12px;
    background: #d9534f;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-danger:hover {
    background: #c9302c;
}

/* Make table scrollable but hide scrollbar */
.main-content {
    height: 100vh;
    overflow-y: auto;
}

.main-content::-webkit-scrollbar {
    display: none;
}

.main-content {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>

<div class="main-content">
    <div class="wrapper">
        <h1 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">
            Manage Users
        </h1>
        <br><br>

        <table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Username</th>
                <th>Email</th>
                <th>Verified</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>

            <?php
                // Get all users from database
                $sql = "SELECT * FROM tbl_users ORDER BY id DESC";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                $sn = 1;

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $username = htmlspecialchars($row['username']);
                        $email = htmlspecialchars($row['email']);
                        $is_verified = $row['is_verified'];
                        $created_at = $row['created_at'];

                        // Format date like "October 12, 2025 – 3:45 PM"
                        $formatted_date = date("F j, Y – g:i A", strtotime($created_at));

                        $verify_status = $is_verified == 1 
                            ? "<span style='color:green; font-weight:bold;'>Verified</span>" 
                            : "<span style='color:red; font-weight:bold;'>Not Verified</span>";
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?>.</td>
                            <td><?php echo $username; ?></td>
                            <td><?php echo $email; ?></td>
                            <td><?php echo $verify_status; ?></td>
                            <td><?php echo $formatted_date; ?></td>
                            <td>
                                <a href="#" 
                                   class="btn-danger delete-user" 
                                   data-id="<?php echo $id; ?>" 
                                   data-username="<?php echo $username; ?>">
                                   Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='error'>No users found.</td></tr>";
                }
            ?>
        </table>
    </div>
</div>

<!-- SweetAlert Delete Confirmation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-user');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const userId = this.getAttribute('data-id');
            const username = this.getAttribute('data-username');

            Swal.fire({
                title: `Delete ${username}?`,
                text: "This user account will be permanently removed.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                background: '#fff8f0',
                color: '#3e2723'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete-user.php?id=' + userId;
                }
            });
        });
    });
});
</script>
