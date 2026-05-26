<?php

require BASE_PATH . '/view/layout/header.php';
require BASE_PATH . '/view/ItemView.php';

/*
|--------------------------------------------------------------------------
| SAFE DEFAULT VALUES
|--------------------------------------------------------------------------
*/

$pageTitle = $pageTitle ?? 'Catalog';
$search    = $search ?? '';
$section   = $section ?? '';
$catalog   = $catalog ?? [];

?>

<div class="section catalog page">

    <div class="wrapper">

        <h1>

            <?php if (!empty($search)): ?>

                Search results for
                "<?= htmlspecialchars($search) ?>"

                <?php if (!empty($section)): ?>

                    in <?= htmlspecialchars(ucfirst($section)) ?>

                <?php endif; ?>

            <?php else: ?>

                <?php if (!empty($section)): ?>

                    <a href="<?= BASE_URL ?>/Public/index.php?page=catalog">
                        Full Catalog
                    </a>

                    &gt;

                <?php endif; ?>

                <?= htmlspecialchars($pageTitle) ?>

            <?php endif; ?>

        </h1>

        <!-- EMPTY RESULT -->
        <?php if (empty($catalog)): ?>

            <p>No items were found matching that search term.</p>

            <p>

                Search again or

                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog">

                    Browse the Full Catalog

                </a>

            </p>

        <?php else: ?>

            <!-- PAGINATION TOP -->
            <?php require BASE_PATH . '/view/partials/pagination.php'; ?>

            <!-- CATALOG -->
            <ul class="catalog">

                <?php foreach ($catalog as $item): ?>

                    <?= ItemView::render($item); ?>

                <?php endforeach; ?>

            </ul>

            <!-- PAGINATION BOTTOM -->
            <?php require BASE_PATH . '/view/partials/pagination.php'; ?>

        <?php endif; ?>

    </div>

</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>