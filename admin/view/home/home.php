<?php
require "../../include/sidebar.php";
require "../../include/nav.php";
require "../../server/coon.php";
require "../../data_controller/home/home.php";

?>
<!-- End Navbar -->


<div class="container-fluid">
  <div class="panel-body">
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                <i class="fa fa-users"></i> <!-- أيقونة تمثل البرمجة بشكل عام -->
              </div>
              <div class="text-end pt-1 mt-2 ml-2">
                <p class="text-sm mb-0 text-capitalize">عدد المستخدمين</p>
                <h4 class="mb-0"><?= $users ?></h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0">عدد المستخدمين للتطبيق</p>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                <i class="fa fa-code"></i>
              </div>
              <div class="text-end pt-1 mt-2 ml-2">
                <p class="text-sm mb-0 text-capitalize">عدد اللغات</p>
                <h4 class="mb-0"><?= $dd ?></h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0">اللغات المتوفرة حاليا</p>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-sm-6">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                <i class="fa fa-calendar-alt"></i>
              </div>
              <div class="text-end pt-1 mt-2 ml-2">
                <p class="text-sm mb-0 text-capitalize">أيام العمل</p>
                <h4 class="mb-0"><?= $date ?></h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0">أيام العمل للتطبيق</p>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4" style="direction: rtl; text-align: right;">
        <div class="col-lg-6 col-md-6 mt-4 mb-4">
          <div class="card z-index-2 ">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
              <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                <div class="chart">
                  <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                </div>
              </div>
            </div>
            <div class="card-body">
              <h6 class="mb-0 ">اللغات الأكثر شعبية</h6>
              <p class="text-sm ">اللغات المختارة من قبل المستخدمين</p>
              <hr class="dark horizontal">
              
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 mt-4 mb-4">
          <div class="card z-index-2  ">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
              <div class="bg-gradient-success shadow-success border-radius-lg py-3 pe-1">
                <div class="chart">
                  <canvas id="chart-line" class="chart-canvas" height="170"></canvas>
                </div>
              </div>
            </div>
            <div class="card-body">
              <h6 class="mb-0 "> معدل الزيارات </h6>
              <p class="text-sm ">معدل الزيارات الشهرية للتطبيق. </p>
              <hr class="dark horizontal">
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
</main>
<?php

require "../../include/footer.php";
?>



</body>