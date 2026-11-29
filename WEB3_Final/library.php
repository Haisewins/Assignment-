<?php
    session_start();
    require_once __DIR__ . '/php/auth.php';
    require_once __DIR__ . '/php/db.php';

    $alertType = '';
    $alertTitle = '';
    $alertMessage = '';

    // Ensure the 6 core categories exist if the categories table is empty
    $checkCat = $conn->query("SELECT COUNT(*) AS total FROM categories");
    if ($checkCat && (int)($checkCat->fetch_assoc()['total'] ?? 0) === 0) {
        $defaultCategories = [
            ['Mathematics', 'mathematics'],
            ['Science', 'science'],
            ['English Language', 'english-language'],
            ['Information Technology', 'information-technology'],
            ['Social Studies', 'social-studies'],
            ['Exam Prep & Past Papers', 'exam-prep-past-papers'],
        ];
        $seedStmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug) VALUES (?, ?)");
        foreach ($defaultCategories as $dc) {
            $seedStmt->bind_param("ss", $dc[0], $dc[1]);
            $seedStmt->execute();
        }
        $seedStmt->close();
    }

    // Handle Add, Edit, and Delete CRUD actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'add' || $action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $resourceType = trim($_POST['resource_type'] ?? 'Worksheet');
            $fileUrl = trim($_POST['file_url'] ?? '');

            if ($categoryId <= 0 || $title === '' || $description === '') {
                $alertType = 'error';
                $alertTitle = 'Missing Fields';
                $alertMessage = 'Please choose a category and enter both a title and description.';
            } elseif ($action === 'add') {
                $stmt = $conn->prepare("INSERT INTO resources (category_id, title, description, resource_type, file_url) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $categoryId, $title, $description, $resourceType, $fileUrl);
                if ($stmt->execute()) {
                    $alertType = 'success';
                    $alertTitle = 'Resource Added';
                    $alertMessage = 'The new resource has been saved to the database.';
                } else {
                    $alertType = 'error';
                    $alertTitle = 'Database Error';
                    $alertMessage = 'Could not add the resource.';
                }
                $stmt->close();
            } else {
                $stmt = $conn->prepare("UPDATE resources SET category_id = ?, title = ?, description = ?, resource_type = ?, file_url = ? WHERE id = ?");
                $stmt->bind_param("issssi", $categoryId, $title, $description, $resourceType, $fileUrl, $id);
                if ($stmt->execute()) {
                    $alertType = 'success';
                    $alertTitle = 'Resource Updated';
                    $alertMessage = 'Your changes have been saved to the database.';
                } else {
                    $alertType = 'error';
                    $alertTitle = 'Database Error';
                    $alertMessage = 'Could not update the resource.';
                }
                $stmt->close();
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $conn->prepare("DELETE FROM resources WHERE id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    $alertType = 'success';
                    $alertTitle = 'Resource Deleted';
                    $alertMessage = 'The resource has been removed from the database.';
                } else {
                    $alertType = 'error';
                    $alertTitle = 'Database Error';
                    $alertMessage = 'Could not delete the resource.';
                }
                $stmt->close();
            }
        }
    }

    // Load categories
    $categories = [];
    $selectedCategoryName = '';
    $catResult = $conn->query("SELECT id, name, slug FROM categories ORDER BY id ASC");
    if ($catResult) {
        while ($row = $catResult->fetch_assoc()) {
            $categories[] = $row;
        }
    }

    // Search & category filter inputs
    $search = trim($_GET['q'] ?? '');
    $selectedCat = trim($_GET['category'] ?? '');

    foreach ($categories as $cat) {
        if ($cat['slug'] === $selectedCat) {
            $selectedCategoryName = $cat['name'];
            break;
        }
    }

    // Build filtered query
    $sql = "SELECT r.id, r.category_id, r.title, r.description, r.resource_type, r.file_url, r.created_at,
                   c.name AS category_name, c.slug AS category_slug
            FROM resources r
            INNER JOIN categories c ON r.category_id = c.id
            WHERE 1=1";
    $params = [];
    $types = '';

    if ($selectedCat !== '') {
        $sql .= " AND c.slug = ?";
        $params[] = $selectedCat;
        $types .= 's';
    }

    if ($search !== '') {
        $sql .= " AND (r.title LIKE ? OR r.description LIKE ? OR r.resource_type LIKE ? OR c.name LIKE ?)";
        $like = '%' . $search . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $types .= 'ssss';
    }

    $sql .= " ORDER BY r.created_at DESC, r.id DESC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $resResult = $stmt->get_result();
    $resources = [];
    while ($row = $resResult->fetch_assoc()) {
        $resources[] = $row;
    }
    $stmt->close();

    function highlightMatch($text, $keyword) {
        $safe = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        if ($keyword === '') {
            return $safe;
        }
        $pattern = '/' . preg_quote(htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'), '/') . '/i';
        return preg_replace($pattern, '<mark class="px-1 rounded">$0</mark>', $safe);
    }
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EduSource Jamaica - Resource Library</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <div class="container-fluid">
            <header>
                <?php include('php/nav.php'); ?>
                <?php include('php/loginModal.php'); ?>
                <?php include('php/logoutModal.php'); ?>
                <?php include('php/registrationModal.php'); ?>
            </header>

            <main class="container py-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h1 class="h2 fw-bold mb-1">Resource Library</h1>
                        <p class="text-muted mb-0">Search, filter, add, edit, and manage learning resources across six core categories.</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addResourceModal">
                        <i class="fa-solid fa-plus me-1"></i> Add Resource
                    </button>
                </div>

                <!-- Search & Filter Controls -->
                <form method="GET" action="library.php" class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Search Keyword</label>
                                <input type="text" name="q" class="form-control" placeholder="Search by title, topic, type, or subject..." value="<?= htmlspecialchars($search) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Six Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= $selectedCat === $cat['slug'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-dark w-100">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                                </button>
                                <?php if ($search !== '' || $selectedCat !== ''): ?>
                                    <a href="library.php" class="btn btn-outline-secondary">Reset</a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Category Pills -->
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="library.php<?= $search !== '' ? '?q=' . urlencode($search) : '' ?>"
                               class="badge text-decoration-none p-2 <?= $selectedCat === '' ? 'bg-primary' : 'bg-light text-dark border' ?>">
                                All Categories
                            </a>
                            <?php foreach ($categories as $cat): ?>
                                <a href="library.php?category=<?= urlencode($cat['slug']) ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>"
                                   class="badge text-decoration-none p-2 <?= $selectedCat === $cat['slug'] ? 'bg-primary' : 'bg-light text-dark border' ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </form>

                <!-- Search & Filter Results Summary -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="text-muted">
                        Showing <strong><?= count($resources) ?></strong> result<?= count($resources) === 1 ? '' : 's' ?>
                        <?php if ($selectedCategoryName !== ''): ?>
                            in <strong><?= htmlspecialchars($selectedCategoryName) ?></strong>
                        <?php endif; ?>
                        <?php if ($search !== ''): ?>
                            matching <strong>"<?= htmlspecialchars($search) ?>"</strong>
                        <?php endif; ?>
                    </div>
                    <?php if ($search !== '' || $selectedCat !== ''): ?>
                        <a href="library.php" class="btn btn-sm btn-link text-decoration-none p-0">Clear active filters</a>
                    <?php endif; ?>
                </div>

                <!-- Results Grid -->
                <?php if (empty($resources)): ?>
                    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span>No matching resources were found for your current search or filter.</span>
                        <a href="library.php" class="btn btn-sm btn-dark">Show All Resources</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($resources as $res): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                <?= highlightMatch($res['category_name'], $search) ?>
                                            </span>
                                            <span class="badge bg-secondary">
                                                <?= highlightMatch($res['resource_type'], $search) ?>
                                            </span>
                                        </div>

                                        <h5 class="card-title mt-1"><?= highlightMatch($res['title'], $search) ?></h5>
                                        <p class="card-text text-muted flex-grow-1"><?= highlightMatch($res['description'], $search) ?></p>

                                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                                            <?php if (!empty($res['file_url'])): ?>
                                                <a href="<?= htmlspecialchars($res['file_url']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-file-arrow-down me-1"></i> Open File
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">No file attached</span>
                                            <?php endif; ?>

                                            <div class="d-flex gap-1">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-secondary edit-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editResourceModal"
                                                        data-id="<?= (int)$res['id'] ?>"
                                                        data-category="<?= (int)$res['category_id'] ?>"
                                                        data-title="<?= htmlspecialchars($res['title'], ENT_QUOTES, 'UTF-8') ?>"
                                                        data-description="<?= htmlspecialchars($res['description'], ENT_QUOTES, 'UTF-8') ?>"
                                                        data-type="<?= htmlspecialchars($res['resource_type'], ENT_QUOTES, 'UTF-8') ?>"
                                                        data-file="<?= htmlspecialchars($res['file_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                        title="Edit Resource">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>

                                                <form method="POST" action="library.php" class="d-inline delete-form">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= (int)$res['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Resource">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>

            <!-- Add Resource Modal -->
            <div class="modal fade" id="addResourceModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="library.php" class="modal-content">
                        <input type="hidden" name="action" value="add">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Resource</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select a category...</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Resource Type</label>
                                <select name="resource_type" class="form-select">
                                    <option value="Worksheet">Worksheet</option>
                                    <option value="Lesson Notes">Lesson Notes</option>
                                    <option value="Study Guide">Study Guide</option>
                                    <option value="Past Paper">Past Paper</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">File Path / URL (optional)</label>
                                <input type="text" name="file_url" class="form-control" placeholder="uploads/sample.pdf">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Resource</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Resource Modal -->
            <div class="modal fade" id="editResourceModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="library.php" class="modal-content">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit-id">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Resource</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" id="edit-category" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" id="edit-title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Resource Type</label>
                                <select name="resource_type" id="edit-type" class="form-select">
                                    <option value="Worksheet">Worksheet</option>
                                    <option value="Lesson Notes">Lesson Notes</option>
                                    <option value="Study Guide">Study Guide</option>
                                    <option value="Past Paper">Past Paper</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="edit-description" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">File Path / URL (optional)</label>
                                <input type="text" name="file_url" id="edit-file" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <footer>
                <?php include('php/footer.php'); ?>
            </footer>
        </div>

        <script>
            $(document).ready(function () {
                $('.edit-btn').on('click', function () {
                    $('#edit-id').val($(this).data('id'));
                    $('#edit-category').val($(this).data('category'));
                    $('#edit-title').val($(this).data('title'));
                    $('#edit-type').val($(this).data('type'));
                    $('#edit-description').val($(this).data('description'));
                    $('#edit-file').val($(this).data('file'));
                });

                $('.delete-form').on('submit', function (e) {
                    e.preventDefault();
                    const form = this;
                    Swal.fire({
                        title: 'Delete this resource?',
                        text: 'This action will remove the resource permanently.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Delete'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });

                <?php if ($alertType !== ''): ?>
                Swal.fire({
                    icon: <?= json_encode($alertType) ?>,
                    title: <?= json_encode($alertTitle) ?>,
                    text: <?= json_encode($alertMessage) ?>
                });
                <?php endif; ?>
            });
        </script>
    </body>
</html>
