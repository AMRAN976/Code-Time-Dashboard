<script src="../../assets/js/core/popper.min.js"></script>
  <script src="../../assets/js/core/bootstrap.min.js"></script>
  <script src="../../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="../../assets/js/plugins/chartjs.min.js"></script>
  
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>


  <script>
     const labels = <?php echo $labels_json; ?>;
        const data = <?php echo $data_json; ?>;
    var ctx = document.getElementById("chart-bars").getContext("2d");

    new Chart(ctx, {
      type: "bar",
      data: {
        labels: labels,
        datasets: [{
          label: "Sales",
          tension: 0.4,
          borderWidth: 0,
          borderRadius: 4,
          borderSkipped: false,
          backgroundColor: "rgba(255, 255, 255, .8)",
          data: data,
          maxBarThickness: 6
        }, ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: 'rgba(255, 255, 255, .2)'
            },
            ticks: {
              suggestedMin: 0,
              suggestedMax: 500,
              beginAtZero: true,
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
              color: "#fff"
            },
          },
          x: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: 'rgba(255, 255, 255, .2)'
            },
            ticks: {
              display: true,
              color: '#f8f9fa',
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });


    var ctx2 = document.getElementById("chart-line").getContext("2d");
    const labels1 = <?php echo $labels_json1; ?>;
        const data1 = <?php echo $data_json1; ?>;


    new Chart(ctx2, {
      type: "line",
      data: {
        labels: labels1,
        datasets: [{
          label: "عدد الزيارات",
          tension: 0,
          borderWidth: 0,
          pointRadius: 5,
          pointBackgroundColor: "rgba(255, 255, 255, .8)",
          pointBorderColor: "transparent",
          borderColor: "rgba(255, 255, 255, .8)",
          borderColor: "rgba(255, 255, 255, .8)",
          borderWidth: 4,
          backgroundColor: "transparent",
          fill: true,
          data: data1,
          maxBarThickness: 6

        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: 'rgba(255, 255, 255, .2)'
            },
            ticks: {
              display: true,
              padding: 10,
              color: '#f8f9fa',
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
          x: {
            grid: {
              drawBorder: false,
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              color: '#f8f9fa',
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });

    var ctx3 = document.getElementById("chart-line-tasks").getContext("2d");
    const labels2 = <?php echo $labels_json1; ?>;
     const data2 = <?php echo $data_json1; ?>;
    new Chart(ctx3, {
      type: "line",
      data: {
        labels:  labels2,
        datasets: [{
          label: "Mobile apps",
          tension: 0,
          borderWidth: 0,
          pointRadius: 5,
          pointBackgroundColor: "rgba(255, 255, 255, .8)",
          pointBorderColor: "transparent",
          borderColor: "rgba(255, 255, 255, .8)",
          borderWidth: 4,
          backgroundColor: "transparent",
          fill: true,
          data: data2,
          maxBarThickness: 6

        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: 'rgba(255, 255, 255, .2)'
            },
            ticks: {
              display: true,
              padding: 10,
              color: '#f8f9fa',
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
          x: {
            grid: {
              drawBorder: false,
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              color: '#f8f9fa',
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });
  </script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../../assets/js/material-dashboard.min.js?v=3.0.4"></script>

 


<script>
    $(document).ready(function() {
        $('.edit-btn').click(function(e) {
            e.preventDefault();
            var languageId = $(this).data('id');
            var languageName = $(this).data('languagename');
            var languageEditor = $(this).data('editor');

            $('#languageID').val(languageId);
            $('#languageName').val(languageName);
            $('#languageEdtor').val(languageEditor);

            $('#editModal').modal('show');
        });

        $(".edit-Lesson").click(function() {
            var lessonId = $(this).data('id');
            var lessonTitle = $(this).data('lessontitle');
            var videoLink = $(this).data('videolink');
            var textContent = $(this).data('textcontent');

            $("#editLessonModal #Id").val(lessonId);
            $("#editLessonModal #lessontitle").val(lessonTitle);
            $("#editLessonModal #VideoLink").val(videoLink);
            $("#editLessonModal #TextContent").val(textContent);
        });

        $('.edit-lesson').click(function(e) {
            e.preventDefault();
            var LessonId = $(this).data('id');
            var LessonTitle = $(this).data('lessontitle');
            var TextContent = $(this).data('textcontent');
            var VideoLink = $(this).data('videolink');

            $('#lessonId').val(LessonId);
            $('#title').val(LessonTitle);
            $('#content').val(TextContent);
            $('#VideoLink').val(VideoLink);

            $('#editLessonModal').modal('show');
        });

        // إخفاء الرسالة بعد 20 ثانية (20000 ميلي ثانية)
        setTimeout(function() {
            $('.alert').alert('close');
        }, 7000);

        // تغيير نص العنصر المخصص للملف عند اختيار ملف جديد
        document.addEventListener('DOMContentLoaded', function() {
            var inputElements = document.querySelectorAll('.custom-file-input');
            inputElements.forEach(function(inputElement) {
                inputElement.addEventListener('change', function(event) {
                    var fileName = inputElement.files[0].name;
                    var labelElement = inputElement.nextElementSibling;
                    labelElement.textContent = fileName;
                });
            });
        });

        // سكربت لزر إضافة قسم جديد
        $('.categories-btn').click(function(e) {
            e.preventDefault();
            var languageId = $(this).data('id');
            $('#inputModal #language_id').val(languageId);
            $('#inputModal').modal('show');
        });

        // سكربت لزر تعديل قسم
        $('.editCategorie-btn').click(function(e) {
            e.preventDefault();
            var categoryId = $(this).data('id');
            var categoryName = $(this).data('name');
            var categoryContent = $(this).data('content');

            $('#editModal #CategoriesID').val(categoryId);
            $('#editModal #CategoriesName').val(categoryName);
            $('#editModal #CategoriesContent').val(categoryContent);

            $('#editModal').modal('show');
        });

        $('.ediatMassge-btn').click(function(e) {
            e.preventDefault();
            var massgeId = $(this).data('id');
            var massgeContent = $(this).data('content');
          
            $('#aeditModal #MassgeID').val(massgeId);
            $('#aeditModal #MassgeContent').val(massgeContent);
            $('#aeditModal').modal('show');
        });

        $('.ediatGroup-btn').click(function(e) {
            e.preventDefault();
            var groupId = $(this).data('groupid');
            var groupName = $(this).data('groupname');
            var groupImage = $(this).data('groupimage');
            $('#editGroupModal #groupId').val(groupId);
            $('#editGroupModal #groupName').val(groupName);
            $('#editGroupModal #groupImage').val(groupImage);
            $('#editGroupModal').modal('show');
        });
        $('.editEmploye-btn').click(function(e) {
            e.preventDefault();
            var id_employe = $(this).data('idemploye');
            var name_employe = $(this).data('nameemploye');
            var email_employe = $(this).data('emailemploye');
            var stete = $(this).data('stete');
            
            $('#editEmployeModal #id_employe').val(id_employe);
            $('#editEmployeModal #name_employe').val(name_employe);
            $('#editEmployeModal #email_employe').val(email_employe);
            $('#editEmployeModal #stete').val(stete);
           
            $('#editEmployeModal').modal('show');
        });
    });

    


    $('.lesson-sev').click(function(e) {
        e.preventDefault();
        var categoriesid = $(this).data('categoriesid');
        var categoriesname = $(this).data('categoriesname')
        $('#categoriesid').val(categoriesid);
        $('#categoriesname').val(categoriesname)
        $('#inputModal').modal('show');
    });
    // دالة لتوسيع أو طي الإجابات عند النقر على السؤال
    function toggleAnswers(element) {
    const answersList = element.querySelector('.answer-list');
    if (answersList.style.display === "none" || answersList.style.display === "") {
        answersList.style.display = "block";
    } else {
        answersList.style.display = "none";
    }
}
document.getElementById('addQuestion').addEventListener('click', function() {
        const questionsContainer = document.getElementById('questions-container');
        const newQuestionIndex = questionsContainer.children.length + 1; // تزايد العدد

        const questionBlock = document.createElement('div');
        questionBlock.classList.add('form-group', 'question-block');

        questionBlock.innerHTML = `
        <input type="hidden" name="quiz_id${newQuestionIndex}" value="000">
        <label for="question${newQuestionIndex}" class="form-label">السؤال ${newQuestionIndex} :</label>
        <input type="text" class="form-control" id="question00" name="question${newQuestionIndex}">
        <input type="text" class="form-control mt-2" name="answers${newQuestionIndex}[]" placeholder="الإجابة 1">
        <input type="text" class="form-control mt-2" name="answers${newQuestionIndex}[]" placeholder="الإجابة 2">
        <input type="text" class="form-control mt-2" name="answers${newQuestionIndex}[]" placeholder="الإجابة 3">
        <label for="correctIndex${newQuestionIndex}" class="form-label">رقم الإجابة الصحيحة</label>
        <input type="number" class="form-control" id="correctIndex${newQuestionIndex}" name="correctIndex${newQuestionIndex}" min="0" max="2" step="1">
    `;

        questionsContainer.appendChild(questionBlock);
    });
    function editGroup(groupId, groupName, groupImage) {
            // إعداد نموذج التعديل
            document.getElementById('editGroupId').value = groupId;
            document.getElementById('editGroupName').value = groupName;
            document.getElementById('editGroupImage').src = 'data:image/jpeg;base64,' + groupImage;
            document.getElementById('editGroupModal').style.display = 'block'; // عرض النموذج
        }

        function deleteGroup(groupId) {
            if (confirm('هل أنت متأكد أنك تريد حذف هذه المجموعة؟')) {
                // طلب حذف المجموعة
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'data_controller/chat/delete_group.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        alert('تم حذف المجموعة بنجاح.');
                        location.reload(); // إعادة تحميل الصفحة
                    }
                };
                xhr.send('groupId=' + groupId);
            }
        }
</script>