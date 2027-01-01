
<?php

class homecontroller extends Controller {

    public function index() {

        // Load dashboard model
        $dashboardModel = $this->model('DashboardModel');

        // Get actual database data
        $bestSellingProducts = $dashboardModel->getBestSellingProducts();
        $staffPerformance = $dashboardModel->getStaffPerformance();

        // Load Gemini service
        require_once __DIR__ . '/../core/gemini.php';

        // Generate analysis only if it is not already cached
        if (!isset($_SESSION['dashboard_ai_analysis'])) {

            $gemini = new Gemini();

            $_SESSION['dashboard_ai_analysis'] =
                $gemini->generateAnalysis(
                    $bestSellingProducts,
                    $staffPerformance
                );
        }

        $aiAnalysis = $_SESSION['dashboard_ai_analysis'];

        // Display dashboard
        $this->view('home', [
            'bestSellingProducts' => $bestSellingProducts,
            'staffPerformance' => $staffPerformance,
            'aiAnalysis' => $aiAnalysis
        ]);
    }

    // Refresh Gemini analysis
    public function refreshAnalysis() {

        unset($_SESSION['dashboard_ai_analysis']);

        header("Location: " . BASE_URL);
        exit;
    }
}

?>
