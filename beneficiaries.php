<?php
session_start();
require_once 'config.php';
$conn = getDBConnection();

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get available years for filter
$years_query = "SELECT DISTINCT year FROM beneficiaries ORDER BY year DESC";
$years_result = $conn->query($years_query);
$available_years = [];
if ($years_result && $years_result->num_rows > 0) {
    while ($year = $years_result->fetch_assoc()) {
        $available_years[] = $year['year'];
    }
}

// Handle search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where_clause = "WHERE 1=1";
if ($search !== '') {
    $where_clause .= " AND (CONCAT(surname, ' ', other_names) LIKE '%$search%' OR phone_no LIKE '%$search%' OR appid LIKE '%$search%')";
}

// Fetch all beneficiaries
$sql = "SELECT id, surname, other_names, gender, phone_no, level, contact_address, status, year, appid, passport_photo, latest_result
        FROM beneficiaries
        $where_clause
        ORDER BY year DESC";
$result = $conn->query($sql);
$beneficiaries = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $beneficiaries[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BANDEF Beneficiaries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="images/scholarship.png" type="image/x-icon">
    <style>
        :root {
            --primary-color: #7c3aed;
            --accent-color: #facc15;
            --hover-color: #ec4899;
            --text-color: #1f2937;
            --bright-button: #ff4d94;
            --bright-button-hover: #c026d3;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #fff;
            min-height: 100vh;
            padding-top: 80px;
        }
        
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(74, 21, 117, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            padding: 1rem 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar-brand i { 
            font-size: 2.2rem; 
            color: var(--accent-color); 
        }
        
        .navbar-brand span { 
            font-family: 'Playfair Display', serif; 
            font-size: 1.9rem; 
            font-weight: 700; 
            color: #fff; 
        }
        
        .nav-link { 
            font-size: 1.1rem; 
            font-weight: 600; 
            color: var(--accent-color) !important; 
            margin: 0 25px; 
        }
        
        .btn-home {
            background: var(--bright-button);
            border-color: var(--bright-button);
            color: white !important;
            font-weight: 600;
            padding: 9px 25px;
            font-size: 1rem;
            border-radius: 6px;
            border: 2px solid;
            text-decoration: none;
        }
        
        .btn-home:hover {
            background: var(--bright-button-hover);
            border-color: var(--bright-button-hover);
            color: white !important;
        }
        
        .search-container {
            max-width: 600px;
            margin: 0 auto 2rem;
        }
        
        .search-input {
            padding: 12px 18px;
            border-radius: 25px;
            border: 2px solid #10b981;
            outline: none;
            background-color: #fff;
            color: #333;
            width: 100%;
        }
        
        .beneficiary-card {
            background: #ffffff;
            color: #333;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            margin-bottom: 20px;
        }
        
        .beneficiary-card:hover {
            transform: scale(1.03);
        }
        
        .photo-container {
            width: 120px;
            height: 120px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #800080;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }
        
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
        }
        
        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: purple;
        }
        
        .photo-placeholder i {
            font-size: 50px;
            color: #fff;
        }
        
        .card-title {
            font-weight: 700;
            color: #3b82f6;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .card-text p {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .card-text i {
            color: #3b82f6;
            width: 20px;
        }
        
        .btn-view {
            background: rgb(57, 108, 184);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-view:hover {
            background: purple;
            transform: scale(1.05);
            color: white;
        }
        
        .year-badge {
            background-color: #3b82f6;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.9em;
            font-weight: 600;
        }
        
        .graduate-badge {
            padding: 0.25em 0.8em;
            font-size: 0.95em;
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            background-color: #10b981;
            color: white;
        }
        
        .modal-content {
            background: #ffffff;
            color: #333;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            border: none;
        }
        
        .modal-header {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
        }
        
        .modal-title {
            color: #333;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .modal-profile {
            text-align: center;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .modal-profile img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #800080;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        .modal-profile .photo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 4px solid #800080;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            background: purple;
            margin: 0 auto;
        }
        
        .modal-profile .photo-placeholder i {
            font-size: 80px;
            color: #fff;
        }
        
        .student-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }
        
        .student-details p {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .student-details strong {
            color: #3b82f6;
            font-weight: 600;
            min-width: 150px;
        }
        
        .result-attachment {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 1rem;
        }
        
        .result-attachment a {
            color: #3b82f6;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
        }
        
        .result-attachment a:hover {
            color: purple;
        }
        
        @media (max-width: 768px) {
            body { padding-top: 70px; }
            .student-details strong { min-width: auto; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hands-holding-circle"></i>
                <span>BANDEF</span>
            </a>
            <div class="d-flex">
                <a href="index.php" class="btn btn-home">
                    <i class="fas fa-home me-2"></i>Back to Home
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="text-center mb-4" style="color: var(--accent-color); font-family: 'Playfair Display', serif;">
            BANDEF Scholarship Beneficiaries
        </h1>
        
        <div class="search-container">
            <input type="text" class="search-input" id="searchInput" 
                   placeholder="Search by name, phone, or ID..." 
                   value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="row g-4" id="beneficiaries-list">
            <?php if (!empty($beneficiaries)): ?>
                <?php foreach ($beneficiaries as $row): ?>
                    <?php
                        $fullname = htmlspecialchars($row['surname'] . ' ' . $row['other_names']);
                        $year = htmlspecialchars($row['year']);
                        $level = htmlspecialchars($row['level'] ?? 'N/A');
                        $status = htmlspecialchars($row['status'] ?? 'N/A');
                        $appid = htmlspecialchars($row['appid'] ?? 'N/A');
                        $has_valid_photo = !empty($row['passport_photo']) && file_exists($row['passport_photo']);
                        $passport_photo = $has_valid_photo ? htmlspecialchars($row['passport_photo']) : '';
                        $latest_result = !empty($row['latest_result']) && file_exists($row['latest_result'])
                             ? htmlspecialchars($row['latest_result'])
                             : null;
                    ?>
                    <div class="col-12 col-sm-6 col-lg-4 beneficiary"
                          data-name="<?= strtolower($fullname) ?>"
                          data-year="<?= htmlspecialchars($year) ?>"
                          data-status="<?= strtolower($status) ?>"
                          data-phone="<?= strtolower(htmlspecialchars($row['phone_no'] ?? '')) ?>"
                          data-appid="<?= strtolower($appid) ?>">
                        <div class="beneficiary-card">
                            <div class="photo-container">
                                <?php if ($has_valid_photo): ?>
                                    <img src="<?= $passport_photo ?>" alt="<?= $fullname ?>" class="beneficiary-photo">
                                <?php else: ?>
                                    <div class="photo-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title"><?= $fullname ?></h5>
                            <div class="card-text">
                                <p><i class="fas fa-id-card"></i> <?= $appid ?></p>
                                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($row['phone_no'] ?? 'N/A') ?></p>
                                <p><i class="fas fa-graduation-cap"></i> Level: <?= $level ?></p>
                                <p><i class="fas fa-check-circle"></i> Status: 
                                    <?php if (strtolower($status) === 'graduate'): ?>
                                        <span class="graduate-badge">Graduate</span>
                                    <?php else: ?>
                                        <?= $status ?>
                                    <?php endif; ?>
                                </p>
                                <p><i class="fas fa-calendar"></i> Year: <span class="year-badge"><?= $year ?></span></p>
                                <?php if ($latest_result): ?>
                                    <p>
                                        <i class="fas fa-file-alt"></i>
                                        <a href="<?= $latest_result ?>" target="_blank" class="text-primary">
                                            View Result
                                        </a>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <button type="button" class="btn btn-view"
                                     onclick="viewDetails(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No beneficiaries found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">
                        <i class="fas fa-user me-2"></i>
                        <span id="modalBeneficiaryName"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-profile">
                        <div id="modalPhotoContainer"></div>
                        <div class="badge bg-primary" id="modalAppId"></div>
                        <div class="badge bg-success" id="modalStatus"></div>
                    </div>

                    <div class="student-details">
                        <p><strong>Surname:</strong> <span id="modalSurname"></span></p>
                        <p><strong>Other Names:</strong> <span id="modalOtherNames"></span></p>
                        <p><strong>Gender:</strong> <span id="modalGender"></span></p>
                        <p><strong>Phone Number:</strong> <span id="modalPhone"></span></p>
                        <p><strong>Contact Address:</strong> <span id="modalAddress"></span></p>
                        <p><strong>Level:</strong> <span id="modalLevel"></span></p>
                        <p><strong>Status:</strong> <span id="modalStatusDetail"></span></p>
                        <p><strong>Year:</strong> <span id="modalYear"></span></p>
                        <div class="result-attachment" id="modalResult">
                            <a href="#" class="document-link" target="_blank">
                                <i class="fas fa-file-pdf"></i>
                                View Latest Result
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const beneficiaries = document.querySelectorAll('.beneficiary');
            let visibleCount = 0;

            beneficiaries.forEach(function(beneficiary) {
                const name = beneficiary.dataset.name || '';
                const phone = beneficiary.dataset.phone || '';
                const appid = beneficiary.dataset.appid || '';
                const status = beneficiary.dataset.status || '';

                const searchText = `${name} ${phone} ${appid} ${status}`.toLowerCase();
                const matches = searchTerm === '' || searchText.includes(searchTerm);

                if (matches) {
                    beneficiary.style.display = 'block';
                    visibleCount++;
                } else {
                    beneficiary.style.display = 'none';
                }
            });

            // Show no results message if needed
            const existingNoResults = document.getElementById('noResults');
            if (existingNoResults) {
                existingNoResults.remove();
            }

            if (visibleCount === 0 && searchTerm !== '') {
                const noResultsDiv = document.createElement('div');
                noResultsDiv.id = 'noResults';
                noResultsDiv.className = 'col-12';
                noResultsDiv.innerHTML = '<p class="text-center">No beneficiaries found matching your search criteria.</p>';
                document.getElementById('beneficiaries-list').appendChild(noResultsDiv);
            }
        });

        // View details function
        function viewDetails(data) {
            const beneficiaryData = typeof data === 'string' ? JSON.parse(data) : data;
            
            document.getElementById('modalBeneficiaryName').textContent = 
                (beneficiaryData.surname || 'N/A') + ' ' + (beneficiaryData.other_names || 'N/A');
            
            const hasValidPhoto = beneficiaryData.passport_photo && beneficiaryData.passport_photo !== '' &&
                                  beneficiaryData.passport_photo !== 'null';
            
            const photoContainer = document.getElementById('modalPhotoContainer');
            photoContainer.innerHTML = '';
            
            if (hasValidPhoto) {
                photoContainer.innerHTML = `<img src="${beneficiaryData.passport_photo}" alt="Beneficiary Photo" class="modal-photo">`;
            } else {
                photoContainer.innerHTML = `<div class="photo-placeholder"><i class="fas fa-user"></i></div>`;
            }

            document.getElementById('modalAppId').textContent = beneficiaryData.appid || 'N/A';
            document.getElementById('modalStatus').textContent = beneficiaryData.status || 'N/A';
            document.getElementById('modalSurname').textContent = beneficiaryData.surname || 'N/A';
            document.getElementById('modalOtherNames').textContent = beneficiaryData.other_names || 'N/A';
            document.getElementById('modalGender').textContent = beneficiaryData.gender || 'N/A';
            document.getElementById('modalPhone').textContent = beneficiaryData.phone_no || 'N/A';
            document.getElementById('modalAddress').textContent = beneficiaryData.contact_address || 'N/A';
            document.getElementById('modalLevel').textContent = beneficiaryData.level || 'N/A';
            document.getElementById('modalStatusDetail').textContent = beneficiaryData.status || 'N/A';
            document.getElementById('modalYear').textContent = beneficiaryData.year || 'N/A';

            const resultLink = document.querySelector('#modalResult .document-link');
            if (beneficiaryData.latest_result && beneficiaryData.latest_result !== '') {
                resultLink.href = beneficiaryData.latest_result;
                resultLink.style.display = 'flex';
            } else {
                resultLink.style.display = 'none';
            }

            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
