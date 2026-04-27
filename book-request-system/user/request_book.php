<?php
// =============================================
// Request a Book - fetch from API + submit form
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================

require_once '../includes/auth.php';
require_once '../config/db.php';
requireUser();

$pageTitle = 'Request Book - Book Request System';
$success = '';
$error = '';

// handle book request form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $bookId = intval($_POST['book_id']);
    $category = trim($_POST['category'] ?? '');

    if (empty($bookId) || empty($category)) {
        $error = 'Please select a category and book.';
    } else {
        try {
            // check if book exists
            $stmt = $pdo->prepare("SELECT id FROM books WHERE id = ?");
            $stmt->execute([$bookId]);
            if ($stmt->rowCount() == 0) {
                $error = 'Selected book not found.';
            } else {
                // insert the request
                $stmt = $pdo->prepare("INSERT INTO book_requests (user_id, book_id, category, status) VALUES (?, ?, ?, 'pending')");
                $stmt->execute([$_SESSION['user_id'], $bookId, $category]);
                $success = 'Book request submitted successfully!';
            }
        } catch (PDOException $e) {
            $error = 'Could not submit request. Try again.';
        }
    }
}

require_once '../includes/header.php';
?>

<!-- navbar -->
<div class="navbar">
    <a href="dashboard.php" class="brand">📚 Book Request System</a>
    <div class="nav-links">
        <span class="user-badge"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1 class="page-title">Request a Book</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Fill in your request</h2>

        <form method="POST" action="" id="requestForm">
            <!-- username and email auto-filled from session (read only) -->
            <div class="form-group">
                <label>Username</label>
                <input type="text" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="text" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
            </div>

            <!-- category dropdown -->
            <div class="form-group">
                <label>Category</label>
                <select name="category" id="categorySelect" required>
                    <option value="">-- Select Category --</option>
                    <option value="App Development">App Development</option>
                    <option value="Mobile Development">Mobile Development</option>
                    <option value="AI">AI</option>
                </select>
            </div>

            <!-- book dropdown - populated by JS after category selected -->
            <div class="form-group">
                <label>Book Title</label>
                <select name="book_id" id="bookSelect" required>
                    <option value="">-- Select a category first --</option>
                </select>
            </div>

            <!-- loading indicator -->
            <div id="loadingMsg" style="display:none; color:#3498db; font-size:0.9em; margin-bottom:10px;">
                ⏳ Fetching books from Google API...
            </div>

            <!-- api limit message -->
            <div id="apiLimitMsg" style="display:none;" class="alert alert-error">
                You have reached the API limit (5 calls per 24 hours).
            </div>

            <button type="submit" class="btn btn-success" style="width:100%;">Submit Request</button>
        </form>
    </div>
</div>

<script>
// when category changes, fetch books from our PHP API handler
document.getElementById('categorySelect').addEventListener('change', function() {
    var category = this.value;
    var bookSelect = document.getElementById('bookSelect');
    var loadingMsg = document.getElementById('loadingMsg');
    var apiLimitMsg = document.getElementById('apiLimitMsg');

    // reset
    bookSelect.innerHTML = '<option value="">-- Loading... --</option>';
    apiLimitMsg.style.display = 'none';

    if (!category) {
        bookSelect.innerHTML = '<option value="">-- Select a category first --</option>';
        return;
    }

    // show loading
    loadingMsg.style.display = 'block';

    // use FormData to send request to our PHP handler
    var formData = new FormData();
    formData.append('category', category);

    fetch('../api/fetch_books.php', {
        method: 'POST',
        body: formData
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        loadingMsg.style.display = 'none';

        if (data.error) {
            // check if its api limit error
            if (data.limit_reached) {
                apiLimitMsg.style.display = 'block';
            }
            bookSelect.innerHTML = '<option value="">' + data.error + '</option>';
            return;
        }

        // populate book dropdown with fetched books
        bookSelect.innerHTML = '<option value="">-- Select a book --</option>';
        data.books.forEach(function(book) {
            var option = document.createElement('option');
            option.value = book.id;
            option.textContent = book.title + ' — ' + book.author;
            bookSelect.appendChild(option);
        });
    })
    .catch(function(err) {
        loadingMsg.style.display = 'none';
        bookSelect.innerHTML = '<option value="">Error loading books</option>';
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
