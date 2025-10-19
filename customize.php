<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
$success_message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['customization'] = [
        'dial_color' => $_POST['dial_color'] ?? 'black',
        'strap_material' => $_POST['strap_material'] ?? 'leather',
        'case_size' => $_POST['case_size'] ?? '42mm',
        'engraving_text' => $_POST['engraving_text'] ?? '',
        'warranty' => $_POST['warranty'] ?? '2-year'
    ];
    $success_message = "Your customization preferences have been saved!";
}

// Load existing customization
$customization = $_SESSION['customization'] ?? [
    'dial_color' => 'black',
    'strap_material' => 'leather',
    'case_size' => '42mm',
    'engraving_text' => '',
    'warranty' => '2-year'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customize Your Watch - TimeCraft</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        /* Navigation Bar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .logo {
            color: white;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }

        .nav-links .active {
            background: rgba(255,255,255,0.3);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 50px 20px;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.95;
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        /* Layout */
        .customize-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        /* Preview Section */
        .preview-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 100px;
        }

        .watch-preview {
            text-align: center;
            margin-bottom: 30px;
        }

        .watch-icon {
            font-size: 150px;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1));
        }

        .preview-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        .preview-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: left;
        }

        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-label {
            color: #666;
            font-weight: 500;
        }

        .preview-value {
            color: #333;
            font-weight: 600;
        }

        /* Form Section */
        .form-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-group label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
        }

        .form-group .description {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
        }

        /* Radio Options */
        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .option-card {
            position: relative;
        }

        .option-card input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .option-label {
            display: block;
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }

        .option-card input[type="radio"]:checked + .option-label {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
            transform: scale(1.05);
        }

        .option-label:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .option-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .option-name {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        /* Text Input */
        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* Color Picker */
        .color-options {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .color-option {
            position: relative;
        }

        .color-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .color-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .color-option input[type="radio"]:checked + .color-circle {
            border-color: #667eea;
            transform: scale(1.15);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .color-circle::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0;
            height: 0;
            border-radius: 50%;
            background: white;
            transition: all 0.3s;
        }

        .color-option input[type="radio"]:checked + .color-circle::after {
            width: 20px;
            height: 20px;
            content: '✓';
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        /* Success Message */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #28a745;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .customize-layout {
                grid-template-columns: 1fr;
            }

            .preview-section {
                position: static;
                order: 2;
            }

            .form-section {
                order: 1;
            }
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .options-grid {
                grid-template-columns: 1fr 1fr;
            }

            .form-section,
            .preview-section {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">⌚ TimeCraft</a>
            <div class="nav-links">
                <a href="index.php">🏠 Home</a>
                <a href="customize.php" class="active">⚙️ Customize</a>
                <a href="order.php">📦 Orders</a>
                <a href="cart.php">🛒 Cart</a>
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero">
        <h1>Customize Your Perfect Watch</h1>
        <p>Design a timepiece that matches your unique style</p>
    </div>

    <!-- Main Container -->
    <div class="container">
        <div class="customize-layout">
            <!-- Customization Form -->
            <div class="form-section">
                <h2 class="form-title">Personalize Your Watch</h2>

                <?php if ($success_message): ?>
                    <div class="success-message">
                        ✓ <?= $success_message ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="customizeForm">
                    <!-- Dial Color -->
                    <div class="form-group">
                        <label>Dial Color</label>
                        <p class="description">Choose the face color of your watch</p>
                        <div class="color-options">
                            <div class="color-option">
                                <input type="radio" name="dial_color" value="black" id="color-black" 
                                       <?= $customization['dial_color'] == 'black' ? 'checked' : '' ?>>
                                <label for="color-black" class="color-circle" style="background: #000;"></label>
                            </div>
                            <div class="color-option">
                                <input type="radio" name="dial_color" value="white" id="color-white"
                                       <?= $customization['dial_color'] == 'white' ? 'checked' : '' ?>>
                                <label for="color-white" class="color-circle" style="background: #fff;"></label>
                            </div>
                            <div class="color-option">
                                <input type="radio" name="dial_color" value="blue" id="color-blue"
                                       <?= $customization['dial_color'] == 'blue' ? 'checked' : '' ?>>
                                <label for="color-blue" class="color-circle" style="background: #1e40af;"></label>
                            </div>
                            <div class="color-option">
                                <input type="radio" name="dial_color" value="green" id="color-green"
                                       <?= $customization['dial_color'] == 'green' ? 'checked' : '' ?>>
                                <label for="color-green" class="color-circle" style="background: #166534;"></label>
                            </div>
                            <div class="color-option">
                                <input type="radio" name="dial_color" value="gold" id="color-gold"
                                       <?= $customization['dial_color'] == 'gold' ? 'checked' : '' ?>>
                                <label for="color-gold" class="color-circle" style="background: linear-gradient(135deg, #ffd700, #ffed4e);"></label>
                            </div>
                        </div>
                    </div>

                    <!-- Strap Material -->
                    <div class="form-group">
                        <label>Strap Material</label>
                        <p class="description">Select your preferred strap type</p>
                        <div class="options-grid">
                            <div class="option-card">
                                <input type="radio" name="strap_material" value="leather" id="strap-leather"
                                       <?= $customization['strap_material'] == 'leather' ? 'checked' : '' ?>>
                                <label for="strap-leather" class="option-label">
                                    <div class="option-icon">🧳</div>
                                    <div class="option-name">Leather</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="strap_material" value="metal" id="strap-metal"
                                       <?= $customization['strap_material'] == 'metal' ? 'checked' : '' ?>>
                                <label for="strap-metal" class="option-label">
                                    <div class="option-icon">⛓️</div>
                                    <div class="option-name">Metal</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="strap_material" value="rubber" id="strap-rubber"
                                       <?= $customization['strap_material'] == 'rubber' ? 'checked' : '' ?>>
                                <label for="strap-rubber" class="option-label">
                                    <div class="option-icon">🏋️</div>
                                    <div class="option-name">Rubber</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="strap_material" value="canvas" id="strap-canvas"
                                       <?= $customization['strap_material'] == 'canvas' ? 'checked' : '' ?>>
                                <label for="strap-canvas" class="option-label">
                                    <div class="option-icon">🎨</div>
                                    <div class="option-name">Canvas</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Case Size -->
                    <div class="form-group">
                        <label>Case Size</label>
                        <p class="description">Choose the diameter of the watch case</p>
                        <div class="options-grid">
                            <div class="option-card">
                                <input type="radio" name="case_size" value="38mm" id="size-38"
                                       <?= $customization['case_size'] == '38mm' ? 'checked' : '' ?>>
                                <label for="size-38" class="option-label">
                                    <div class="option-icon">⭕</div>
                                    <div class="option-name">38mm</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="case_size" value="42mm" id="size-42"
                                       <?= $customization['case_size'] == '42mm' ? 'checked' : '' ?>>
                                <label for="size-42" class="option-label">
                                    <div class="option-icon">🔵</div>
                                    <div class="option-name">42mm</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="case_size" value="45mm" id="size-45"
                                       <?= $customization['case_size'] == '45mm' ? 'checked' : '' ?>>
                                <label for="size-45" class="option-label">
                                    <div class="option-icon">🟣</div>
                                    <div class="option-name">45mm</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Engraving -->
                    <div class="form-group">
                        <label for="engraving">Custom Engraving (Optional)</label>
                        <p class="description">Add a personal message on the case back (Max 30 characters)</p>
                        <input type="text" id="engraving" name="engraving_text" 
                               maxlength="30" placeholder="e.g., Forever Yours"
                               value="<?= htmlspecialchars($customization['engraving_text']) ?>">
                    </div>

                    <!-- Warranty -->
                    <div class="form-group">
                        <label>Extended Warranty</label>
                        <p class="description">Protect your investment with extended coverage</p>
                        <div class="options-grid">
                            <div class="option-card">
                                <input type="radio" name="warranty" value="2-year" id="warranty-2"
                                       <?= $customization['warranty'] == '2-year' ? 'checked' : '' ?>>
                                <label for="warranty-2" class="option-label">
                                    <div class="option-icon">🛡️</div>
                                    <div class="option-name">2 Years</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="warranty" value="5-year" id="warranty-5"
                                       <?= $customization['warranty'] == '5-year' ? 'checked' : '' ?>>
                                <label for="warranty-5" class="option-label">
                                    <div class="option-icon">🏆</div>
                                    <div class="option-name">5 Years</div>
                                </label>
                            </div>
                            <div class="option-card">
                                <input type="radio" name="warranty" value="lifetime" id="warranty-lifetime"
                                       <?= $customization['warranty'] == 'lifetime' ? 'checked' : '' ?>>
                                <label for="warranty-lifetime" class="option-label">
                                    <div class="option-icon">💎</div>
                                    <div class="option-name">Lifetime</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">💾 Save Customization</button>
                </form>
            </div>

            <!-- Preview Section -->
            <div class="preview-section">
                <h3 class="preview-title">Your Custom Watch</h3>
                <div class="watch-preview">
                    <div class="watch-icon">⌚</div>
                </div>
                <div class="preview-details">
                    <div class="preview-item">
                        <span class="preview-label">Dial Color:</span>
                        <span class="preview-value" id="preview-dial"><?= ucfirst($customization['dial_color']) ?></span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Strap Material:</span>
                        <span class="preview-value" id="preview-strap"><?= ucfirst($customization['strap_material']) ?></span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Case Size:</span>
                        <span class="preview-value" id="preview-size"><?= $customization['case_size'] ?></span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Engraving:</span>
                        <span class="preview-value" id="preview-engraving">
                            <?= $customization['engraving_text'] ? htmlspecialchars($customization['engraving_text']) : 'None' ?>
                        </span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Warranty:</span>
                        <span class="preview-value" id="preview-warranty"><?= ucfirst($customization['warranty']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time preview updates
        const form = document.getElementById('customizeForm');
        
        form.addEventListener('change', function(e) {
            const name = e.target.name;
            const value = e.target.value;
            
            if (name === 'dial_color') {
                document.getElementById('preview-dial').textContent = value.charAt(0).toUpperCase() + value.slice(1);
            } else if (name === 'strap_material') {
                document.getElementById('preview-strap').textContent = value.charAt(0).toUpperCase() + value.slice(1);
            } else if (name === 'case_size') {
                document.getElementById('preview-size').textContent = value;
            } else if (name === 'warranty') {
                document.getElementById('preview-warranty').textContent = value.charAt(0).toUpperCase() + value.slice(1);
            }
        });
        
        // Update engraving preview
        document.getElementById('engraving').addEventListener('input', function(e) {
            const value = e.target.value;
            document.getElementById('preview-engraving').textContent = value || 'None';
        });
    </script>
</body>
</html>