<?php
class Student {
    private $studentName;
    private $studentID;

    public function __construct($studentName, $studentID) {
        $this->studentName = $studentName;
        $this->studentID = $studentID;
    }

    public function getStudentName() { return $this->studentName; }
    public function setStudentName($studentName) { $this->studentName = $studentName; }

    public function getStudentID() { return $this->studentID; }
    public function setStudentID($studentID) { $this->studentID = $studentID; }
}

class Course {
    private $courseName;
    private $courseFee;

    public function __construct($courseName, $courseFee) {
        $this->courseName = $courseName;
        $this->courseFee = $courseFee;
    }

    public function getCourseName() { return $this->courseName; }
    public function setCourseName($courseName) { $this->courseName = $courseName; }

    public function getCourseFee() { return $this->courseFee; }
    public function setCourseFee($courseFee) { $this->courseFee = $courseFee; }
}

class Enrollment {
    private $student;
    private $course;

    public function __construct(Student $student, Course $course) {
        $this->student = $student;
        $this->course = $course;
    }

    public function getStudent() { return $this->student; }
    public function setStudent(Student $student) { $this->student = $student; }

    public function getCourse() { return $this->course; }
    public function setCourse(Course $course) { $this->course = $course; }
}

session_start();

if (!isset($_SESSION['enrollments'])) {
    $_SESSION['enrollments'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentName = $_POST['studentName'] ?? '';
    $studentID = $_POST['studentID'] ?? '';
    $courseName = $_POST['courseName'] ?? '';
    $courseFee = $_POST['courseFee'] ?? 0;
    
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $student = new Student($studentName, $studentID);
        $course = new Course($courseName, $courseFee);
        $enrollment = new Enrollment($student, $course);
        
        $_SESSION['enrollments'][] = $enrollment;
        
    } elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        $id = (int)$_POST['record_id'];
        
        if (isset($_SESSION['enrollments'][$id])) {
            $enrollment = $_SESSION['enrollments'][$id];
            
            $enrollment->getStudent()->setStudentName($studentName);
            $enrollment->getStudent()->setStudentID($studentID);
            $enrollment->getCourse()->setCourseName($courseName);
            $enrollment->getCourse()->setCourseFee($courseFee);
        }
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$editRecord = null;
$editId = null;

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        if (isset($_SESSION['enrollments'][$id])) {
            unset($_SESSION['enrollments'][$id]);
            $_SESSION['enrollments'] = array_values($_SESSION['enrollments']);
        }
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
        
    } elseif ($_GET['action'] === 'edit' && isset($_GET['id'])) {
        $editId = (int)$_GET['id'];
        if (isset($_SESSION['enrollments'][$editId])) {
            $editRecord = $_SESSION['enrollments'][$editId];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Center Enrollment System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; max-width: 400px; }
        input[type="text"], input[type="number"] { width: 100%; margin-bottom: 10px; padding: 5px; box-sizing: border-box;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #aaa; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .actions a { margin-right: 10px; text-decoration: none; color: blue; }
        .actions a.delete { color: red; }
    </style>
</head>
<body>

    <h2>Enrollment</h2>

    <form method="POST" action="">
        <h3><?= $editRecord ? 'Edit Enrollment Record ' . $editId : 'Add New Enrollment' ?></h3>
        
        <input type="hidden" name="action" value="<?= $editRecord ? 'update' : 'add' ?>">
        <?php if ($editRecord): ?>
            <input type="hidden" name="record_id" value="<?= $editId ?>">
        <?php endif; ?>

        <label>Student Name:</label>
        <input type="text" name="studentName" required value="<?= $editRecord ? htmlspecialchars($editRecord->getStudent()->getStudentName()) : '' ?>">

        <label>Student ID:</label>
        <input type="text" name="studentID" required value="<?= $editRecord ? htmlspecialchars($editRecord->getStudent()->getStudentID()) : '' ?>">

        <label>Course Name:</label>
        <input type="text" name="courseName" required value="<?= $editRecord ? htmlspecialchars($editRecord->getCourse()->getCourseName()) : '' ?>">

        <label>Course Fee:</label>
        <input type="number" step="0.01" name="courseFee" required value="<?= $editRecord ? htmlspecialchars($editRecord->getCourse()->getCourseFee()) : '' ?>">

        <button type="submit"><?= $editRecord ? 'Update Record' : 'Add Record' ?></button>
        <?php if ($editRecord): ?>
            <a href="index.php"><button type="button">Cancel</button></a>
        <?php endif; ?>
    </form>

    <h3>Enrollment Records</h3>
    <table>
        <thead>
            <tr>
                <th>Record Index</th>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Course Name</th>
                <th>Course Fee</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($_SESSION['enrollments'])): ?>
                <tr><td colspan="6">No enrollments found.</td></tr>
            <?php else: ?>
                <?php foreach ($_SESSION['enrollments'] as $index => $enrollment): ?>
                    <tr>
                        <td><?= $index ?></td>
                        <td><?= htmlspecialchars($enrollment->getStudent()->getStudentID()) ?></td>
                        <td><?= htmlspecialchars($enrollment->getStudent()->getStudentName()) ?></td>
                        <td><?= htmlspecialchars($enrollment->getCourse()->getCourseName()) ?></td>
                        <td><?= htmlspecialchars($enrollment->getCourse()->getCourseFee()) ?></td>
                        <td class="actions">
                            <a href="?action=edit&id=<?= $index ?>">Edit</a>
                            <a href="?action=delete&id=<?= $index ?>" class="delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>