<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Readers' Haven | Online Bookstore</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Custom CSS -->
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    main {
      flex: 1;
    }
    .navbar-brand img {
      height: 40px;
      margin-right: 10px;
    }
    .nav-link {
      color: #fff !important;
      font-weight: 500;
      transition: color 0.3s ease, transform 0.3s ease;
    }
    .nav-link:hover {
      color: #ffc107 !important;
      transform: translateY(-2px);
    }
    .nav-link.active {
      color: #ffc107 !important;
    }
    footer {
      background-color: #212529;
      color: #adb5bd;
      padding: 15px 0;
      text-align: center;
      font-size: 14px;
    }
    footer a {
      color: #ffc107;
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<!-- 🌐 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <!-- <img src="https://lh3.googleusercontent.com/gg-dl/AJfQ9KQMcFqZfYbOJxmWbJcKP_Pr7GwUfkN2_nszXC8g5laElexfUNa-YHq3GG2XHIcPyLkHc9WT7qlH3ZhvciDqNr3rRR4-qt3XVL550MGJw_IB8xLZu5_Kmc-fG-TNO74duggOH0qer_FS64jwUH9cnlRxesEHDQS7hP7fJBVaC0dnfBCtYw=s1024-rj" > -->
      <span>Readers' Haven</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
        <li class="nav-item"><a href="books.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : ''; ?>">Books</a></li>
        <li class="nav-item"><a href="add_book.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add_book.php' ? 'active' : ''; ?>">Add Book</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
<!-- End of header.php -->