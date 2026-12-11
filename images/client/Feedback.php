
<?php
require '../includes/check_client_auth.php';
require '../includes/db.php';

$client_id = $_SESSION['client_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedback = trim($_POST['feedback']);
    $rating = (int)$_POST['rating'];

    if (empty($feedback)) {
        $error_message = "Feedback cannot be empty.";
    } elseif ($rating < 1 || $rating > 5) {
        $error_message = "Please select a rating between 1 and 5.";
    } else {
        $query = "INSERT INTO feedback (client_id, feedback, rating) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isi", $client_id, $feedback, $rating);

        if ($stmt->execute()) {
            $success_message = "Thank you for your feedback!";
        } else {
            $error_message = "There was an error submitting your feedback. Please try again.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" />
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
        
        .star-rating {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 0;
        }

        .star-rating input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }

        .star-rating label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
            font-size: 2.25rem;
            line-height: 1;
            color: #d1d5db;
            cursor: pointer;
            transition: color 0.2s ease, transform 0.15s ease;
            user-select: none;
        }

        .star-rating label:hover {
            transform: scale(1.1);
        }

        .star-rating label.active,
        .star-rating label.hover-active {
            color: #FF8000;
        }

        .star-rating-hint {
            text-align: center;
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
            min-height: 1.25rem;
        }
        
        textarea {
            transition: all 0.2s ease;
        }
        
        textarea:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(255, 128, 0, 0.2);
        }
    </style>
</head>
<body class="bg-primaryLight">
    <?php include '../includes/client_sidebar.php'; ?>
    <div class="client-content-area">
        <?php include '../includes/client_header.php'; ?>

        <main class="p-6 lg:p-8">
            <div class="max-w-2xl mx-auto w-full">
                    <div class="bg-white rounded-xl shadow-xl overflow-hidden animate-zoom-in">
                        <div class="p-8">
                            <div class="text-center mb-8">
                                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-comment-alt text-primary text-2xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-accent">Feedback &amp; Rating</h2>
                                <p class="text-accent/60 mt-2">Rate our service (1–5 stars) and tell us about your experience</p>
                            </div>
                            
                            <?php if (isset($error_message)): ?>
                                <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg border border-red-100">
                                    <?= htmlspecialchars($error_message) ?>
                                </div>
                            <?php elseif (isset($success_message)): ?>
                                <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg border border-green-100">
                                    <?= htmlspecialchars($success_message) ?>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" class="space-y-6">
                                <div>
                                    <label for="feedback" class="block text-sm font-medium text-accent mb-2">
                                        Tell us about your experience:
                                    </label>
                                    <textarea 
                                        name="feedback" 
                                        id="feedback" 
                                        maxlength="500" 
                                        required 
                                        oninput="updateCharCount()"
                                        class="w-full px-4 py-3 border border-primary/30 rounded-lg focus:ring-primary focus:border-primary transition-all"
                                        rows="5"
                                        placeholder="What did you like or dislike about our service?"></textarea>
                                    <div class="text-sm text-accent/60 mt-1 flex justify-between">
                                        <span id="charCount">0</span>/500 characters
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-accent mb-2">
                                        Rate our service (click a star — 5 is best):
                                    </label>
                                    <div class="star-rating" id="starRating" role="radiogroup" aria-label="Rating from 1 to 5 stars">
                                        <input type="radio" name="rating" id="rate-1" value="1" required>
                                        <label for="rate-1" title="1 star — Poor" data-value="1" aria-label="1 star">★</label>
                                        <input type="radio" name="rating" id="rate-2" value="2">
                                        <label for="rate-2" title="2 stars — Fair" data-value="2" aria-label="2 stars">★</label>
                                        <input type="radio" name="rating" id="rate-3" value="3">
                                        <label for="rate-3" title="3 stars — Good" data-value="3" aria-label="3 stars">★</label>
                                        <input type="radio" name="rating" id="rate-4" value="4">
                                        <label for="rate-4" title="4 stars — Very good" data-value="4" aria-label="4 stars">★</label>
                                        <input type="radio" name="rating" id="rate-5" value="5">
                                        <label for="rate-5" title="5 stars — Excellent" data-value="5" aria-label="5 stars">★</label>
                                    </div>
                                    <p class="star-rating-hint" id="ratingHint">Click a star to rate (required)</p>
                                </div>
                                
                                <button type="submit" class="w-full px-6 py-3 bg-primary hover:bg-primary/90 text-white font-medium rounded-lg transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-paper-plane"></i>
                                    Submit Feedback
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
        </main>
    </div>

    <script>
        function updateCharCount() {
            const text = document.getElementById('feedback').value;
            document.getElementById('charCount').textContent = text.length;
        }

        const ratingLabels = {
            1: '1 star — Poor',
            2: '2 stars — Fair',
            3: '3 stars — Good',
            4: '4 stars — Very good',
            5: '5 stars — Excellent'
        };

        const starLabels = document.querySelectorAll('#starRating label');
        const starInputs = document.querySelectorAll('#starRating input[name="rating"]');
        const ratingHint = document.getElementById('ratingHint');

        function setStarHighlight(upToValue, hoverClass) {
            starLabels.forEach(label => {
                const val = parseInt(label.getAttribute('data-value'), 10);
                label.classList.toggle(hoverClass, val <= upToValue);
            });
        }

        function setSelectedStars(value) {
            starLabels.forEach(label => {
                const val = parseInt(label.getAttribute('data-value'), 10);
                label.classList.toggle('active', val <= value);
            });
            if (ratingHint && value) {
                ratingHint.textContent = 'You selected: ' + (ratingLabels[value] || value + ' stars');
            }
        }

        starLabels.forEach(label => {
            const value = parseInt(label.getAttribute('data-value'), 10);

            label.addEventListener('mouseenter', () => {
                setStarHighlight(value, 'hover-active');
            });

            label.addEventListener('mouseleave', () => {
                setStarHighlight(0, 'hover-active');
                const checked = document.querySelector('#starRating input[name="rating"]:checked');
                if (checked) {
                    setSelectedStars(parseInt(checked.value, 10));
                }
            });

            label.addEventListener('click', () => {
                setSelectedStars(value);
            });
        });

        starInputs.forEach(input => {
            input.addEventListener('change', () => {
                if (input.checked) {
                    setSelectedStars(parseInt(input.value, 10));
                }
            });
        });

        const preselected = document.querySelector('#starRating input[name="rating"]:checked');
        if (preselected) {
            setSelectedStars(parseInt(preselected.value, 10));
        }
    </script>
</body>
</html>