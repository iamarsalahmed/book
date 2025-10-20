<?php
include 'includes/header.php';
include 'includes/db_connect.php';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Query with search filter
$query = "SELECT * FROM books";
if ($search) {
    $query .= " WHERE title LIKE ? OR author LIKE ? OR category LIKE ?";
}
$query .= " ORDER BY id DESC LIMIT ?, ?";
$stmt = $conn->prepare($query);
if ($search) {
    $searchParam = "%$search%";
    $stmt->bind_param("sssii", $searchParam, $searchParam, $searchParam, $offset, $limit);
} else {
    $stmt->bind_param("ii", $offset, $limit);
}
$stmt->execute();
$res = $stmt->get_result();
$books = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Count total records for pagination
$countQuery = "SELECT COUNT(*) AS total FROM books";
if ($search) {
    $countQuery .= " WHERE title LIKE ? OR author LIKE ? OR category LIKE ?";
    $stmt = $conn->prepare($countQuery);
    $stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
} else {
    $stmt = $conn->prepare($countQuery);
}
$stmt->execute();
$totalRes = $stmt->get_result()->fetch_assoc();
$totalBooks = $totalRes['total'];
$totalPages = ceil($totalBooks / $limit);
$stmt->close();
?>

<div class="container py-5">

  <!-- Header and Search -->
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
    <h2 class="fw-bold text-success mb-3 mb-md-0"><i class="bi bi-book"></i> Available Books</h2>
    <div class="d-flex align-items-center gap-2">
      <form class="d-flex" method="GET" action="">
        <input type="text" name="search" class="form-control me-2" placeholder="Search books..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i></button>
      </form>
      <a href="add_book.php" class="btn btn-success shadow-sm"><i class="bi bi-plus-circle"></i> Add Book</a>
    </div>
  </div>

  <?php if (empty($books)) : ?>
    <div class="alert alert-info text-center shadow-sm py-4">
      No books found.
      <a href="add_book.php" class="fw-semibold text-success text-decoration-none">Add a new book</a>.
    </div>
  <?php else : ?>

  <!-- Grid of Book Cards -->
  <div class="row g-4">
    <?php foreach ($books as $b) : ?>
      <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card book-card h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold text-success"><?= htmlspecialchars($b['title']) ?></h5>
            <p class="text-muted mb-1"><i class="bi bi-person"></i> <?= htmlspecialchars($b['author']) ?></p>
            <p class="text-muted mb-1"><i class="bi bi-tags"></i> <?= htmlspecialchars($b['category']) ?></p>
            <p class="fw-semibold fs-5 text-primary mt-2">$<?= number_format($b['price'], 2) ?></p>
            <div class="mt-auto pt-3 d-flex justify-content-between">
              <a href="update_book.php?id=<?= urlencode($b['id']) ?>" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="delete_book.php?id=<?= urlencode($b['id']) ?>" onclick="return confirm('Delete this book permanently?');" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash"></i> Delete
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <nav aria-label="Page navigation" class="mt-5">
    <ul class="pagination justify-content-center">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>"><i class="bi bi-chevron-left"></i></a>
      </li>
      <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>"><i class="bi bi-chevron-right"></i></a>
      </li>
    </ul>
  </nav>

  <?php endif; ?>
</div>

<style>
body {
  background: linear-gradient(135deg, #f8fff8, #ffffff);
}

/* Book card styling */
.book-card {
  border: 1px solid #dee2e6;
  border-radius: 1rem;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.book-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* Pagination */
.page-link {
  color: #198754;
  transition: background 0.2s ease, color 0.2s ease;
}

.page-item.active .page-link {
  background-color: #198754;
  border-color: #198754;
  color: #fff;
}

.page-link:hover {
  background-color: #198754;
  color: #fff;
}

/* Buttons inside cards */
.book-card .btn {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.book-card .btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>

<?php include 'includes/footer.php'; ?>
