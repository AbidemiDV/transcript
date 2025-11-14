<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/student_auth.php';
require_student_login();
require_once __DIR__ . '/../libs/fpdf186/fpdf.php';

$student_id = $_SESSION['student_id'];

// Fetch student details
$stmt = $pdo->prepare("SELECT s.name, s.matric_no, d.name AS department FROM students s LEFT JOIN departments d ON s.department_id = d.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found.");
}

// Fetch transcript data
$stmt = $pdo->prepare("
    SELECT r.level, r.semester, r.session, c.course_code, c.course_title, c.credit_load, r.score, r.grade
    FROM results r
    JOIN courses c ON r.course_id = c.id
    WHERE r.student_id = ?
    ORDER BY r.level, r.session, r.semester, c.course_code
");
$stmt->execute([$student_id]);
$results = $stmt->fetchAll();

// Group results by session, level, and semester
$grouped_results = [];
foreach ($results as $row) {
    $key = "{$row['session']} | {$row['level']} Level";
    $grouped_results[$key][$row['semester']][] = $row;
}

// Calculate summary info
$total_credit_points = 0;
$total_units = 0;
// Updated graduation logic
$has_400_second = false;

foreach ($results as $row) {
    
    if ((string)$row['level'] === '400' && strtolower($row['semester']) === 'second') {
        $has_400_second = true;
    }
  
}
$cgpa = $total_units ? round($total_credit_points / $total_units, 2) : 0;

// Create PDF
class PDF_Transcript extends FPDF {
    // Helper to rotate text
    function RotatedText($x, $y, $txt, $angle) {
        // Save current state
        $this->Rotate($angle, $x, $y);
        $this->Text($x, $y, $txt);
        $this->Rotate(0);
    }
    // Add rotate support
    function Rotate($angle, $x = -1, $y = -1) {
        if($x == -1)
            $x = $this->x;
        if($y == -1)
            $y = $this->y;
        if($this->angle != 0)
            $this->_out('Q');
        $this->angle = $angle;
        if($angle != 0) {
            $angle *= M_PI/180;
            $c = cos($angle);
            $s = sin($angle);
            $cx = $x * $this->k;
            $cy = ($this->h - $y) * $this->k;
            $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm', $c, $s, -$s, $c, $cx, $cy));
        }
    }
    var $angle = 0;
    function _endpage() {
        if($this->angle != 0) {
            $this->angle = 0;
            $this->_out('Q');
        }
        parent::_endpage();
    }

    function Header() {
        // Watermark (drawn first, rotated, very light gray)
        $this->SetFont('Arial', 'B', 45);
        $this->SetTextColor(230, 230, 230);
        $this->RotatedText(35, 150, 'STUDENT COPY', 45);
        $this->SetTextColor(0, 0, 0);

        // Only add logo and titles on the first page
        if ($this->PageNo() == 1) {
            // Logo
            $this->Image(__DIR__ . '/../assets/crescent_logo.png', 10, 8, 20);

            // Main Title
            $this->SetY(10);
            $this->SetFont('Arial', 'B', 14);
            $this->Cell(0, 7, 'CRESCENT UNIVERSITY, ABEOKUTA', 0, 1, 'C');
            $this->SetFont('Arial', '', 12);
            $this->Cell(0, 6, 'Citadel of Academic and Moral Excellence', 0, 1, 'C');
            $this->Ln(2);

            // Left block (VC, Registrar)
            $this->SetFont('Arial', '', 9);
            $this->SetXY(10, 28);
            $this->MultiCell(50, 5, "Vice-Chancellor\nProf. I. O. Gbajabiamila\n\nRegistrar\nBarr Z.A. Ajibola", 0, 'L');

            // Right block (Office of Registrar)
            $this->SetXY(150, 28);
            $this->SetFont('Arial', '', 9);
            $this->MultiCell(55, 5, "Office of Registrar\nP.M.B. 2104, Sapon\nAbeokuta, Ogun State\nGSM: 0803-064-473", 0, 'L');

            // Academic Record Title
            $this->SetY(53);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 7, "STUDENT'S ACADEMIC RECORD", 0, 1, 'C');
            $this->Ln(2);
        }
    }
    function Footer() {
        // Watermark (drawn first, rotated, very light gray)
        $this->SetFont('Arial', 'B', 45);
        $this->SetTextColor(230, 230, 230);
        $this->RotatedText(35, 230, 'STUDENT COPY', 45);
        $this->SetTextColor(0, 0, 0);

        // Page number
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF_Transcript();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);

// Student info row
$pdf->SetY(65);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(50, 7, 'NAME: ' . strtoupper($student['name']));
$pdf->Cell(55, 7, 'MATRIC NO.: ' . $student['matric_no']);
$pdf->Cell(0, 7, 'DEPT.: ' . $student['department'], 0, 1);
$pdf->Cell(50, 7, 'COLLEGE: Information and Communication Technology');
$pdf->Cell(55, 7, 'COURSE: Computer Science');
$pdf->Cell(0, 7, 'PHONE NUMBER:', 0, 1); // Placeholder for phone number
$pdf->Ln(2);

// Summary
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(70, 6, 'Cummulative Grade Point Average (CGPA):');
$pdf->Cell(30, 6, $cgpa, 0, 1);
$pdf->Cell(70, 6, 'Total Credit Points:');
$pdf->Cell(30, 6, $total_credit_points, 0, 1);
$pdf->Cell(70, 6, 'Total Number Unit Done:');
$pdf->Cell(30, 6, $total_units, 0, 1);
$pdf->Cell(70, 6, 'Remarks:');
// Graduation logic: must have 400L Second Semester AND no failed courses
$pdf->Cell(30, 6, 
    ($has_400_second) ? 'GRADUATED' : ($cgpa >= 1.5 ? 'NOT YET GRADUATED' : 'PROBATION'), 
    0, 1
);
$pdf->Ln(5);

// Table for each session/level and semester (aligned columns)
$col_widths = [12, 25, 15, 70, 20, 20];
foreach ($grouped_results as $term => $semesters) {
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(array_sum($col_widths), 7, "SESSION: $term", 0, 1, 'L');
    foreach ($semesters as $semester => $courses) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(array_sum($col_widths), 7, strtoupper($semester) . " SEMESTER", 0, 1, 'L');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell($col_widths[0], 7, 'S/N', 1, 0, 'C');
        $pdf->Cell($col_widths[1], 7, 'Code', 1, 0, 'C');
        $pdf->Cell($col_widths[2], 7, 'Unit', 1, 0, 'C');
        $pdf->Cell($col_widths[3], 7, 'Course Title', 1, 0, 'C');
        $pdf->Cell($col_widths[4], 7, 'Mark', 1, 0, 'C');
        $pdf->Cell($col_widths[5], 7, 'Grade', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $sn = 1;
        $semester_units = 0;
        $semester_points = 0;
        foreach ($courses as $course) {
            $pdf->Cell($col_widths[0], 7, $sn++, 1, 0, 'C');
            $pdf->Cell($col_widths[1], 7, $course['course_code'], 1, 0, 'C');
            $pdf->Cell($col_widths[2], 7, $course['credit_load'], 1, 0, 'C');
            $pdf->Cell($col_widths[3], 7, $course['course_title'], 1, 0, 'L');
            $pdf->Cell($col_widths[4], 7, $course['score'], 1, 0, 'C');
            $pdf->Cell($col_widths[5], 7, $course['grade'], 1, 1, 'C');
            // GPA calculation for semester
            $grade_points = ['A'=>5, 'B'=>4, 'C'=>3, 'D'=>2, 'E'=>1, 'F'=>0];
            $semester_units += $course['credit_load'];
            $semester_points += $course['credit_load'] * ($grade_points[$course['grade']] ?? 0);
        }
        // Semester GPA and total units
        $semester_gpa = $semester_units ? round($semester_points / $semester_units, 2) : 0;
        $pdf->SetFont('Arial', 'B', 9);
        // Merge the "Total Units" label and value into one cell, spanning the first four columns
        $pdf->Cell($col_widths[0] + $col_widths[1] + $col_widths[2] + $col_widths[3], 7, 'Total Units: ' . $semester_units, 1, 0, 'R');
        $pdf->Cell($col_widths[4], 7, 'GPA:', 1, 0, 'C');
        $pdf->Cell($col_widths[5], 7, $semester_gpa, 1, 1, 'C');
        $pdf->Ln(2);
    }
    $pdf->Ln(2);
}

// Grading key
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 7, 'KEY GRADES', 0, 1);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(25, 6, 'A = 70-100');
$pdf->Cell(45, 6, 'FIRST CLASS');
$pdf->Cell(40, 6, '4.50-5.00', 0, 1);
$pdf->Cell(25, 6, 'B = 60-69');
$pdf->Cell(45, 6, 'SECOND CLASS (Upper Division)');
$pdf->Cell(40, 6, '3.50-4.49', 0, 1);
$pdf->Cell(25, 6, 'C = 50-59');
$pdf->Cell(45, 6, 'SECOND CLASS (Lower Division)');
$pdf->Cell(40, 6, '2.40-3.49', 0, 1);
$pdf->Cell(25, 6, 'D = 45-49');
$pdf->Cell(45, 6, 'THIRD CLASS');
$pdf->Cell(40, 6, '1.50-2.39', 0, 1);
$pdf->Cell(25, 6, 'E = 40-44');
$pdf->Cell(45, 6, '', 0, 1);
$pdf->Cell(25, 6, 'F = 0-39');
$pdf->Cell(45, 6, '', 0, 1);
$pdf->Ln(5);

// Signature and stamp
$pdf->Ln(10);
$pdf->Cell(0, 7, '_________________________', 0, 1, 'L');
$pdf->Cell(0, 7, 'Registrar', 0, 1, 'L');
$pdf->Ln(10);
$pdf->Cell(0, 7, '_________________________', 0, 1, 'R');
$pdf->Cell(0, 7, 'Official Stamp', 0, 1, 'R');

// Output PDF
$pdf->Output('I', 'Transcript.pdf');
