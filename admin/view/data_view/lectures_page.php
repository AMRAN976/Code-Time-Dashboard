<?php
include "../../server/coon.php";
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../data_controller/lesson/new_lessons.php";

$CategoriesId = $_GET["id"] ?? 1;
$CategoriesNama = $_GET["nama"] ?? 1;

?>


<div class="col-md-14">
    <div class="card " style="direction: rtl; text-align: right;">
        <div class="card-header card-header-primary d-flex justify-content-between align-items-center">
            <h4 class="card-title"><?= htmlspecialchars($CategoriesNama) ?></h4>
            <button type="button"
                class="btn btn-primary lesson-sev"
                data-toggle="modal"
                data-target="#inputModal"
                data-categoriesid="<?= htmlspecialchars($CategoriesId) ?>"
                data-categoriesname="<?= htmlspecialchars($CategoriesNama) ?>">إضافة درس</button>
        </div>
        <div class="card-body">
            <div class="table-responsive ps">
                <table class="table tablesorter table-hover" id="">
                    <thead class=" text-primary">
                        <tr>
                            <th>#</th>
                            <th></th>
                            <th>العنوان</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        if (isset($_GET['del'])) {
                            $sql_d = mysqli_query($con, "DELETE FROM lessons WHERE LessonID = '" . $_GET['del'] . "'");
                        }

                        $result = mysqli_query($con, "SELECT * FROM lessons WHERE CategoriesID = $CategoriesId");


                        while ($lesson = mysqli_fetch_assoc($result)) {
                            echo '
                         <tr style="height: 60px;">
                        <td><span class="card-title">' . $lesson["LessonID"] . '</span></td>
                        <td style="width: 400px";></td>
                        <td><span class="card-title"style="direction: rtl; text-align: right;">' . $lesson["LessonTitle"] . '</span></td>
                        <td style="width: 500px";></td>
                        <td><div><a href="lecture_content_page.php?id=' . $lesson["LessonID"] . '" class="btn btn-primary   w-45 ml-2">عرض التفاصيل</a>
                        <a href="lectures_page.php?del=' . $lesson["LessonID"] . '" class="btn btn-danger  w-45" style="background: red;"><i class="fas fa-trash-alt mr-2"></i>  حذف الدرس</a></td>
                        </div></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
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


<?php
include "../../window/window_lectures.php";
include "../../include/footer.php";

?>