
<?php
include "../../server/coon.php";
include "../../include/sidebar.php";
include "../../include/nav.php";
include "../../data_controller/lesson/update_questions.php";
include "../../data_controller/lesson/update_data.php";

function getYouTubeEmbedUrl($url)
{
    preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $url, $matches);
    return isset($matches[1]) ? 'https://www.youtube.com/embed/' . $matches[1] : '';
}

$lessonId = $_GET["id"] ?? 1;
$result = mysqli_query($con, "SELECT * FROM lessons WHERE LessonID = $lessonId");

if ($show = mysqli_fetch_assoc($result)) {
    $video_url = getYouTubeEmbedUrl($show['VideoLink']);
?>

    <div class="container-fluid">
        <div class="col-md-14">
            <div class="card">
                <div class="card-header card-header-primary d-flex justify-content-between align-items-center" style="direction: rtl; text-align: right;">
                    <h4 class="card-title"><?= htmlspecialchars($show['LessonTitle']) ?></h4>
                    <div>
                        <button type="button" class="btn btn-primary edit-Lesson" data-toggle="modal" data-target="#editLessonModal" data-id="<?= htmlspecialchars($show['LessonID']) ?>" data-lessontitle="<?= htmlspecialchars($show['LessonTitle']) ?>" data-videolink="<?= htmlspecialchars($show['VideoLink']) ?>" data-textcontent="<?= htmlspecialchars($show['TextContent']) ?>">تعديل بيانات الدرس</button>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editquizzesModal">تعديل الأسئلة</button>
                    </div>
                </div>
                <div class="lesson-container">
                    <h2>المحتوى المرئي :</h2>
                    <div class="video-wrapper">
                        <div class="loader" id="loader">
                           
                        </div>
                        <?php if (empty($video_url)) { ?>
                            <p>Invalid Video URL</p>
                        <?php } else { ?>
                            <iframe id="" src="<?= $video_url ?>" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        <?php } ?>
                    </div>
                    <h2>المحتوى النصي :</h2>
                    <div class="content-box">
                        <?= nl2br(htmlspecialchars($show['TextContent'])) ?>
                    </div>
                    <div class="questions-section">
                        <h2>الأسئلة</h2>
                        <?php
                        $p = mysqli_query($con, "SELECT * FROM quizzes WHERE LessonID = $lessonId ");
                        $counter = 0;
                        while ($lessons = mysqli_fetch_assoc($p)) {
                            $options = json_decode($lessons["options"]);
                        ?>
                            <div class="question-card" onclick="toggleAnswers(this)">
                                <p style="font-weight: 900;"><?= $counter + 1 ?> : <?= htmlspecialchars($lessons["text"]) ?></p>
                                <ul class="answer-list" style="display: none;">
                                    <?php foreach ($options as $index => $answer) {
                                        $isCorrect = ($index == $lessons['correctIndex']);
                                        $textColor = $isCorrect ? 'blue' : 'black';
                                        echo '<li style="color: ' . $textColor . '">' . htmlspecialchars($answer) . '</li>';
                                    } ?>
                                </ul>
                            </div>
                        <?php
                            $counter++;
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
}
include "../../include/generateModal.php";

$editModal = [
    ['id' => 'Id', 'label' => 'رقم المحاضرة', 'name' => 'Id', 'type' => 'text', 'stataInput' => 'true', 'steta' => 'required'],
    ['id' => 'lessontitle', 'label' => 'عنوان الدرس', 'name' => 'lessontitle', 'type' => 'text', 'stataInput' => '', 'steta' => 'required'],
    ['id' => 'VideoLink', 'label' => 'رابط المحتوى المرئي', 'name' => 'VideoLink', 'type' => 'text', 'stataInput' => '', 'steta' => 'required'],
    ['id' => 'TextContent', 'label' => 'المحتوى المرئي', 'name' => 'TextContent', 'type' => 'textarea', 'stataInput' => '', 'steta' => 'required'],
];

generateModal('editLessonModal', 'editLessonModal', 'LessonDataEdit', $editModal);

?>



<?php
include "../../include/modal_questions.php";
include "../../include/footer.php";
?>



