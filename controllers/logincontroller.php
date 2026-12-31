
<?php
require_once 'core/turnstile_config.php';

class LoginController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("staffmodel");
    }

    public function index()
    {
        if (isset($_SESSION['staff_num'])) {

            if ($_SESSION['staff_role'] === 'Admin') {
                header("Location: " . BASE_URL);
            } else {
                header("Location: " . BASE_URL . "productcontroller");
            }

            exit;
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        require_once 'views/login.php';
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "logincontroller");
            exit;
        }

        // Verify Cloudflare Turnstile CAPTCHA
        $turnstileResponse = $_POST['cf-turnstile-response'] ?? '';

        if (empty($turnstileResponse)) {
            $_SESSION['login_error'] = "Please complete the CAPTCHA verification.";
            header("Location: " . BASE_URL . "logincontroller");
            exit;
        }

        $verifyData = [
            'secret' => TURNSTILE_SECRET_KEY,
            'response' => $turnstileResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ];

        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($verifyData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $verifyResult = curl_exec($ch);
        curl_close($ch);

        $captchaResult = json_decode($verifyResult, true);

        if (empty($captchaResult['success'])) {
            $_SESSION['login_error'] = "CAPTCHA verification failed. Please try again.";
            header("Location: " . BASE_URL . "logincontroller");
            exit;
        }

        $staffNum = trim($_POST['staff_num'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($staffNum === '' || $password === '') {
            $_SESSION['login_error'] = "Please enter your Staff ID and password.";
            header("Location: " . BASE_URL . "logincontroller");
            exit;
        }

        $staff = $this->model->findByUsername($staffNum);

        if (!$staff || $staff['fld_staff_password'] !== md5($password)) {
            $_SESSION['login_error'] = "Invalid Staff ID or password.";
            header("Location: " . BASE_URL . "logincontroller");
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['staff_num'] = $staff['fld_staff_num'];
        $_SESSION['staff_name'] = $staff['fld_staff_name'];
        $_SESSION['staff_email'] = $staff['fld_staff_email'];
        $_SESSION['staff_role'] = $staff['fld_staff_role'];

        // Redirect based on staff role
        if ($staff['fld_staff_role'] === 'Admin') {
            header("Location: " . BASE_URL);
        } else {
            header("Location: " . BASE_URL . "productcontroller");
        }

        exit;
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header("Location: " . BASE_URL . "logincontroller");
        exit;
    }
}

?>
