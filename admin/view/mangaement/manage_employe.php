<?php
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../server/coon.php";
include "../../data_controller/mangaement/employe_control.php";



$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 8;
$offset = ($page - 1) * $limit;
if (isset($_GET['del'])) {
  $sql_d = mysqli_query($con, "DELETE FROM employees WHERE `employees`.`id_employe` =  '$_GET[del]'");
  $ms = '<div class="alert alert-warning alert-dismissible fade show" role="alert">تم حذف العنصر بنجاح<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
  echo $ms;
}
?>
<div class="col-md-14">
  <div class="card " style="direction: rtl; text-align: right;">
  <div class="card-header card-header-primary d-flex justify-content-between align-items-center" style="direction: rtl; text-align: right;">
                <h4 class="card-title">قـائـمـة الموظفين</h4>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#inputModal">إضافة موظف</button>
            </div>
    <div class="card-body">
      <div class="table-responsive ps">
        <table class="table tablesorter table-hover" id="">
          <thead class=" text-primary">
            <tr>
              <th>#</th>
              <th style="width: 200px";></th>
              <th> الأسم</th>
              <th style="width: 200px";></th>
              <th>الإيميل</th>
              <th>الترتيب</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql_all = mysqli_query($con, "SELECT * FROM `employees` LIMIT $limit OFFSET $offset") or die("query 2 incorrect.......");
            $count = 1;
            while ($show = mysqli_fetch_assoc($sql_all)) {
              echo '<tr style="height: 70px;">
                  <td >' . $show['id_employe'] . '</td>
                      </div></td>
                      <td style="width: 200px";></td>
                      <td >' . $show['name_employe'] . '</td>
                      <td style="width: 200px";></td>
                      <td >' . $show['email_employe'] . '</td>
                      <td>' . $show['stete'] . '</td>';
              echo '
              <td style="width: 300px";></td>
              <td>
              <div>
              <a type="button" class="btn btn-primary w-22 editEmploye-btn" data-toggle="modal" data-target="#editModal" 
              data-idemploye="' . $show['id_employe'] . '" 
              data-nameemploye="' . $show['name_employe'] . '" 
              data-emailemploye="' . $show['email_employe'] . '"
              data-stete="' . $show['stete'] . '"
              ><i class="fas fa-edit "></i></a>
              <a href="manage_employe.php?del=' . $show["id_employe"] . '" class="btn btn-danger  w-22" style="background: red;"><i class="fas fa-trash-alt "></i></a></td>
              </div>
              </tr>';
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
      echo '<li class="page-item ' . ($page == $b ? 'active' : '') . '"><a class="page-link" href="manageuser.php?page=' . $b . '">' . $b . '</a></li>';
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

<?php 

include "../../include/footer.php";

include "../../include/generateModal.php";

$inputModal = [
  ['id' => 'name_employe', 'label' => 'الإسم', 'name' => 'name_employe', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
  ['id' => 'email_employe', 'label' => 'الإيميل', 'name' => 'email_employe', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
  ['id' => 'password_employe', 'label' => 'كلمة المرور', 'name' => 'password_employe', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
  ['id' => 'stete', 'label' => 'حالة الموظف', 'name' => 'stete', 'type' => 'select', 'steta' => 'required', 'options' => ['موظف', 'أدمن'], 'stataInput' => '','steta' => ''],
];

generateModal('inputModal', 'inputModal', 'emlpoye_save', $inputModal);
$editModal = [
    ['id' => 'id_employe', 'label' => 'رقم الموظف', 'name' => 'id_employe', 'type' => 'text', 'stataInput' => 'true'],
    ['id' => 'name_employe', 'label' => 'الإسم', 'name' => 'name_employe', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
    ['id' => 'email_employe', 'label' => 'المحرر', 'name' => 'email_employe', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
    ['id' => 'password_employe', 'label' => 'كلمة المرور', 'name' => 'password_employe', 'type' => 'text', 'steta' => '', 'stataInput' => ''],
    ['id' => 'stete', 'label' => 'حالة الموظف', 'name' => 'stete', 'type' => 'select', 'steta' => 'required', 'options' => ['موظف', 'أدمن'], 'stataInput' => '','steta' => '',],
];

generateModal('editEmployeModal', 'editEmployeModal', 'emlpoye_update', $editModal);


?>
