<?php include 'includes/header.php'; ?>

<div class="container py-5">
  <div class="row align-items-center bg-light rounded-4 shadow p-5">
    
    <!-- Left Text Section -->
    <div class="col-md-7 text-center text-md-start">
      <h1 class="display-5 fw-bold text-success mb-3">Welcome to Readers' Haven 📚</h1>
      <p class="lead text-secondary mb-4">
        A cozy online selection of books — explore, add, edit, and manage your favorite titles in one place.
      </p>
      <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-md-start">
        <a href="books.php" class="btn btn-success btn-lg px-4 py-2 shadow-sm">
          <i class="bi bi-book"></i> Browse Books
        </a>
        <a href="add_book.php" class="btn btn-outline-secondary btn-lg px-4 py-2 shadow-sm">
          <i class="bi bi-plus-circle"></i> Add a Book
        </a>
      </div>
    </div>

    <!-- Right Image Section -->
    <div class="col-md-5 mt-5 mt-md-0 text-center">
      <img 
        src="https://lh3.googleusercontent.com/gg-dl/AJfQ9KQMcFqZfYbOJxmWbJcKP_Pr7GwUfkN2_nszXC8g5laElexfUNa-YHq3GG2XHIcPyLkHc9WT7qlH3ZhvciDqNr3rRR4-qt3XVL550MGJw_IB8xLZu5_Kmc-fG-TNO74duggOH0qer_FS64jwUH9cnlRxesEHDQS7hP7fJBVaC0dnfBCtYw=s1024-rj" 
        alt="Bookstore Illustration" 
        class="img-fluid rounded-4 shadow-lg" 
        style="max-width: 300px;"
      >
    </div>
  </div>
</div>

<!-- Optional background gradient for the body -->
<style>
  body {
    background: linear-gradient(135deg, #e9f7ef, #ffffff);
  }
  .btn-success:hover {
    background-color: #157347 !important;
    transform: translateY(-2px);
    transition: 0.2s ease;
  }
  .btn-outline-secondary:hover {
    background-color: #6c757d !important;
    color: white !important;
    transform: translateY(-2px);
  }
</style>

<?php include 'includes/footer.php'; ?>
