<?php include'views/header.php'; ?>
        <div class="input-form">
            <p class="title">LOGIN</p>
            <form action="models/login_account.php" method="POST">
                <?php
                    if(isset($_GET['err'])){
                        echo "<p class=\"alert\">";
                        echo "Invalid email or password";
                        echo "</p>";
                    }
                ?>
                <label for="email">Email</label>
                   <input type="email" id="email" name="email" placeholder="nenaencabo@gmail.com"><!-- comment --> 
                 <label for="email">Password</label>
                   <input type="password" id="password" name="password" placeholder="12345">       
                   <input type="submit" value ="Login">
            </form>
        </div>

<?php include'views/footer.php'; 