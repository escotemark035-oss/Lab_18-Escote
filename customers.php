<?php
  $page = 'Customers';
?>
<!doctype html>
<html lang="en">
 <?php
 include 'component/head.php';
 ?>
  <body>
 <?php
 include 'component/nav.php';
 ?>   

<div class="container-fluid">
  <div class="row">
    <?php
      include 'component/sidebar.php';
      ?>  

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Customers</h1>        
      </div>
      <a href="products-form.php" class="btn btn-success text-white mb-3 float-right"><i class="fas fa-plus-square"></i> New Product</a>
      
      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>Id</th>
              <th>Customer</th>
              <th>Areacode</th>              
              <th>Phone</th>
              <th>Balance</th>
            </tr>
          </thead>
          <tbody>
          <?php
            include 'functions/customers.php';
            $customer = getAllCustomers(); //call getAllInvoice function
            //loop all products and display
            foreach($customer as $Customer ){
              $cus_name = $Customer['cus_lname'].', '.$Customer['cus_fname'].', '.$Customer['cus_initial']; 
              
              
          ?>
            <tr>
              <td><?=$Customer['cus_code']?></td>
              <td><?=$cus_name?></td>
              
              <td><?=$Customer['cus_areacode']?></td>
              <td><?=$Customer['cus_phone']?></td>
              <td><?=$Customer['cus_balance']?></td>
            </tr>
          <?php  } ?>      
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script>window.jQuery || document.write('<script src="../assets/js/vendor/jquery.slim.min.js"><\/script>')</script><script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

      
        <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
        <script src="js/dashboard.js"></script>
  </body>
</html>