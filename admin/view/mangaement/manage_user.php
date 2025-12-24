<?php
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../server/coon.php";

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 8;
$offset = ($page - 1) * $limit;
if (isset($_GET['del'])) {
  $sql_d = mysqli_query($con, "DELETE FROM `users` WHERE `id` = '$_GET[del]'");
  $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم حذف العنصر بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
  echo $ms;
}
?>
<div class="col-md-14">
  <div class="card " style="direction: rtl; text-align: right;">
    <div class="card-header card-header-primary">
      <h4 class="card-title">Manage User</h4>
    </div>
    <div class="card-body">
      <div class="table-responsive ps">
        <table class="table tablesorter table-hover" id="">
          <thead class=" text-primary">
            <tr>
            <th>#</th>
              <th>#</th>
              <th> الأسم</th>
              <th>الإيميل</th>
              
              <th>مجموع الدرجات</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql_all = mysqli_query($con, "select * from users LIMIT $limit OFFSET $offset") or die("query 2 incorrect.......");
            $count = 1;
            while ($show = mysqli_fetch_assoc($sql_all)) {
              echo '
                        <tr>
                        <td>' . $show['id'] . '</td>
                        <td><div class="card-img-container" style="height: 70px; overflow: hidden;">
                        <img src="data:image/jpeg;base64,' . $show['Image'] . '" class="content-message-image" >
                        </div></td>

                        <td>' . $show['name'] . '</td>
                        <td>' . $show['email'] . '</td>
                        ';
              $s = mysqli_query($con, "SELECT SUM(userprogress.ProgressStatus) AS DegreeSum,users.name 
                        FROM userprogress 
                        JOIN users ON userprogress.UserID = users.id
                        WHERE userprogress.UserID =" . $show['id'] . "");
              while ($showDegreeSum = mysqli_fetch_assoc($s)) {
                echo ' <td>' . $showDegreeSum['DegreeSum'] . '</td>';
              };

              echo "<td>          
                              <a href='manage_user.php?del=" . $show['id'] . "'  class='btn btn-danger  w-22' style='background: red;'><i class='fas fa-trash-alt '></i></a>
                             </td></tr>";
            }
            ?>
          </tbody>
        </table>
        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
          <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 0px; right: 0px;">
          <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
        </div>
      </div>
    </div>

  </div>
</div>
<nav aria-label="Page navigation example">
  <ul class="pagination justify-content-center">
    <?php if ($page > 1): ?>
      <li class="page-item">
        <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
          <span aria-hidden="true">&laquo;</span>
          <span class="sr-only">Previous</span>
        </a>
      </li>
    <?php endif; ?>
    <?php
    $paging = mysqli_query($con, "SELECT id FROM users");
    $count = mysqli_num_rows($paging);
    $a = ceil($count / $limit);

    for ($b = 1; $b <= $a; $b++) {
      echo '<li class="page-item ' . ($page == $b ? 'active' : '') . '"><a class="page-link" href="manage_user.php?page=' . $b . '">' . $b . '</a></li>';
    }
    ?>
    <?php if ($page < $a): ?>
      <li class="page-item">
        <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
          <span aria-hidden="true">&raquo;</span>
          <span class="sr-only">Next</span>
        </a>
      </li>
    <?php endif; ?>
  </ul>
</nav>
</div>
</div>

<?php include "../../include/footer.php"; ?>