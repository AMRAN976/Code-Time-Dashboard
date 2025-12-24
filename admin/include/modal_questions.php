<div class="modal fade" id="editquizzesModal" tabindex="-1" role="dialog" aria-labelledby="editquizzesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editquizzesModalLabel">تعديل بيانات الدرس</h5>
                <button type="button" class="close m-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="post">
                    <input type="hidden" name="lessonId" value="<?php echo $lessonId; ?>">
                    <div id="questions-container">
                        <?php
                        $p = mysqli_query($con, "SELECT * FROM quizzes WHERE LessonID = $lessonId");
                        $counter = 0;
                        while ($quizzes = mysqli_fetch_assoc($p)) {
                            $options = json_decode($quizzes["options"]);
                        ?>
                            <input type="hidden" name="quiz_id<?php echo $counter; ?>" value="<?php echo $quizzes['QuizzesID']; ?>">
                            <div class="form-group question-block">
                                <label for="question<?php echo $counter; ?>">السؤال <?php echo $counter + 1; ?></label>
                                <input type="text" class="form-control" id="question<?php echo $counter; ?>" name="question<?php echo $counter; ?>" value="<?php echo htmlspecialchars($quizzes['text']); ?>">
                                <label for="answers<?php echo $counter; ?>">الإجابات</label>
                                <?php foreach ($options as $index => $answer) { ?>
                                    <input type="text" class="form-control mt-2" name="answers<?php echo $counter; ?>[]" value="<?= htmlspecialchars($answer) ?>">
                                <?php } ?>
                                <label for="correctIndex<?php echo $counter; ?>">رقم الإجابة الصحيحة</label>
                                <input type="number" class="form-control" id="correctIndex<?php echo $counter; ?>" name="correctIndex<?php echo $counter; ?>" value="<?php echo $quizzes['correctIndex']; ?>">
                            </div>
                        <?php
                            $counter++;
                        }
                        ?>
                    </div>
                    <button type="button" id="addQuestion" class="btn btn-success">إضافة سؤال آخر</button>
                    <button type="submit" id="Lesson_edit" name="Lesson_edit" class="btn btn-success">تعديل</button>
                </form>
            </div>
        </div>
    </div>
</div>
