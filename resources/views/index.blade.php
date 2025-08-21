<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Blog</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">My Blog</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Categories</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Posts</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Blog Posts -->
  <div class="container my-5">
    <h2 class="mb-4">Blog Category and Posts</h2>

    <div class="row g-4">
      <!-- Blog Post Card -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="https://picsum.photos/400/200" class="card-img-top" alt="Post Image">
          <div class="card-body">
            <h5 class="card-title">Post Title 1</h5>
            <p class="card-text">This is a short description of the blog post. It shows a summary of the content...</p>
            <a href="#" class="btn btn-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Another Blog Post -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="https://picsum.photos/400/200?random=2" class="card-img-top" alt="Post Image">
          <div class="card-body">
            <h5 class="card-title">Post Title 2</h5>
            <p class="card-text">Another short description of the blog post. Content preview goes here...</p>
            <a href="#" class="btn btn-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Another Blog Post -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="https://picsum.photos/400/200?random=3" class="card-img-top" alt="Post Image">
          <div class="card-body">
            <h5 class="card-title">Post Title 3</h5>
            <p class="card-text">Another example blog post summary. You can add more posts in the same way...</p>
            <a href="#" class="btn btn-primary">Read More</a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>