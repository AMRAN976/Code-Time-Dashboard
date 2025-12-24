<?php
function generateModal($modalId, $modalLabel, $buttonName, $fields) {
    echo '
    <div class="modal fade" id="' . $modalId . '" tabindex="-1" role="dialog" aria-labelledby="' . $modalLabel . '" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header d-flex justify-content-between">
        <h5 class="modal-title" id="' . $modalLabel . '">إدخال البيانات</h5>
        <button type="button" class="close ml-1" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    
            <div class="modal-body">
                <form action="" method="post" enctype="multipart/form-data">';
    
    foreach ($fields as $field) {
        if($field['stataInput'] == 'true') {
        echo '<div class="form-group" style="display: none;">';
        }else{
            echo '<div class="form-group" >';
        }
        if($field['stataInput'] != 'true') {
            echo '<label  for="' . $field['id'] . '">' . $field['label'] . '</label>';
        }else{
            echo'<p></p>';
        }
                
        if ($field['type'] == 'textarea') {
            echo '<textarea class="form-control" id="' . $field['id'] . '" name="' . $field['name'] . '" rows="3" required></textarea>';
        } else if ($field['type'] == 'text') {
            if ($field['stataInput'] == 'true') {
                echo '<input style="display: none;" type="hidden" id="' . $field['id'] . '" name="' . $field['name'] . '">';
            } else {
                echo '<input type="' . $field['type'] . '" class="form-control" id="' . $field['id'] . '" name="' . $field['name'] . '" '. $field['steta'].'>';
            }
        } else if ($field['type'] == 'select') {
            echo '<select class="form-control" id="' . $field['id'] . '" name="' . $field['name'] . '" ' . $field['steta'] . '>';
            foreach ($field['options'] as $option) {
                echo '<option value="' . $option . '">' . $option . '</option>';
            }
            echo '</select>';
        } else {
            echo '<div class="custom-file">
            <input type="file" class="custom-file-input" id="'. $field['id'] .'" name="'. $field['name'] .'"  '. $field['steta'].' >
            <label class="custom-file-label text-center" for="image">اختر ملف</label>
        </div>';
        }
        echo '</div>';
    }
    
    echo '<button type="submit" id="'.$buttonName.'" name="'.$buttonName.'" class="btn btn-success">إرسال</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                </form>
            </div>
        </div>
    </div>
</div>';
}
?>

