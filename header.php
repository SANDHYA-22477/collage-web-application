<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <!-- Just an image -->
        <img src="logo.jpg" style="width: 50px; height: 50px;margin-left: 0px; margin-right: 5px;  padding: 0;" alt="">
         
        <span class="company-name" style="margin-right: 200px; color: white;">NBC Engineering College</span>

        <div class="collapse navbar-collapse"  id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="home.php"><strong> Home </strong> </a>
                </li>
                
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'Events.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="Events.php"><strong>Events </strong></a>
                </li>
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'admission.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="admission.php"><strong> Admission </strong></a>
                </li>
                
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'aboutus.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="aboutus.php"><strong> About Us </strong></a>
                </li>
                <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">
                    <a class="nav-link" href="contact.php"><strong>Contact</strong></a>
                </li>         
            </ul>
        </div>
    </nav>
</header>

 