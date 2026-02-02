<?php
session_start();
?>
<!-- Navigation -->
<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <div class="container">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">CMS Blog</a>
        </div>
        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                <?php
                $query = "SELECT * FROM categories";
                $fetch_data = mysqli_query($connection, $query);
                while ($Row = mysqli_fetch_assoc($fetch_data)) {
                    $cat_title = $Row['cat_title'];
                    $cat_id = $Row['cat_id'];
                    echo "<li><a href='category.php?category=$cat_id'>$cat_title</a></li>";
                }

                ?>
                <li><a href='admin'>Admin</a></li>
                <li><a href='products.php'>Products</a></li>
                <?php if (!isset($_SESSION['username'])): ?>
                    <li><a href='registration.php'>Registration</a></li>
                <?php else: ?>
                    <li><a href='cart.php'>Cart</a></li>
                <?php endif; ?>

                <?php

                if (isset($_SESSION['role'])) {
                    if (isset($_GET['p_id'])) {
                        $the_post_id = $_GET['p_id'];
                        echo "<li><a href='admin/posts.php?source=edit_post&p_id=$the_post_id'>Edit Post</a></li>";
                    }
                }
                ?>

            </ul>
            <ul class="nav navbar-nav navbar-right">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fa fa-user"></i> <?php echo $_SESSION['username']; ?> <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="profile.php"><i class="fa fa-fw fa-user"></i> Profile</a></li>
                            <li><a href="#"><i class="fa fa-fw fa-envelope"></i> Inbox</a></li>
                            <li><a href="#"><i class="fa fa-fw fa-gear"></i> Settings</a></li>
                            <li class="divider"></li>
                            <li><a href="includes/logout.php"><i class="fa fa-fw fa-power-off"></i> Log Out</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
        <!-- /.navbar-collapse -->
    </div>
    <!-- /.container -->
</nav>