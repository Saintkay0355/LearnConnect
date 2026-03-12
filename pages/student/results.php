<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require student login
requireRole('student');

// Get filter parameters
$selected_term = $_GET['term'] ?? '';
$selected_session = $_GET['session'] ?? '';

// Get available terms and sessions for this student
try {
    $stmt = $pdo->prepare("SELECT DISTINCT term, session FROM student_results WHERE student_id = ? ORDER BY session DESC, term");
    $stmt->execute([$_SESSION['user_id']]);
    $available_filters = $stmt->fetchAll();
    
    // Extract unique terms and sessions
    $terms = [];
    $sessions = [];
    foreach ($available_filters as $filter) {
        if (!in_array($filter['term'], $terms)) {
            $terms[] = $filter['term'];
        }
        if (!in_array($filter['session'], $sessions)) {
            $sessions[] = $filter['session'];
        }
    }
} catch (PDOException $e) {
    $terms = [];
    $sessions = [];
}

// Build query for results
$query = "
    SELECT sr.*, u.first_name as staff_first_name, u.last_name as staff_last_name
    FROM student_results sr
    LEFT JOIN users u ON sr.uploaded_by = u.id
    WHERE sr.student_id = ?
";
$params = [$_SESSION['user_id']];

if ($selected_term) {
    $query .= " AND sr.term = ?";
    $params[] = $selected_term;
}

if ($selected_session) {
    $query .= " AND sr.session = ?";
    $params[] = $selected_session;
}

$query .= " ORDER BY sr.session DESC, sr.term, sr.subject";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
} catch (PDOException $e) {
    $results = [];
}

// Calculate statistics
$total_subjects = count($results);
$total_score = 0;
$grade_counts = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0, 'F' => 0];

foreach ($results as $result) {
    $total_score += $result['total_score'];
    if (isset($grade_counts[$result['grade']])) {
        $grade_counts[$result['grade']]++;
    }
}

$average_score = $total_subjects > 0 ? $total_score / $total_subjects : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results | Student Portal</title>
    
    <?php include '../../includes/portal_styles.php'; ?>
    
    <style>
        .results-container {
            background: linear-gradient(135deg, #fff7ed, #fef3c7);
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 15px 35px rgba(251, 146, 60, 0.15);
            border: 2px solid rgba(251, 146, 60, 0.2);
        }

        .filter-card {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(14, 165, 233, 0.1);
            border: 2px solid rgba(14, 165, 233, 0.15);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        
        .results-table {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            border: 2px solid rgba(99, 102, 241, 0.1);
        }

        .table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1.2rem;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 1.2rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            font-weight: 500;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, #fef7ff, #f3e8ff);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        .grade-badge {
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .grade-A { background: linear-gradient(135deg, #10b981, #059669); color: white; }
        .grade-B { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; }
        .grade-C { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
        .grade-D { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
        .grade-E { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; }
        .grade-F { background: linear-gradient(135deg, #6b7280, #4b5563); color: white; }
        
        .score-bar {
            height: 12px;
            background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 0.5rem;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .score-fill {
            height: 100%;
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1);
            transition: width 0.8s ease;
            border-radius: 10px;
            position: relative;
        }

        .score-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .no-results {
            text-align: center;
            padding: 4rem;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            border-radius: 25px;
            color: #92400e;
        }

        .filter-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .filter-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/student_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">My Academic Results</h1>
                    <p class="dashboard-subtitle">View your academic performance and progress</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="text-white">
                        <i class="fas fa-chart-bar me-2"></i>Academic Performance
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container my-5">
        <!-- Filters -->
        <div class="filter-card" data-aos="fade-up">
            <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Filter Results</h5>
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select class="form-select" name="term">
                        <option value="">All Terms</option>
                        <?php foreach ($terms as $term): ?>
                            <option value="<?php echo htmlspecialchars($term); ?>" 
                                    <?php echo ($selected_term === $term) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($term); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="session">
                        <option value="">All Sessions</option>
                        <?php foreach ($sessions as $session): ?>
                            <option value="<?php echo htmlspecialchars($session); ?>" 
                                    <?php echo ($selected_session === $session) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($session); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn filter-btn">
                        <i class="fas fa-search me-2"></i>Filter
                    </button>
                    <a href="results.php" class="btn btn-outline-secondary ms-2">
                        <i class="fas fa-times me-2"></i>Clear
                    </a>
                </div>
            </form>
        </div>

        <?php if (!empty($results)): ?>
            <!-- Statistics -->
            <div class="stats-grid" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_subjects; ?></div>
                    <div class="stat-label">Total Subjects</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($average_score, 1); ?>%</div>
                    <div class="stat-label">Average Score</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $grade_counts['A'] + $grade_counts['B']; ?></div>
                    <div class="stat-label">A & B Grades</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $grade_counts['F']; ?></div>
                    <div class="stat-label">Failed Subjects</div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="results-table" data-aos="fade-up" data-aos-delay="200">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>Term</th>
                            <th>Session</th>
                            <th>CA Score</th>
                            <th>Exam Score</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $result): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($result['subject']); ?></strong>
                                    <?php if ($result['remarks']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($result['remarks']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($result['class_level']); ?></td>
                                <td><?php echo htmlspecialchars($result['term']); ?></td>
                                <td><?php echo htmlspecialchars($result['session']); ?></td>
                                <td><?php echo number_format($result['ca_score'], 1); ?>/40</td>
                                <td><?php echo number_format($result['exam_score'], 1); ?>/60</td>
                                <td>
                                    <strong><?php echo number_format($result['total_score'], 1); ?>/100</strong>
                                    <div class="score-bar">
                                        <div class="score-fill" style="width: <?php echo $result['total_score']; ?>%"></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="grade-badge grade-<?php echo $result['grade']; ?>">
                                        <?php echo $result['grade']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $performance = '';
                                    if ($result['total_score'] >= 80) $performance = 'Excellent';
                                    elseif ($result['total_score'] >= 70) $performance = 'Very Good';
                                    elseif ($result['total_score'] >= 60) $performance = 'Good';
                                    elseif ($result['total_score'] >= 50) $performance = 'Fair';
                                    elseif ($result['total_score'] >= 40) $performance = 'Pass';
                                    else $performance = 'Fail';
                                    ?>
                                    <small class="text-muted"><?php echo $performance; ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="results-container" data-aos="fade-up">
                <div class="no-results">
                    <i class="fas fa-chart-line fa-4x mb-3 text-muted"></i>
                    <h4>No Results Found</h4>
                    <p>No academic results have been uploaded for you yet. Please check back later or contact your teachers.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>
</body>
</html>
