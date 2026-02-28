<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">Pages</div>
                        <div class="h1 mb-3">
                            <?php
                            $countPages = $pdo->query('SELECT COUNT(*) AS total FROM pages')->fetch();
                            echo (int)$countPages['total'];
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">Posts</div>
                        <div class="h1 mb-3">
                            <?php
                            $countPosts = $pdo->query('SELECT COUNT(*) AS total FROM posts')->fetch();
                            echo (int)$countPosts['total'];
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">Cards</div>
                        <div class="h1 mb-3">
                            <?php
                            $countCards = $pdo->query('SELECT COUNT(*) AS total FROM cards')->fetch();
                            echo (int)$countCards['total'];
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">Media</div>
                        <div class="h1 mb-3">
                            <?php
                            $countMedia = $pdo->query('SELECT COUNT(*) AS total FROM media')->fetch();
                            echo (int)$countMedia['total'];
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include __DIR__ . '/../layouts/admin_footer.php';

