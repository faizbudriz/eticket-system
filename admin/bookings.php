<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<h4>Manage Bookings</h4>

<input type="text" id="search" class="form-control mb-3" placeholder="Search booking...">

<div id="result">
<?php
$res = $conn->query("SELECT * FROM bookings");
while($row=$res->fetch_assoc()){
?>
<div class="card p-2 mb-2 shadow-sm">
ID: <?= $row['id'] ?> |
Status: <?= $row['status'] ?>

<?php if($row['status']=="Paid"){ ?>
<a href="confirm.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Confirm</a>
<?php } ?>
</div>
<?php } ?>
</div>

<script>
$("#search").keyup(function(){
    $.post("../ajax/search.php",{k:$(this).val()},function(data){
        $("#result").html(data);
    });
});
</script>

<?php include('../includes/footer.php'); ?>