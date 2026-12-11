<?php
use app\helpers\FlashHelper;

$map = ['success' => 'alert-success', 'error' => 'alert-danger', 'info' => 'alert-info'];
foreach (FlashHelper::pull() as $m): ?>
    <div class="alert <?= e($map[$m['type']] ?? 'alert-info') ?>" data-dismissible>
        <?= e($m['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endforeach; ?>