<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Docker Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .gallery-img { height: 200px; object-fit: cover; border-top-left-radius: 15px; border-top-right-radius: 15px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 text-center mb-5">
            <h1 class="display-5 fw-bold text-primary">🐋 My Docker Compose Project</h1>
            <p class="lead text-muted">Assignment: Containerized PHP + MySQL Application "Gallery"</p>
            <span class="badge bg-success p-2 fs-6">System Status: Connected & Running Successfully!</span>
        </div>
    </div>

    <h3 class="mb-4 text-secondary">📸 Images Loaded From MySQL:</h3>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php
        $host = 'db';
        $user = 'root';
        $pass = 'root';
        $db   = 'gallery';

        // Connect to MySQL database
        $conn = new mysqli($host, $user, $pass, $db);

        // Set charset to avoid coding issues
        $conn->set_charset("utf8mb4"); 

        if ($conn->connect_error) {
            echo '<div class="alert alert-danger w-100">Connection Error: ' . $conn->connect_error . '</div>';
        } else {
            $result = $conn->query("SELECT * FROM images");
            
            if ($result && $result->num_rows > 0) {
                $counter = 1; // Sequential counter for titles
                
                while($row = $result->fetch_assoc()) {
                    $title = "Docker Image #" . $counter;
                    $counter++; // Increment for the next image

                    echo '<div class="col">';
                    echo '  <div class="card h-100">';
                    echo '    <img src="' . $row['url'] . '" class="card-img-top gallery-img" alt="image">';
                    echo '    <div class="card-body">';
                    echo '      <h5 class="card-title text-center">' . $title . '</h5>';
                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="alert alert-warning w-100">No records found. Please refresh the page or check gallery.sql.</div>';
            }
            $conn->close();
        }
        ?>
    </div>

    <div class="card p-4 bg-dark text-white">
        <h5 class="text-warning">⚙️ Project Architecture</h5>
        <p class="small mb-0">The application runs in an isolated environment. The <code>web</code> service (Apache/PHP) communicates with the <code>db</code> service (MySQL) using the hostname <strong>db</strong> within the internal network.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>