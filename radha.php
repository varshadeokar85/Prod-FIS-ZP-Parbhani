<?php 
session_start();
  include('include/conn.php'); 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico?v=1"
      type="image/x-icon"
    />


    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
       <?php include('include/links.php'); ?>
    <!-- CSS Files -->
   
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
     <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

      <div class="main-panel">
<!--     Header-->
           <?php include('include/header.php'); ?>
          <?php include('include/conn.php'); ?>
<!--    End Header-->
        <div class="container">
   
    <!-- Flexbox Container -->
     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<section class="bg-light">
<!-- Bootstrap JavaScript (Required for Dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</section>
            <section class="bg-light">

<div class="container mt-4">
   
    <form class="border p-4 bg-white rounded shadow">
         <h2 class="text-center mb-4">अंगणवाडी तपासणी अहवाल</h2>
        
<div class="container mt-5">
    <div class="d-flex justify-content-center align-items-center gap-5">

        <!-- तालुका with Dropdown -->
        <div class="d-flex flex-column align-items-center">
            <h4 class="mb-2">तालुका</h4>
            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle" type="button" id="talukaDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    तालुका निवडा <i class="bi bi-chevron-down"></i>  
                </button>
                <ul class="dropdown-menu" aria-labelledby="talukaDropdown">
                    <li><a class="dropdown-item" href="#">तालुका 1</a></li>
                    <li><a class="dropdown-item" href="#">तालुका 2</a></li>
                    <li><a class="dropdown-item" href="#">तालुका 3</a></li>
                </ul>
            </div>
        </div>

        <!-- अंगणवाडी with Dropdown -->
        <div class="d-flex flex-column align-items-center">
            <h4 class="mb-2">अंगणवाडी</h4>
            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle" type="button" id="anganwadiDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    अंगणवाडी निवडा <i class="bi bi-chevron-down"></i>  
                </button>
                <ul class="dropdown-menu" aria-labelledby="anganwadiDropdown">
                    <li><a class="dropdown-item" href="#">अंगणवाडी A</a></li>
                    <li><a class="dropdown-item" href="#">अंगणवाडी B</a></li>
                    <li><a class="dropdown-item" href="#">अंगणवाडी C</a></li>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JavaScript (Required for Dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- गावाचे नाव -->
        <div class="mb-3">
            <label class="form-label">गावाचे नाव</label>
            <input type="text" class="form-control" placeholder="गावाचे नाव प्रविष्ट करा">
        </div>

        <!-- अंगणवाडी क्रमांक -->
        <div class="mb-3">
            <label class="form-label">अंगणवाडी क्रमांक</label>
            <input type="number" class="form-control" placeholder="क्रमांक प्रविष्ट करा">
        </div>

        <!-- अंगणवाडी सेविका आणि मदतनीस -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">अंगणवाडी सेविकेचे नाव</label>
                <input type="text" class="form-control" placeholder="सेविकेचे नाव प्रविष्ट करा">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">अंगणवाडी मदतनीस नाव</label>
                <input type="text" class="form-control" placeholder="मदतनीस नाव प्रविष्ट करा">
            </div>
        </div>

        <!-- उपस्थिति -->
        <div class="mb-3">
            <label class="form-label">भेटीच्या वेळी सेविका/मदतनीस उपस्थित होत्या का?</label>
            <select class="form-select">
                <option>होय</option>
                <option>नाही</option>
            </select>
        </div>

        <!-- स्वच्छता -->
        <div class="mb-3">
            <label class="form-label">अंगणवाडी आणि परिसर स्वच्छ होता का?</label>
            <select class="form-select">
                <option>होय</option>
                <option>नाही</option>
            </select>
        </div>

        <!-- इमारत प्रकार -->
        <div class="mb-3">
            <label class="form-label">अंगणवाडी इमारत प्रकार</label>
            <select class="form-select">
                <option>स्वतःची</option>
                <option>भाड्याची</option>
                <option>इतर</option>
            </select>
        </div>

        <!-- मूलभूत सुविधा -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">शौचालय आहे का?</label>
                <select class="form-select">
                    <option>आहे</option>
                    <option>नाही</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">शौचालय वापरला जातो का?</label>
                <select class="form-select">
                    <option>होय</option>
                    <option>नाही</option>
                </select>
            </div>
        </div>

        <!-- पाणीपुरवठा आणि वीज -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">वीजपुरवठा आहे का?</label>
                <select class="form-select">
                    <option>होय</option>
                    <option>नाही</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">पिण्याच्या पाण्याची सोय आहे का?</label>
                <select class="form-select">
                    <option>होय</option>
                    <option>नाही</option>
                </select>
            </div>
        </div>

        <!-- पटसंख्या आणि उपस्थित बालक -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">एकूण पटसंख्या</label>
                <input type="number" class="form-control" placeholder="संख्या प्रविष्ट करा">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">उपस्थित बालक संख्या</label>
                <input type="number" class="form-control" placeholder="संख्या प्रविष्ट करा">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">वजन घेतलेल्या बालकांची संख्या</label>
                <input type="number" class="form-control" placeholder="संख्या प्रविष्ट करा">
            </div>
        </div>

        <!-- आहार -->
        <div class="mb-3">
            <label class="form-label">भेटीच्या दिवशी आहार कोणता होता?</label>
            <input type="text" class="form-control" placeholder="आहार प्रविष्ट करा">
        </div>
        
        <!-- आहार चव आणि दर्जा -->
        <div class="mb-3">
            <label class="form-label">आहाराची चव आणि दर्जा</label>
            <textarea class="form-control" rows="2" placeholder="चव व दर्जा प्रविष्ट करा"></textarea>
        </div>

        <!-- अभिप्राय आणि सूचना -->
        <div class="mb-3">
            <label class="form-label">अंगणवाडी कामकाजाबाबत अभिप्राय व सूचना</label>
            <textarea class="form-control" rows="3" placeholder="अभिप्राय व सूचना लिहा"></textarea>
        </div>

        <!-- तपासणी अधिकारी -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">तपासणी अधिकाऱ्याचे नाव</label>
                <input type="text" class="form-control" placeholder="नाव प्रविष्ट करा">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">तपासणी अधिकाऱ्याचे पद</label>
                <input type="text" class="form-control" placeholder="पदनाम प्रविष्ट करा">
            </div>
        </div>

        <!-- भेट दिनांक -->
        <div class="mb-3">
            <label class="form-label">भेट दिनांक</label>
            <input type="date" class="form-control">
        </div>

        <!-- सबमिट बटण -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary px-4">सबमिट करा</button>
        </div>

    </form>
</div>
0
</section>
            <style>
                .form-label{
                    font-weight:bold;
                }
                
                
                
            </style>
<!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>

      
    </div>
   
      
   

      <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    
           <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

        $("#multi-filter-select").DataTable({
          pageLength: 5,
          initComplete: function () {
            this.api()
              .columns()
              .every(function () {
                var column = this;
                var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                  .appendTo($(column.footer()).empty())
                  .on("change", function () {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());

                    column
                      .search(val ? "^" + val + "$" : "", true, false)
                      .draw();
                  });

                column
                  .data()
                  .unique()
                  .sort()
                  .each(function (d, j) {
                    select.append(
                      '<option value="' + d + '">' + d + "</option>"
                    );
                  });
              });
          },
        });

        // Add Row
        $("#add-row").DataTable({
          pageLength: 5,
        });

        var action =
          '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

        $("#addRowButton").click(function () {
          $("#add-row")
            .dataTable()
            .fnAddData([
              $("#addName").val(),
              $("#addPosition").val(),
              $("#addOffice").val(),
              action,
            ]);
          $("#addRowModal").modal("hide");
        });
      });

      
    </script>

    <!-- CSS links -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">

<!-- JavaScript links -->
<!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> -->
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>

<script>
  $(document).ready(function () {
    new DataTable('#example', {
      // dom: 'Bfrtip',
      buttons: ['colvis']
    });
  });
</script>
    
  
  </body>
</html>
