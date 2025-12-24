
<div class="modal fade" id="inputModal" tabindex="-1" role="dialog" aria-labelledby="inputModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inputModalLabel">إضافة درس جديد</h5>
                <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <input type="hidden" id="categoriesname" name="categoriesname">
                        <input type="hidden" id="categoriesid" name="categoriesid">

                        <label for="lessontitle" class="form-label">العنوان</label>
                        <input type="text" class="form-control" id="lessontitle" name="lessontitle" required>

                        <label for="VideoLink" class="form-label">المحتوى المشاهد</label>
                        <input type="text" class="form-control" id="VideoLink" name="VideoLink" required>

                        <label for="TextContent" class="form-label">المحتوى النصي</label>
                        <textarea class="form-control" id="TextContent" name="TextContent" rows="5" required></textarea>
                    </div>
                    <div id="questions-container">
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                            <div class="form-group question-block">
                                <label for="question<?php echo $i; ?>" class="form-label">السؤال <?php echo $i; ?> :</label>
                                <input type="text" class="form-control" id="question<?php echo $i; ?>" name="question<?php echo $i; ?>">

                                <?php for ($o = 0; $o < 3; $o++) { ?>
                                    <input type="text" class="form-control mt-2" name="answers<?php echo $i; ?>[]" placeholder="الإجابة <?php echo $o + 1; ?>">
                                <?php } ?>

                                <label for="correctIndex<?php echo $i; ?>" class="form-label">رقم الإجابة الصحيحة</label>
                                <input type="number" class="form-control" id="correctIndex<?php echo $i; ?>" name="correctIndex<?php echo $i; ?>" min="0" max="2" step="1" lang="en">
                            </div>
                        <?php } ?>
                    </div>
                    <button type="button" id="addQuestion" class="btn btn-success">إضافة سؤال آخر</button>
                    <button type="submit" id="Lesson_sev" name="Lesson_sev" class="btn btn-primary mt-3">إضافة</button>
                </form>
            </div>
        </div>
    </div>
</div>