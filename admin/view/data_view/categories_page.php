
<?php
include "../../server/coon.php";
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../data_controller/catgrose/categories.php";

// استقبال رقم اللغة
if (isset($_GET['language_id'])) {
  $language_id = intval($_GET['language_id']);

  // عرض الأقسام
  echo "<div class='container-fluid' style='direction: rtl; text-align: right;'>
  <div class='col-md-14'>
  <div class='card'>";
  echo '<div class="card-header card-header-primary d-flex justify-content-between align-items-center">
  <h4 class="card-title">قائمة الأقسام</h4>
  <button type="button" class="btn btn-primary categories-btn" data-toggle="modal" data-target="#inputModal" data-id="' . $language_id . '">إضافة قسم جديد</button>
  </div>';
  echo "<div class='card-body'>";
  echo "<div class='row'>";

  $result = mysqli_query($con, "SELECT * FROM categories WHERE LanguageID =$language_id");

  while ($show = mysqli_fetch_assoc($result)) {
    echo '<div class="col-md-4 mb-4">
              <div class="card">
                  <a href="lectures_page.php?id=' . $show['CategoriesID'] . '&nama=' . $show['CategoriesName'] . '">
                      <div class="card-body">
                          <h5 class="card-title">' . $show['CategoriesName'] . '</h5>
                          <p class="card-text">' . $show['CategoriesContent'] . '</p>
                      </div>
                  </a>
                  <div class="card-footer d-flex justify-content-between">
                      <button type="button" 
                      class="btn btn-primary btn-lg editCategorie-btn w-60 ml-2"
                       data-toggle="modal" data-target="#editModal" 
                      data-id="' . $show['CategoriesID'] . '" 
                      data-name="' . $show['CategoriesName'] . '" 
                      data-content="' . $show['CategoriesContent'] . '">
                      <i class="fas fa-edit mr-2"></i> تعديل</button>
                      <a href="categories_page.php?del=' . $show['CategoriesID'] . '&language_id=' . $language_id . '" class="btn btn-danger btn-lg w-60">
                      <i class="fas fa-trash-alt mr-2"></i> حذف</a>
                  </div>
              </div>
          </div>
        ';}
echo "</div></div></div></div></div>";
} else {
  echo "لم يتم تحديد معرف اللغة.";
}


include "../../include/generateModal.php";

$fields = [
  ['id' => 'language_id', 'label' => 'رقم اللغة', 'name' => 'language_id', 'type' => 'text', 'stataInput' => 'true', 'steta' => '',],
  ['id' => 'CategoriesName', 'label' => 'اسم القسم', 'name' => 'CategoriesName', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
  ['id' => 'CategoriesContent', 'label' => 'محتوى القسم', 'name' => 'CategoriesContent', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
];

generateModal('inputModal', 'إضافة قسم جديد', 'Categories_save', $fields);

$editFields = [
  ['id' => 'CategoriesID', 'label' => 'رقم القسم', 'name' => 'CategoriesID', 'type' => 'text', 'stataInput' => 'true', 'steta' => 'required'],
  ['id' => 'CategoriesName', 'label' => 'اسم القسم', 'name' => 'CategoriesName', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
  ['id' => 'CategoriesContent', 'label' => 'محتوى القسم', 'name' => 'CategoriesContent', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
];

generateModal('editModal', 'تعديل القسم', 'Categories_update', $editFields);

include "../../include/footer.php";
?>
