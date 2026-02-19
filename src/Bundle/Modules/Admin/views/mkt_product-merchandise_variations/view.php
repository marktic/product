<?php

?>

<?= $this->Flash()->render($this->controller); ?>

<div class="d-grid gap-5">
    <div class="row">
        <div class="col-12">
            <?= $this->load('modules/panels/item-details'); ?>
        </div>
        <div class="col-12">
            <?= $this->load('modules/panels/item-stock'); ?>
        </div>
    </div>
</div>
