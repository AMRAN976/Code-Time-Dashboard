<?php
include "../../server/coon.php";
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../data_controller\language\language.php";
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 8;
$offset = ($page - 1) * $limit;
?>
<div class="container-fluid">
    <div class="col-md-14">
        <div class="card">
            <div class="card-header card-header-primary d-flex justify-content-between align-items-center" style="direction: rtl; text-align: right;">
                <h4 class="card-title">قـائـمـة الـلـغـات</h4>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#inputModal">إضافة لغة</button>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    if (isset($_GET['del'])) {
                        $sql_d = mysqli_query($con, "DELETE FROM language WHERE LanguageID = '" . $_GET['del'] . "'");
                    }

                    $result = mysqli_query($con, "SELECT * FROM language LIMIT $limit OFFSET $offset") or die("Query failed.");

                    while ($show = mysqli_fetch_assoc($result)) {
                        echo '
                        <div class="col-md-4 col-lg-3 mb-4 d-flex align-items-stretch">
                        <a href="categories_page.php?language_id=' . $show['LanguageID'] . '">
                        <div class="card card-hover shadow-lg border-0 w-200 text-center" style="cursor: pointer;">
                            <div class="card-img-container" style="height: 250px; overflow: hidden;">
                                <img src="data:image/jpeg;base64,' . $show['language_imeg'] . '" class="card-img-top w-100" alt="' . $show['LanguageName'] . '" style="object-fit:contain; height: 100%;">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title font-weight-bold text-primary">' . $show['LanguageName'] . '</h5>
                                <span class="text-dark">' . $show['LanguageEdtor'] . '</span>
                                <p></p>
                                <div class="mt-auto">
                                    <a type="button" class="btn btn-warning btn-sm mx-2 edit-btn" data-toggle="modal" data-target="#editModal" 
                                            data-id="' . $show['LanguageID'] . '" 
                                            data-languagename="' . $show['LanguageName'] . '" 
                                            data-editor="' . $show['LanguageEdtor'] . '">تعديل</a>
                                    <a href="language_page.php?del=' . $show['LanguageID'] . '" class="btn btn-danger btn-sm mx-2">حذف</a>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>';
                    }
                    ?>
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
                $paging = mysqli_query($con, "SELECT LanguageID FROM language");
                $count = mysqli_num_rows($paging);
                $a = ceil($count / $limit);

                for ($b = 1; $b <= $a; $b++) {
                    echo '<li class="page-item ' . ($page == $b ? 'active' : '') . '"><a class="page-link" href="language_page.php?page=' . $b . '">' . $b . '</a></li>';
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

include "../../include/generateModal.php";
$inputModal = [
    ['id' => 'LanguageName', 'label' => 'رقم اللغة', 'name' => 'LanguageName', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
    ['id' => 'LanguageImage', 'label' => 'المحرر', 'name' => 'LanguageImage', 'type' => 'file', 'steta' => 'required', 'stataInput' => ''],
    ['id' => 'LanguageEdtor', 'label' => 'اسم اللغة', 'name' => 'LanguageEdtor', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
];


generateModal('inputModal', 'inputModal', 'Language_save', $inputModal);
$editModal = [
    ['id' => 'languageID', 'label' => 'رقم اللغة', 'name' => 'languageID', 'type' => 'text', 'stataInput' => 'true', 'steta' => ''],
    ['id' => 'languageName', 'label' => 'اسم اللغة', 'name' => 'languageName', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
    ['id' => 'languageImage', 'label' => 'الصورة', 'name' => 'languageImage', 'type' => 'file', 'steta' => '', 'stataInput' => ''],
    ['id' => 'languageEdtor', 'label' => 'المحرر', 'name' => 'languageEdtor', 'type' => 'text', 'steta' => 'required', 'stataInput' => ''],
];

generateModal('editModal', 'editModal', 'Language_update', $editModal);

include "../../include/footer.php";
?>