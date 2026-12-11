<?php
namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\SitterModel;
use App\Models\UserModel;
use App\Services\BookingCalculator;
use App\Support\Flash;
use App\Support\Security;
use App\Validators\FormValidator;
use PDO;

class BookingController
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

    private function guardParent(): void
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'parent') {
            header('Location: index.php?route=login');
            exit;
        }
    }

    public function index(): void
    {
        $this->guardParent();
        $sitters    = $this->sitters->searchAvailable('');
        $myBookings = $this->bookings->getForParentUser((int)$_SESSION['user_id']);

        $pageTitle = 'Bookings | BabySit System';
        require __DIR__ . '/../../includes/header.php';
        require __DIR__ . '/../../pages/bookings.php';
        require __DIR__ . '/../../includes/footer.php';
        Flash::clearOld();
    }

    public function create(): void
    {
        $this->guardParent();
        if (!Security::checkCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF token invalid.');
        }

        Flash::setOld([
            'sitter_id'  => (string)($_POST['sitter_id'] ?? ''),
            'start_time' => (string)($_POST['start_time'] ?? ''),
            'end_time'   => (string)($_POST['end_time'] ?? ''),
        ]);

        $errors   = FormValidator::booking($_POST);
        $sitterId = (int)($_POST['sitter_id'] ?? 0);
        $sitter   = $this->sitters->findAvailableById($sitterId);

        if (!$sitter) {
            $errors[] = 'Babysitter is not available.';
        }

        $parentId = $this->users->getParentIdByUserId((int)$_SESSION['user_id']);
        if (!$parentId) {
            $errors[] = 'Parent profile not found.';
        }

        if (!empty($errors)) {
            Flash::set('error', implode(' ', $errors));
            header('Location: index.php?route=bookings');
            exit;
        }

        $start = trim($_POST['start_time']);
        $end   = trim($_POST['end_time']);
        $total = BookingCalculator::computeTotal($start, $end, (float)$sitter['hourly_rate']);

        $this->bookings->create($sitterId, $parentId, $start, $end, $total);
        Flash::clearOld();
        Flash::set('success', 'Booking saved! Total: $' . number_format($total, 2));
        header('Location: index.php?route=bookings');
        exit;
    }
}