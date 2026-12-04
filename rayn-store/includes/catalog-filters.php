<form class="catalog-filters" id="catalog-filters" aria-label="Фильтры каталога">
    <details open>
        <summary>Категория<?= raynIcon('chevron') ?></summary>
        <div class="filter-categories">
            <?php foreach (['all' => 'Все товары', 'hoodies' => 'Худи', 'sweatshirts' => 'Свитшоты', 'shirts' => 'Футболки', 'pants' => 'Брюки', 'outerwear' => 'Верхняя одежда', 'accessories' => 'Аксессуары'] as $value => $label): ?>
                <label><input type="radio" name="category" value="<?= $value ?>" <?= $value === 'all' ? 'checked' : '' ?>><?= $label ?></label>
            <?php endforeach ?>
        </div>
    </details>
    <details open>
        <summary>Размер<?= raynIcon('chevron') ?></summary>
        <div class="filter-sizes">
            <?php foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size): ?>
                <label><input type="checkbox" name="size" value="<?= $size ?>"><span><?= $size ?></span></label>
            <?php endforeach ?>
        </div>
    </details>
    <details open>
        <summary>Цвет<?= raynIcon('chevron') ?></summary>
        <div class="filter-colors">
            <?php foreach (['black' => 'Чёрный', 'ivory' => 'Светлый', 'gray' => 'Серый', 'charcoal' => 'Тёмно-серый'] as $value => $label): ?>
                <label class="filter-swatch filter-swatch-<?= $value ?>"><input type="checkbox" name="color" value="<?= $value ?>" aria-label="<?= $label ?>"><span title="<?= $label ?>"></span></label>
            <?php endforeach ?>
        </div>
    </details>
    <details open>
        <summary>Цена<?= raynIcon('chevron') ?></summary>
        <output class="filter-price-label" for="catalog-price-min catalog-price-max"></output>
        <div class="filter-price">
            <input id="catalog-price-min" name="min" type="range" min="2000" max="15000" value="2000" step="100" aria-label="Минимальная цена">
            <input id="catalog-price-max" name="max" type="range" min="2000" max="15000" value="15000" step="100" aria-label="Максимальная цена">
        </div>
    </details>
    <div class="filter-actions">
        <button type="submit">Применить</button>
        <button type="reset">Сбросить</button>
    </div>
</form>
