<option  disabled selected value="">कार्यालय</option>
    <?php
    include('include/conn.php');

     if(isset($_POST['Department'])) {
       
    
        $sql = "SELECT * FROM Department WHERE Department ='{$_POST['Department']}' " ;

        $query = mysqli_query($con,$sql) or die ("Query unsuccessful");
        while($row = mysqli_fetch_assoc($query)) {

            ?>
    <option value="<?php echo $row ['offices'] ?>"> <?php echo $row ['offices'] ?> </option>
    <?php
        }
    }
     
    ?>
