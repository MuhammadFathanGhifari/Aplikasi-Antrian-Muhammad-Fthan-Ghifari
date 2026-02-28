<?php
// simple front controller
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/KandidatController.php';
require_once __DIR__ . '/controllers/VotingController.php';

session_start();
$auth = new AuthController();
$kandidatCtrl = new KandidatController();
$votingCtrl = new VotingController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $_POST['username'];
            $pass = $_POST['password'];
            if ($auth->login($user, $pass)) {
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $error = 'Login gagal';
            }
        }
        include __DIR__ . '/views/login.php';
        break;
    case 'dashboard':
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $kandidatList = $kandidatCtrl->getAll();
        include __DIR__ . '/views/dashboard.php';
        break;
    case 'vote':
        // always load candidate list for the view
        $kandidatList = $kandidatCtrl->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
            $uid = $_SESSION['user']['id_user'];

            // validate kandidat input
            if (!isset($_POST['kandidat']) || empty($_POST['kandidat'])) {
                $error = 'Silakan pilih kandidat.';
                include __DIR__ . '/views/voting.php';
                break;
            }

            $kid = (int) $_POST['kandidat'];

            if (!$votingCtrl->hasVoted($uid)) {
                try {
                    $votingCtrl->vote($uid, $kid);
                    // refresh session user status if needed
                    if (isset($_SESSION['user'])) {
                        $_SESSION['user']['status_memilih'] = 1;
                    }
                    header('Location: index.php?action=hasil');
                    exit;
                } catch (Exception $e) {
                    $error = 'Terjadi kesalahan saat menyimpan suara.';
                }
            } else {
                $error = 'Anda sudah memilih.';
            }
        }

        include __DIR__ . '/views/voting.php';
        break;
    case 'hasil':
        $results = $votingCtrl->results();
        include __DIR__ . '/views/hasil.php';
        break;
    case 'logout':
        $auth->logout();
        header('Location: index.php?action=login');
        break;
    default:
        header('Location: index.php?action=login');
}
