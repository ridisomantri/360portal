<?php

require __DIR__ . '/auth.php';
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$defaultFeaturedEnabled = 1;
$hasFeaturedEnabled = false;
try {
    $hasFeaturedEnabled = (bool)$pdo->query("SHOW COLUMNS FROM pages LIKE 'featured_image_enabled'")->fetch(PDO::FETCH_ASSOC);
    if (!$hasFeaturedEnabled) {
        $pdo->exec("ALTER TABLE pages ADD COLUMN featured_image_enabled TINYINT(1) NOT NULL DEFAULT 1 AFTER featured_image");
        $hasFeaturedEnabled = (bool)$pdo->query("SHOW COLUMNS FROM pages LIKE 'featured_image_enabled'")->fetch(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    $hasFeaturedEnabled = false;
}

$page = [
    'title' => '',
    'slug' => '',
    'content' => '',
    'featured_image' => '',
    'featured_image_enabled' => $defaultFeaturedEnabled,
    'status' => 'draft',
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM pages WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($data) {
        $page = $data;
        if (!isset($page['featured_image_enabled'])) {
            $page['featured_image_enabled'] = $defaultFeaturedEnabled;
        }
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $slug = isset($_POST['slug']) ? trim($_POST['slug']) : '';
    $content = isset($_POST['content']) ? $_POST['content'] : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'draft';
    $featuredImageEnabled = isset($_POST['featured_image_enabled']) ? 1 : 0;

    $featuredImage = $page['featured_image'];

    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['featured_image']['tmp_name'];
        $fileName = $_FILES['featured_image']['name'];
        $fileType = mime_content_type($fileTmp);

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($fileType, $allowedTypes, true)) {
            $error = 'Tipe file gambar tidak diperbolehkan';
        } else {
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $newName = 'page_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $dest = $uploadDir . $newName;
            if (move_uploaded_file($fileTmp, $dest)) {
                $featuredImage = $newName;
            } else {
                $error = 'Gagal meng-upload gambar';
            }
        }
    }

    if (!$error) {
        if ($id) {
            $sql = 'UPDATE pages SET title = :title, slug = :slug, content = :content, featured_image = :featured_image';
            if ($hasFeaturedEnabled) {
                $sql .= ', featured_image_enabled = :featured_image_enabled';
            }
            $sql .= ', status = :status WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $params = [
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'featured_image' => $featuredImage,
                'status' => $status,
                'id' => $id,
            ];
            if ($hasFeaturedEnabled) {
                $params['featured_image_enabled'] = $featuredImageEnabled;
            }
            $stmt->execute($params);
        } else {
            $columns = ['title', 'slug', 'content', 'featured_image'];
            $values = [':title', ':slug', ':content', ':featured_image'];
            $params = [
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'featured_image' => $featuredImage,
                'status' => $status,
            ];
            if ($hasFeaturedEnabled) {
                $columns[] = 'featured_image_enabled';
                $values[] = ':featured_image_enabled';
                $params['featured_image_enabled'] = $featuredImageEnabled;
            }
            $columns[] = 'status';
            $columns[] = 'created_at';
            $values[] = ':status';
            $values[] = 'NOW()';

            $stmt = $pdo->prepare('INSERT INTO pages (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ')');
            $stmt->execute($params);
        }

        header('Location: ' . url('admin/pages.php'));
        exit;
    }
}

include __DIR__ . '/../layouts/admin_header.php';
include __DIR__ . '/../layouts/admin_sidebar.php';

?>
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title"><?php echo $id ? 'Edit Page' : 'Tambah Page'; ?></h2>
                </div>
            </div>
        </div>
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                        <form method="post" enctype="multipart/form-data" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slug</label>
                                <input type="text" name="slug" class="form-control" required value="<?php echo htmlspecialchars($page['slug'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Content</label>
                                <textarea id="content" name="content" class="form-control" rows="10"><?php echo str_replace('</textarea', '&lt;/textarea', $page['content']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Featured Image</label>
                                <label class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="featured_image_enabled" value="1" <?php echo ((int)($page['featured_image_enabled'] ?? $defaultFeaturedEnabled) === 1) ? 'checked' : ''; ?>>
                                    <span class="form-check-label">Aktifkan featured image</span>
                                </label>
                                <input type="file" name="featured_image" class="form-control">
                                <?php if (!empty($page['featured_image'])): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo htmlspecialchars(url('uploads/' . $page['featured_image']), ENT_QUOTES, 'UTF-8'); ?>" alt="" style="max-width: 200px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?php echo $page['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo $page['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                                </select>
                            </div>
                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="<?php echo htmlspecialchars(url('admin/pages.php'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    const PORTAL_CAROUSEL_UPLOAD_URL = <?php echo json_encode(url('admin/carousel_upload.php')); ?>;

    const portalUploadCarouselFile = async (file) => {
        const formData = new FormData();
        formData.append('file', file);
        const response = await fetch(PORTAL_CAROUSEL_UPLOAD_URL, { method: 'POST', body: formData, credentials: 'same-origin' });
        if (response.redirected && /\/login\.php(\?|$)/.test(response.url)) {
            throw new Error('Sesi login habis, silakan login ulang');
        }

        const data = await response.json().catch(async () => {
            const text = await response.text().catch(() => '');
            throw new Error(text ? ('Respons tidak valid: ' + text.slice(0, 120)) : 'Respons tidak valid');
        });

        if (!response.ok || !data || !data.ok || !data.url) {
            const message = data && data.message ? data.message : 'Gagal upload';
            throw new Error(message);
        }
        return data.url;
    };

    CKEDITOR.dialog.add('portalCarouselDialog', function (editor) {
        const dialogId = 'portal-carousel-dialog-' + editor.name;
        const render = () => {
            const slides = Array.from({ length: 5 }, (_, idx) => {
                const i = idx + 1;
                return (
                    '<div class="pc-row" data-idx="' + i + '" style="margin-bottom:10px;">' +
                        '<div style="font-weight:600;margin-bottom:6px;">Slide ' + i + '</div>' +
                        '<input class="pc-file" type="file" accept="image/*" style="display:block;margin-bottom:6px;">' +
                        '<input class="pc-url" type="text" placeholder="URL gambar (opsional)" style="width:100%;box-sizing:border-box;margin-bottom:6px;">' +
                        '<button class="pc-clear" type="button">Clear</button>' +
                        '<div class="pc-status" style="margin-top:6px;font-size:12px;color:#6b7280;"></div>' +
                        '<div class="pc-preview" style="margin-top:6px;"></div>' +
                    '</div>'
                );
            }).join('');

            return (
                '<div id="' + dialogId + '">' +
                    slides +
                    '<hr style="margin:12px 0;">' +
                    '<label style="display:block;margin-bottom:8px;"><input class="pc-autoplay" type="checkbox"> Autoplay</label>' +
                    '<label style="display:block;">Interval (ms) <input class="pc-interval" type="number" min="1500" step="500" value="4000" style="width:120px;"></label>' +
                '</div>'
            );
        };

        const getRoot = (dialog) => {
            const container = dialog.getElement();
            return container ? container.$.querySelector('#' + dialogId) : null;
        };

        const setPreview = (row, url) => {
            const preview = row.querySelector('.pc-preview');
            if (!preview) return;
            preview.innerHTML = '';
            if (!url) return;
            const img = document.createElement('img');
            img.src = url;
            img.alt = '';
            img.style.maxWidth = '220px';
            img.style.borderRadius = '8px';
            img.style.display = 'block';
            preview.appendChild(img);
        };

        const setStatus = (row, text) => {
            const el = row.querySelector('.pc-status');
            if (!el) return;
            el.textContent = text || '';
        };

        const loadFromElement = (dialog, carouselEl) => {
            const root = getRoot(dialog);
            if (!root) return;

            const urls = [];
            if (carouselEl) {
                const imgNodes = carouselEl.find('img');
                for (let i = 0; i < imgNodes.count(); i += 1) {
                    const imgEl = imgNodes.getItem(i);
                    const src = imgEl ? imgEl.getAttribute('src') : '';
                    if (src) {
                        urls.push(src);
                    }
                }
            }

            root.querySelectorAll('.pc-row').forEach((row, idx) => {
                const urlInput = row.querySelector('.pc-url');
                const url = urls[idx] || '';
                if (urlInput) {
                    urlInput.value = url;
                }
                setStatus(row, url ? 'Sudah terpasang' : '');
                setPreview(row, url);
            });

            const autoplay = root.querySelector('.pc-autoplay');
            const interval = root.querySelector('.pc-interval');

            const autoplayVal = carouselEl ? String(carouselEl.getAttribute('data-autoplay') || '').toLowerCase() === 'true' : false;
            const intervalVal = carouselEl ? parseInt(carouselEl.getAttribute('data-interval') || '4000', 10) : 4000;

            if (autoplay) autoplay.checked = autoplayVal;
            if (interval) interval.value = String(Math.max(1500, intervalVal || 4000));
        };

        const bindEvents = (dialog) => {
            const root = getRoot(dialog);
            if (!root) return;

            root.querySelectorAll('.pc-row').forEach((row) => {
                const fileInput = row.querySelector('.pc-file');
                const urlInput = row.querySelector('.pc-url');
                const clearBtn = row.querySelector('.pc-clear');

                if (fileInput && !fileInput.dataset.bound) {
                    fileInput.dataset.bound = '1';
                    fileInput.addEventListener('change', async () => {
                        const file = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
                        if (!file) return;
                        fileInput.disabled = true;
                        setStatus(row, 'Mengupload...');
                        const localUrl = URL.createObjectURL(file);
                        setPreview(row, localUrl);
                        try {
                            const url = await portalUploadCarouselFile(file);
                            if (urlInput) {
                                urlInput.value = url;
                            }
                            setPreview(row, url);
                            setStatus(row, 'Upload berhasil');
                        } catch (e) {
                            const msg = e && e.message ? e.message : 'Gagal upload';
                            setStatus(row, msg);
                            console.error('Carousel upload error:', e);
                        } finally {
                            fileInput.value = '';
                            fileInput.disabled = false;
                        }
                    });
                }

                if (urlInput && !urlInput.dataset.bound) {
                    urlInput.dataset.bound = '1';
                    urlInput.addEventListener('input', () => setPreview(row, urlInput.value.trim()));
                }

                if (clearBtn && !clearBtn.dataset.bound) {
                    clearBtn.dataset.bound = '1';
                    clearBtn.addEventListener('click', () => {
                        if (urlInput) urlInput.value = '';
                        setStatus(row, '');
                        setPreview(row, '');
                    });
                }
            });
        };

        const buildHtml = (slideSources, autoplay, interval) => {
            const sources = (Array.isArray(slideSources) && slideSources.length > 0)
                ? slideSources
                : Array.from({ length: 5 }, () => '');

            const slides = sources.map((src, idx) => {
                const label = 'Slide ' + (idx + 1);
                if (src) {
                    const safeSrc = CKEDITOR.tools.htmlEncode(src);
                    const alt = CKEDITOR.tools.htmlEncode(label);
                    return '<div class="portal-carousel-slide"><img src="' + safeSrc + '" alt="' + alt + '"></div>';
                }
                return '<div class="portal-carousel-slide"><div class="portal-carousel-placeholder">' + CKEDITOR.tools.htmlEncode(label) + '</div></div>';
            }).join('');

            return (
                '<div class="portal-carousel" data-autoplay="' + (autoplay ? 'true' : 'false') + '" data-interval="' + String(interval) + '">' +
                    '<div class="portal-carousel-track">' +
                        slides +
                    '</div>' +
                    '<button type="button" class="portal-carousel-prev" aria-label="Previous">‹</button>' +
                    '<button type="button" class="portal-carousel-next" aria-label="Next">›</button>' +
                '</div>'
            );
        };

        const getSelectedCarousel = () => {
            const selection = editor.getSelection();
            const startElement = selection ? selection.getStartElement() : null;
            if (!startElement) return null;
            const carousel = startElement.getAscendant(function (el) {
                return el && el.hasClass && el.hasClass('portal-carousel');
            }, true);
            return carousel || null;
        };

        return {
            title: 'Carousel',
            minWidth: 520,
            minHeight: 420,
            contents: [
                {
                    id: 'main',
                    label: 'Main',
                    elements: [
                        {
                            type: 'html',
                            id: 'panel',
                            html: render()
                        }
                    ]
                }
            ],
            onShow: function () {
                const carouselEl = getSelectedCarousel();
                this._portalCarouselEl = carouselEl;
                window.setTimeout(() => {
                    loadFromElement(this, carouselEl);
                    bindEvents(this);
                }, 0);
            },
            onOk: function () {
                const root = getRoot(this);
                if (!root) return;

                const slideSources = Array.from(root.querySelectorAll('.pc-row')).map((row) => {
                    const urlInput = row.querySelector('.pc-url');
                    return urlInput ? (urlInput.value || '').trim() : '';
                });

                const autoplay = !!(root.querySelector('.pc-autoplay') && root.querySelector('.pc-autoplay').checked);
                const intervalRaw = root.querySelector('.pc-interval') ? parseInt(root.querySelector('.pc-interval').value || '4000', 10) : 4000;
                const interval = Math.max(1500, intervalRaw || 4000);

                const html = buildHtml(slideSources, autoplay, interval);
                const newEl = CKEDITOR.dom.element.createFromHtml(html);

                if (this._portalCarouselEl) {
                    this._portalCarouselEl.replace(newEl);
                } else {
                    editor.insertElement(newEl);
                }
            }
        };
    });

    CKEDITOR.plugins.add('portalcarousel', {
        init: function (editor) {
            editor.addCommand('openPortalCarouselDialog', new CKEDITOR.dialogCommand('portalCarouselDialog'));
            editor.ui.addRichCombo('PortalCarousel', {
                label: 'Carousel',
                title: 'Carousel',
                toolbar: 'insert',
                panel: {
                    css: [CKEDITOR.skin.getPath('editor')].concat(editor.config.contentsCss || []),
                    multiSelect: false
                },
                init: function () {
                    this.add('insert', 'Insert Carousel', 'Insert Carousel');
                },
                onClick: function () {
                    editor.execCommand('openPortalCarouselDialog');
                }
            });
        }
    });

    CKEDITOR.stylesSet.add('portal_styles', [
        { name: 'Button Primary', element: 'a', attributes: { 'class': 'btn btn-primary' } },
        { name: 'Button Secondary', element: 'a', attributes: { 'class': 'btn btn-secondary' } },
        { name: 'Button Success', element: 'a', attributes: { 'class': 'btn btn-success' } },
        { name: 'Button Danger', element: 'a', attributes: { 'class': 'btn btn-danger' } }
    ]);

    CKEDITOR.replace('content', {
        height: 400,
        allowedContent: true,
        extraPlugins: 'portalcarousel',
        toolbar: [
            { name: 'styles', items: [ 'Styles', 'Format' ] },
            { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline' ] },
            { name: 'paragraph', items: [ 'BulletedList', 'NumberedList', '-', 'Outdent', 'Indent' ] },
            { name: 'links', items: [ 'Link', 'Unlink' ] },
            { name: 'insert', items: [ 'Image', 'Table', 'PortalCarousel' ] },
            { name: 'document', items: [ 'Undo', 'Redo', '-', 'Source' ] }
        ],
        stylesSet: 'portal_styles',
        contentsCss: <?php echo json_encode([url('assets/css/ckeditor_content.css'), url('assets/css/carousel.css')]); ?>,
        extraAllowedContent: 'a[href,target,rel,aria-label]{*}(*);i[*]{*}(*);span[*]{*}(*);div[data-autoplay,data-interval]{*}(*);div{*}(*);button[type,aria-label]{*}(*);img[src,alt]{*}(*);p{*}(*);',
        filebrowserUploadUrl: <?php echo json_encode(url('admin/ckeditor_upload.php')); ?>,
        filebrowserUploadMethod: 'form'
    });
</script>
<?php
include __DIR__ . '/../layouts/admin_footer.php';
