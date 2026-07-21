<?php
// Data Statistik
$totalCustomer = 32;
$totalBooking  = 31;
$totalPhoto    = 2;
$totalBlog     = 14;

// Data Tabel
$data = [
["MR & MRS Arnold","DJ Class","Driver's Resort","Published","07/24/2022","March 9, 2022"],
["MR & MRS Brown","Exchange Vows","Blue Moon Rising","Published","04/18/2022","March 9, 2022"],
["MR & MRS Collins","Lush Tropical","Hana Gardens","Published","04/08/2022","March 9, 2022"],
["MR & MRS Jones","Relaxed","Heart Regency","Published","04/03/2022","March 9, 2022"],
["MR & MRS Levy","Charming Hilltop","The Cliffs at Galaxy","Draft","04/01/2022","March 9, 2022"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#edf1f5;
}

.sidebar{
    width:230px;
    height:100vh;
    position:fixed;
    background:#ffffff;
    border-right:1px solid #ddd;
}

.sidebar .logo{
    background:#e53935;
    color:white;
    padding:15px;
    font-size:20px;
    font-weight:bold;
}

.sidebar a{
    display:block;
    padding:12px 20px;
    color:#555;
    text-decoration:none;
}

.sidebar a:hover{
    background:#f5f5f5;
}

.main{
    margin-left:230px;
}

.card-box{
    color:white;
    border-radius:8px;
}

.bg1{background:#2196F3;}
.bg2{background:#4CAF50;}
.bg3{background:#F44336;}
.bg4{background:#00BCD4;}

.card-box i{
    font-size:40px;
}

.table th{
    background:#f8f9fa;
}

.topbar{
    background:#fff;
    padding:15px;
    box-shadow:0 2px 5px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
WPMS Admin
</div>

<div class="text-center p-4">
<i class="fa-solid fa-circle-user fa-4x text-danger"></i>
<h6 class="mt-2">Liam Moore</h6>
<small>Administrator</small>
</div>

<a href="#"><i class="fa fa-home"></i> Dashboard</a>
<a href="#"><i class="fa fa-calendar"></i> Blog & Events</a>
<a href="#"><i class="fa fa-users"></i> Clients</a>
<a href="#"><i class="fa fa-gear"></i> Services</a>
<a href="#"><i class="fa fa-image"></i> Gallery</a>
<a href="#"><i class="fa fa-upload"></i> Upload Photos</a>
<a href="#"><i class="fa fa-envelope"></i> User Management</a>
<a href="#"><i class="fa fa-list"></i> Task Calendar</a>

</div>


<div class="main">

<div class="topbar d-flex justify-content-between">

<h4>WELCOME, Liam Moore</h4>

<div>
<button class="btn btn-outline-primary btn-sm">
Learn More
</button>

<button class="btn btn-danger btn-sm">
Logout
</button>
</div>

</div>

<div class="container-fluid mt-4">

<div class="row">

<div class="col-md-3">
<div class="card card-box bg1">
<div class="card-body d-flex justify-content-between">
<i class="fa fa-users"></i>
<div class="text-end">
<h2><?= $totalCustomer ?></h2>
Total Customers
</div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-box bg2">
<div class="card-body d-flex justify-content-between">
<i class="fa fa-book"></i>
<div class="text-end">
<h2><?= $totalBooking ?></h2>
Total Bookings
</div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-box bg3">
<div class="card-body d-flex justify-content-between">
<i class="fa fa-image"></i>
<div class="text-end">
<h2><?= $totalPhoto ?></h2>
Photos
</div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-box bg4">
<div class="card-body d-flex justify-content-between">
<i class="fa fa-comments"></i>
<div class="text-end">
<h2><?= $totalBlog ?></h2>
Blogs
</div>
</div>
</div>
</div>

</div>


<div class="card mt-4">

<div class="card-header d-flex justify-content-between">

<h5>Events And Wedding's Information</h5>

<button class="btn btn-success btn-sm">
<i class="fa fa-plus"></i> Add New
</button>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead>

<tr>
<th>No</th>
<th>Title</th>
<th>Description</th>
<th>Location</th>
<th>Status</th>
<th>Wedding Date</th>
<th>Date Created</th>
<th width="140">Action</th>
</tr>

</thead>

<tbody>

<?php
$no=1;

foreach($data as $d){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d[0] ?></td>

<td><?= $d[1] ?></td>

<td><?= $d[2] ?></td>

<td>
<span class="badge bg-success">
<?= $d[3] ?>
</span>
</td>

<td><?= $d[4] ?></td>

<td><?= $d[5] ?></td>

<td>

<button class="btn btn-primary btn-sm">
<i class="fa fa-eye"></i>
</button>

<button class="btn btn-warning btn-sm">
<i class="fa fa-edit"></i>
</button>

<button class="btn btn-danger btn-sm">
<i class="fa fa-trash"></i>
</button>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>