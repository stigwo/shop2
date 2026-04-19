<?php 
require_once '../functions.php';
if(!isAdmin()) { header("Location: login.php"); exit; }

// Handle page deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM pages WHERE id = $id");
    header("Location: pages.php");
    exit;
}

// Handle page save
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    $title = $_POST['title'];
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]/', '-', $_POST['slug']), '-'));
    $content = $_POST['content'];
    $meta_description = $_POST['meta_description'];
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    if(isset($_POST['page_id']) && $_POST['page_id'] > 0) {
        // Update existing page
        $stmt = $conn->prepare("UPDATE pages SET title=?, slug=?, content=?, meta_description=?, is_published=? WHERE id=?");
        $stmt->bind_param("ssssii", $title, $slug, $content, $meta_description, $is_published, $_POST['page_id']);
        $stmt->execute();
    } else {
        // Insert new page
        $stmt = $conn->prepare("INSERT INTO pages (title, slug, content, meta_description, is_published) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $slug, $content, $meta_description, $is_published);
        $stmt->execute();
    }
    header("Location: pages.php");
    exit;
}

// Get page for editing
$edit_page = null;
if(isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_page = $conn->query("SELECT * FROM pages WHERE id = $id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Page Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">📄 Page Management</span>
            <div>
                <a href="index.php" class="btn btn-outline-light">← Back to Admin</a>
                <a href="../index.php" class="btn btn-outline-info">View Shop</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><?php echo $edit_page ? '✏️ Edit Page' : '➕ Create New Page'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if($edit_page): ?>
                                <input type="hidden" name="page_id" value="<?php echo $edit_page['id']; ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Page Title *</label>
                                <input type="text" name="title" class="form-control" value="<?php echo $edit_page ? htmlspecialchars($edit_page['title']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">URL Slug *</label>
                                <input type="text" name="slug" class="form-control" value="<?php echo $edit_page ? htmlspecialchars($edit_page['slug']) : ''; ?>" required>
                                <small class="text-muted">Example: about-us, privacy-policy, terms-and-conditions</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Meta Description (for SEO)</label>
                                <textarea name="meta_description" class="form-control" rows="2"><?php echo $edit_page ? htmlspecialchars($edit_page['meta_description']) : ''; ?></textarea>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="is_published" class="form-check-input" value="1" <?php echo ($edit_page && $edit_page['is_published']) ? 'checked' : 'checked'; ?>>
                                <label class="form-check-label">Publish this page</label>
                            </div>
                            <button type="submit" name="save_page" class="btn btn-success w-100">
                                <?php echo $edit_page ? 'Update Page' : 'Create Page'; ?>
                            </button>
                            <?php if($edit_page): ?>
                                <a href="pages.php" class="btn btn-secondary w-100 mt-2">Cancel Edit</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📋 All Pages</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $pages = $conn->query("SELECT * FROM pages ORDER BY id DESC");
                        if($pages->num_rows == 0):
                        ?>
                            <div class="alert alert-info">No pages created yet.</div>
                        <?php else: ?>
                            <div class="list-group">
                                <?php while($page = $pages->fetch_assoc()): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($page['title']); ?></h6>
                                            <small class="text-muted">Slug: <?php echo $page['slug']; ?></small>
                                            <?php if($page['is_published']): ?>
                                                <span class="badge bg-success ms-2">Published</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary ms-2">Draft</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="btn-group">
                                            <a href="pages.php?edit=<?php echo $page['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="?delete=<?php echo $page['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this page?')">Delete</a>
                                            <a href="../page.php?slug=<?php echo $page['slug']; ?>" target="_blank" class="btn btn-info btn-sm">View</a>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- WYSIWYG Editor Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">✏️ Page Content Editor</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="contentForm">
                            <?php if($edit_page): ?>
                                <input type="hidden" name="page_id" value="<?php echo $edit_page['id']; ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <textarea id="pageContent" name="content" class="form-control summernote">
                                    <?php echo $edit_page ? htmlspecialchars($edit_page['content']) : ''; ?>
                                </textarea>
                            </div>
                            <button type="submit" name="save_page" class="btn btn-primary">Save Page Content</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $('#pageContent').summernote({
            height: 400,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    </script>
</body>
</html>