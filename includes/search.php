<?php
require_once "../database/config.php"; // database connection

if (isset($_POST['query'])) {
    $search = $_POST['query'];

    $sql = "SELECT id, name, category 
            FROM products 
            WHERE name LIKE '$search%' 
            LIMIT 10";

    $result = mysqli_query($link, $sql);

    if (mysqli_num_rows($result) > 0) {

        echo '<ul class="list-group">';

       while ($row = mysqli_fetch_assoc($result)) {

                // Build link using product_id and category
                $link = "http://localhost/preview.php?i=" . $row['id'] . "&t=" . $row['category'];

                echo '<a href="'.$link.'" class="list-group-item result-item" 
                    style="cursor:pointer; text-decoration:none; color:black;">'
                    . $row["name"] .
                    '</a>';
                    }


        echo '</ul>';

    } else {
        echo '<p class="list-group-item">No results found</p>';
    }
}
?>
