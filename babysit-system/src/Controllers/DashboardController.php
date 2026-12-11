<?php
namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\SitterModel;
use App\Models\UserModel;
use App\Support\Flash;
use App\Support\Security;
use App\Validators\FormValidator;
use PDO;
use PDOException;

class DashboardController
{
    private SitterModel $sitters;
    private BookingModel $bookings;
    private UserModel $users;

    public function __construct(PDO $pdo)
    {
        $this->sitters  = new SitterModel($pdo);
        $this->bookings = new BookingModel($pdo);
        $this->users    = new UserModel($pdo);
    }

    private function guardSitter(): void
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'sitter') {
            header('Location: index.php?route=login');
            exit;
        }
    }

    public function index(): void
    {
        $this->guardSitter();
        $editSitter = null;
        if (!empty($_GET['edit_id'])) {
            $editSitter = $this->sitters->findById((int)$_GET['edit_id']);
        }

        $sitters  = $this->sitters->getAll('sitter_id');
        $bookings = $this->bookings->getAll();
        $parents  = $this->users->getAllParents();

        $pageTitle = 'Sitter Dashboard | BabySit System';
        require __DIR__ . '/../../includes/header.php';
        require __DIR__ . '/../../pages/dashboard.php';
        require __DIR__ . '/../../includes/footer.php';
    }

    public function handlePost(): void
    {
        $this->guardSitter();
        if (!Security::checkCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF token invalid.');
        }

        $action = $_POST['action'] ?? '';
        $userId = (int)$_SESSION['user_id'];

        if ($action === 'add_sitter' || $action === 'edit_sitter') {
            $errors = FormValidator::sitter($_POST);
            if (!empty($errors)) {
                Flash::set('error', implode(' ', $errors));
                header('Location: index.php?route=dashboard');
                exit;
            }

            $name  = trim($_POST['full_name']);
            $phone = trim($_POST['phone']);
            $rate  = (float)$_POST['hourly_rate'];
            $exp   = (int)$_POST['experience_years'];
            $avail = isset($_POST['is_available']) ? 1 : 0;

            if ($action === 'add_sitter') {
                $this->sitters->add($userId, $name, $phone, $rate, $exp, $avail);
                Flash::set('success', 'Babysitter added.');
            } else {
                $sitterId = (int)($_POST['sitter_id'] ?? 0);
                $this->sitters->edit($sitterId, $name, $phone, $rate, $exp, $avail);
                Flash::set('success', 'Babysitter updated.');
            }
            header('Location: index.php?route=dashboard');
            exit;
        }

        // Sitter cannot delete a babysitter who has a booking from a parent
        if ($action === 'delete_sitter') {
            $sitterId = (int)($_POST['sitter_id'] ?? 0);
            if ($this->bookings->countForSitter($sitterId) > 0) {
                Flash::set('error', 'Cannot delete babysitter because a parent has booked them.');
                header('Location: index.php?route=dashboard');
                exit;
            }

            try {
                $this->sitters->remove($sitterId);
                Flash::set('success', 'Babysitter deleted.');
            } catch (PDOException $e) {
                Flash::set('error', 'Cannot delete babysitter because they have existing bookings.');
            }
            header('Location: index.php?route=dashboard');
            exit;
        }

        if ($action === 'update_status') {
            $bookingId = (int)($_POST['booking_id'] ?? 0);
            $status    = $_POST['status'] ?? 'Pending';
            $allowed   = ['Pending', 'Confirmed', 'Paid', 'Cancelled'];
            if ($bookingId > 0 && in_array($status, $allowed, true)) {
                $this->bookings->updateStatus($bookingId, $status);
                Flash::set('success', 'Booking status updated.');
            }
            header('Location: index.php?route=dashboard');
            exit;
        }

        if ($action === 'delete_booking') {
            $bookingId = (int)($_POST['booking_id'] ?? 0);
            if ($bookingId > 0) {
                $this->bookings->remove($bookingId);
                Flash::set('success', 'Booking deleted.');
            }
            header('Location: index.php?route=dashboard');
            exit;
        }

        // Delete a single parent; related bookings are removed automatically via ON DELETE CASCADE
        if ($action === 'delete_parent') {
            $parentId = (int)($_POST['parent_id'] ?? 0);
            if ($parentId <= 0) {
                Flash::set('error', 'Invalid parent ID.');
                header('Location: index.php?route=dashboard');
                exit;
            }

            try {
                if ($this->users->deleteParent($parentId)) {
                    Flash::set('success', 'Parent deleted and their related bookings were removed.');
                } else {
                    Flash::set('error', 'Could not delete parent.');
                }
            } catch (PDOException $e) {
                Flash::set('error', 'Unable to delete parent.');
            }
            header('Location: index.php?route=dashboard');
            exit;
        }

        // Delete all parents; related bookings are removed automatically via ON DELETE CASCADE
        if ($action === 'delete_all_parents') {
            try {
                $count = $this->users->deleteAllParents();
                Flash::set('success', $count . ' parent(s) deleted along with their related bookings.');
            } catch (PDOException $e) {
                Flash::set('error', 'Unable to delete all parents.');
            }
            header('Location: index.php?route=dashboard');
            exit;
        }
}
}