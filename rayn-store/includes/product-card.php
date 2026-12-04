<?php
$productId = (int) $product['id'];
$label = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
$mainPhoto = 'assets/products/'.rawurlencode($product['image']);
$gallery = [
    ['src' => $mainPhoto, 'view' => '', 'label' => 'Основное фото'],
    ['src' => 'assets/products/item-'.$productId.'-2.webp', 'view' => 'closeup', 'label' => 'Крупный план'],
    ['src' => $mainPhoto, 'view' => 'detail-crop', 'label' => 'Детали изделия'],
];
if ($productId === 1) {
    $gallery[1] = ['src' => 'assets/products/sweatshirt.png', 'view' => '', 'label' => 'Худи спереди'];
}
?>
<section class="detail" data-id="<?= $productId ?>">
    <div class="thumbs" aria-label="Фото товара">
        <?php foreach ($gallery as $index => $shot): ?>
            <button type="button" class="<?= $shot['view'] ?>" data-thumb="<?= $shot['src'] ?>" data-view="<?= $shot['view'] ?>" aria-label="<?= $shot['label'] ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                <img alt="" src="<?= $shot['src'] ?>">
            </button>
        <?php endforeach ?>
    </div>
    <div class="detail-photo"><img class="main-shot" src="<?= $mainPhoto ?>" alt="<?= $label ?>"></div>
    <div class="detail-info">
        <h1><?= $label ?></h1>
        <p class="detail-price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</p>
        <fieldset class="detail-sizes">
            <legend>Размер:</legend>
            <div class="size-options">
                <?php foreach ($product['sizes'] as $index => $size): ?>
                    <label class="size-option">
                        <input type="radio" name="detail-size" value="<?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?>" <?= $index === 0 && count($product['sizes']) === 1 ? 'checked' : '' ?>>
                        <span><?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?></span>
                    </label>
                <?php endforeach ?>
            </div>
        </fieldset>
        <div class="detail-actions">
            <button class="purchase" type="button">Добавить в корзину</button>
            <button class="detail-favorite favorite-control" type="button" data-favorite="<?= $productId ?>" aria-pressed="false" aria-label="В избранное"><?= raynIcon('heart') ?></button>
        </div>
        <p class="detail-error" id="detail-error" role="status" hidden></p>
        <details><summary>Описание<?= raynIcon('chevron') ?></summary><p><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p></details>
        <details><summary>Доставка и оплата<?= raynIcon('chevron') ?></summary><p>Заказ сохраняется локально. Онлайн-оплата и доставка недоступны.</p></details>
        <details><summary>Уход за изделием<?= raynIcon('chevron') ?></summary><p>Следуйте инструкции на ярлыке.</p></details>
    </div>
</section>
