<?php
/**
 * auth/sample_code.php — SDK Downloads
 */
$page_title = 'SDK Downloads';
include "header.php";

$sdks = [
    ['name'=>'Android SDK','desc'=>'Integrate UPI Gateway into your Android apps','file'=>'android.zip','icon'=>'fa-android','color'=>'#3ddc84'],
    ['name'=>'PHP SDK','desc'=>'Server-side integration for PHP applications','file'=>'php.zip','icon'=>'fa-php','color'=>'#777bb4'],
    ['name'=>'Java SDK','desc'=>'For Java-based backend applications','file'=>'java.zip','icon'=>'fa-java','color'=>'#ed8b00'],
    ['name'=>'Python SDK','desc'=>'Python package for rapid integration','file'=>'python.zip','icon'=>'fa-python','color'=>'#3776ab'],
    ['name'=>'C# SDK','desc'=>'.NET framework integration library','file'=>'csharp.zip','icon'=>'fa-microsoft','color'=>'#a179dc'],
    ['name'=>'Ruby SDK','desc'=>'Ruby gem for Rails applications','file'=>'ruby.zip','icon'=>'fa-gem','color'=>'#cc342d'],
];
?>

<div class="dash-page-heading">
  <h1><i class="fa-solid fa-download"></i> SDK Downloads</h1>
  <p class="text-muted">Download our SDKs to integrate UPI Gateway into your applications</p>
</div>

<div class="row g-4">
  <?php foreach ($sdks as $sdk): ?>
  <div class="col-lg-4 col-md-6">
    <div class="dash-card text-center">
      <div class="dash-card-body">
        <i class="fa-brands <?= $sdk['icon'] ?>" style="font-size:2.5rem;color:<?= $sdk['color'] ?>;margin-bottom:12px"></i>
        <h4><?= $sdk['name'] ?></h4>
        <p class="text-muted" style="font-size:.85rem"><?= $sdk['desc'] ?></p>
        <a href="sdk/<?= $sdk['file'] ?>" class="btn-primary-p" style="width:100%"><i class="fa-solid fa-download"></i> Download</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php layout_bottom(); ?>
