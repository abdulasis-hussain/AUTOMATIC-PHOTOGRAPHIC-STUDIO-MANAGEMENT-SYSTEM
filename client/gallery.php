<?php 
require '../includes/check_client_auth.php';
require '../includes/db.php';

$client_id = $_SESSION['client_id'];
$sort_order = isset($_GET['sort']) ? $_GET['sort'] : 'desc';
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';

// Prepare dynamic SQL with optional session type filter
$query = "
    SELECT photos.file_path, sessions.id, sessions.session_type, photos.uploaded_at
    FROM photos
    INNER JOIN sessions ON photos.session_id = sessions.id
    INNER JOIN booking ON sessions.booking_id = booking.id
    WHERE booking.client_id = ?
";

if (!empty($filter_type)) {
    $query .= " AND sessions.session_type = ?";
}

$query .= " ORDER BY photos.uploaded_at $sort_order";

$stmt = $conn->prepare($query);

if (!empty($filter_type)) {
    $stmt->bind_param("is", $client_id, $filter_type);
} else {
    $stmt->bind_param("i", $client_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Gallery | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2e0c1a64a.js" crossorigin="anonymous"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF8000',
                        primaryLight: '#FFF8F2',
                        secondary: '#0055FF',
                        accent: '#22223B',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.3s ease-in-out',
                        'zoom-in': 'zoomIn 0.3s ease-in-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        zoomIn: {
                            '0%': { transform: 'scale(0.95)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gallery-image {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .gallery-image:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-primaryLight">
    <?php include '../includes/client_sidebar.php'; ?>
    <div class="client-content-area">
        <?php include '../includes/client_header.php'; ?>

        <main class="p-6 lg:p-8">
                <div class="max-w-7xl mx-auto">
                    <!-- Gallery Controls -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                        <div class="flex flex-wrap gap-3">
                            <a href="gallery.php?sort=desc<?= $filter_type ? '&type=' . $filter_type : '' ?>" 
                               class="px-4 py-2 bg-white border border-primary/30 rounded-lg hover:bg-secondary hover:text-white transition-all flex items-center gap-2">
                                <i class="fas fa-arrow-down-wide-short"></i> Newest
                            </a>
                            <a href="gallery.php?sort=asc<?= $filter_type ? '&type=' . $filter_type : '' ?>" 
                               class="px-4 py-2 bg-white border border-primary/30 rounded-lg hover:bg-secondary hover:text-white transition-all flex items-center gap-2">
                                <i class="fas fa-arrow-up-short-wide"></i> Oldest
                            </a>
                        </div>
                        
                        <form method="GET" action="gallery.php" class="w-full md:w-auto">
                            <div class="relative">
                                <select name="type" onchange="this.form.submit()" 
                                        class="appearance-none px-4 py-2 pr-8 bg-white border border-primary/30 rounded-lg focus:ring-primary focus:border-primary transition-all">
                                    <option value="">All Sessions</option>
                                    <option value="Portrait" <?= $filter_type === 'Portrait' ? 'selected' : '' ?>>Portrait</option>
                                    <option value="Event" <?= $filter_type === 'Event' ? 'selected' : '' ?>>Event</option>
                                    <option value="Product" <?= $filter_type === 'Product' ? 'selected' : '' ?>>Product</option>
                                    <option value="Wedding" <?= $filter_type === 'Wedding' ? 'selected' : '' ?>>Wedding</option>
                                </select>
                                <input type="hidden" name="sort" value="<?= $sort_order ?>">
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Photo Count -->
                    <div class="text-accent/80 mb-6">
                        <span class="font-medium"><?= $result->num_rows ?></span> photo<?= $result->num_rows !== 1 ? 's' : '' ?> found
                    </div>
                    
                    <!-- Gallery Grid -->
                   <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"> 
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $file_path = htmlspecialchars($row['file_path']);
                $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'heic', 'heif', 'ico', 'tiff', 'tif', 'raw'];
                $videoExts = ['mp4', 'mov', 'webm', 'ogg', 'avi', 'mkv', 'flv', 'wmv', 'm4v', '3gp', 'mpg', 'mpeg'];
                $is_image = in_array($extension, $imageExts, true);
                $is_video = in_array($extension, $videoExts, true);
            ?>
            <div class="gallery-item bg-white rounded-xl overflow-hidden shadow-md animate-zoom-in">
                <div class="relative aspect-square overflow-hidden">
                    <?php if ($is_image): ?>
                        <img src="../<?= $file_path ?>" 
                             alt="Session Image" 
                             class="gallery-image w-full h-full object-cover cursor-pointer"
                             onclick="openModal(this.src)">
                    <?php elseif ($is_video): ?>
                        <video class="gallery-image w-full h-full object-cover cursor-pointer" controls>
                            <source src="../<?= $file_path ?>" type="video/<?= $extension === 'mov' ? 'quicktime' : $extension ?>">
                            Your browser does not support the video tag.
                        </video>
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-sm text-red-500 bg-gray-100">
                            Unsupported Media
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-accent/80"><?= htmlspecialchars($row['session_type']) ?></span>
                        <a href="../<?= $file_path ?>" 
                           class="download-btn px-3 py-1.5 bg-primary hover:bg-primary/90 text-white text-sm rounded-lg transition-all flex items-center gap-2"
                           download>
                            <i class="fas fa-download text-xs"></i> Download
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-12">
            <div class="mx-auto w-24 h-24 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-camera text-primary text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-accent mb-2">No media found</h3>
            <p class="text-accent/60">You don't have any session media yet.</p>
        </div>
    <?php endif; ?>
</section>

                </div>
        </main>
    </div>

    <!-- Modal -->
    <div id="imgModal" class="fixed inset-0 z-50 modal-overlay hidden items-center justify-center p-4" onclick="closeModal()">
        <span class="absolute top-6 right-6 text-white text-4xl cursor-pointer hover:text-primary transition-colors">
            <i class="fas fa-times"></i>
        </span>
        <div class="max-w-4xl w-full max-h-[90vh]">
            <img class="modal-content w-full h-full object-contain" id="modalImage">
        </div>
    </div>

    <script>
        function openModal(src) {
            const modal = document.getElementById("imgModal");
            modal.classList.remove("hidden");
            modal.classList.add("flex");
            document.getElementById("modalImage").src = src;
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById("imgModal");
            modal.classList.add("hidden");
            modal.classList.remove("flex");
            document.body.style.overflow = 'auto';
        }

        window.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                closeModal();
            }
        });
    </script>
</body>
</html>